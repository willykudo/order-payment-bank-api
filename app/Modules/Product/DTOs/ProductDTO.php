<?php

namespace App\Modules\Product\DTOs;

use App\Http\Base;

class ProductDTO extends BaseDTO {
    public int $productId;
    public string $code;
    public string $name;
    public string $photo;
    public string $description;
    public float $price;
    public int $stockQty;
}