<?php

namespace App\Service\Cart;

use Symfony\Component\HttpFoundation\RequestStack;

class CartHandler
{
    private $requestStack;

    public function __construct(RequestStack $requestStack)
    {
        $this->requestStack = $requestStack;
    }

    public function getCartItems(): array
    {
        $session = $this->requestStack->getSession();
        $cart = $session->get('cart', []);
        
        // SÉCURITÉ : Si ce n'est pas un tableau, on force un tableau vide
        return is_array($cart) ? $cart : [];
    }

    public function addToCart(int $id, int $quantity = 1): void
    {
        $session = $this->requestStack->getSession();
        $cart = $this->getCartItems();

        $productsData = [
            1 => ['name' => 'Wireless Headphones', 'price' => 79.99, 'image' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=500&q=80'],
            2 => ['name' => 'Classic Leather Jacket', 'price' => 149.99, 'image' => 'https://images.unsplash.com/photo-1520975916090-3105956dac38?auto=format&fit=crop&w=500&q=80'],
            3 => ['name' => 'Smart Watch', 'price' => 199.99, 'image' => 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?auto=format&fit=crop&w=500&q=80'],
        ];

        // SÉCURITÉ : Si $cart[$id] existe mais n'est pas un tableau (vielle donnée), on l'écrase
        if (isset($cart[$id]) && is_array($cart[$id])) {
            $cart[$id]['quantity'] += $quantity;
        } else {
            $cart[$id] = [
                'id' => $id,
                'name' => $productsData[$id]['name'] ?? 'Product ' . $id,
                'price' => $productsData[$id]['price'] ?? 0,
                'image' => $productsData[$id]['image'] ?? '',
                'quantity' => $quantity
            ];
        }

        $session->set('cart', $cart);
    }
}