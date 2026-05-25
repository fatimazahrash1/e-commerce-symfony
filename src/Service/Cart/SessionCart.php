<?php
namespace App\Service\Cart;

use App\DTO\CartItem;
use Symfony\Component\HttpFoundation\RequestStack;

class SessionCart implements CartInterface
{
    private $session;

    public function __construct(RequestStack $requestStack)
    {
        // On récupère la session depuis le RequestStack
        $this->session = $requestStack->getSession();
    }

    public function add(CartItem $item): void
    {
        $cart = $this->session->get('cart', []);
        $id = $item->productId;

        if (isset($cart[$id])) {
            $cart[$id] += $item->quantity;
        } else {
            $cart[$id] = $item->quantity;
        }

        $this->session->set('cart', $cart);
    }

    public function getItems(): array
    {
        return $this->session->get('cart', []);
    }

    public function clear(): void
    {
        $this->session->remove('cart');
    }
}