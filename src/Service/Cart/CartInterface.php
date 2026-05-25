<?php
namespace App\Service\Cart;

use App\DTO\CartItem;

interface CartInterface
{
    public function add(CartItem $item): void;
    public function getItems(): array;
    public function clear(): void;
}