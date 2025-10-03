<?php

namespace App\Http\Base\Auth;

use ReflectionClass;

class BaseDTO {

    public function __construct(array $data = []) 
    {
        $this->fill($data);
    }

    public function fill (array $data): void 
    {
        $reflect = new ReflectionClass($this);

        foreach ($reflect->getProperties() as $property) {
            $name = $property->getName();

            if (array_key_exists($name, $data)) {
                $this->$name = $data[$name];
            }
        }
    }

    public static function fromArray(array $data): static 
    {
        return new static($data);
    }

    public function toArray(): array 
    {
        return get_object_vars($this);
    }
}