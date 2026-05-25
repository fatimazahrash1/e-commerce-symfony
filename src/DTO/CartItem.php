<?php

namespace App\DTO;

class CartItem
{
    public function __construct(
        public int $productId,
        public int $quantity = 1
    ) {}
}