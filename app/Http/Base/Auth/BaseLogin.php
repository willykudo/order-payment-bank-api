<?php

namespace App\Http\Base\Auth;

use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class BaseLogin
{
    protected string $model;
    protected ?string $relation;
    protected string $identifierField;
    protected string $tokenName;

    public function __construct()
    {
        // bisa di-set di child class
        $this->model = '';
        $this->relation = null;
        $this->identifierField = 'email';
        $this->tokenName = 'auth';
    }

    public function execute(string $identifier, string $password)
    {
        if (!$this->model) {
            throw new \Exception('Model not defined in BaseLogin');
        }

        $query = $this->model::query();

        if ($this->relation) {
            $query->with($this->relation);
        }

        $user = $query->where($this->identifierField, $identifier)->first();

        if (!$user || !Hash::check($password, $user->password)) {
            throw ValidationException::withMessages([
                $this->identifierField => ['The provided credentials are incorrect.'],
            ]);
        }

        $token = $user->createToken($this->tokenName)->plainTextToken;

        if ($this->relation) {
            $related = $user->{$this->relation};
            if ($related) {
                $related->access_token = $token;
                return $related;
            } else {
                throw new ModelNotFoundException('Related model not found');
            }
        }

        $user->access_token = $token;
        return $user;
    }
}
