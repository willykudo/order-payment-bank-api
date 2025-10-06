<?php

namespace App\Modules\Product\DTOs;

use App\Http\Base;

class CategoryDTO extends BaseDTO {
    public int $categoryId;
    public string $name;
    public string $slug;
}