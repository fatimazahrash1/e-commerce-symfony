<?php

namespace App\Controller;

use App\Service\Cart\CartHandler;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class MainController extends AbstractController
{
    /**
     * Page d'accueil : Liste des produits
     */
    #[Route('/', name: 'app_home')]
    public function index(): Response 
    { 
        $products = [
            [
                'id' => 1, 
                'name' => 'Wireless Headphones', 
                'price' => 79.99, 
                'category' => 'Electronics', 
                'image' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=500&q=80'
            ],
            [
                'id' => 2, 
                'name' => 'Classic Leather Jacket', 
                'price' => 149.99, 
                'category' => 'Fashion', 
                'image' => 'https://images.unsplash.com/photo-1520975916090-3105956dac38?auto=format&fit=crop&w=500&q=80'
            ],
            [
                'id' => 3, 
                'name' => 'Smart Watch', 
                'price' => 199.99, 
                'category' => 'Electronics', 
                'image' => 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?auto=format&fit=crop&w=500&q=80'
            ]
        ];

        return $this->render('main/index.html.twig', [
            'products' => $products
        ]); 
    }

    /**
     * Page de détails d'un produit
     */
    #[Route('/product/{id}', name: 'app_product_details')]
    public function product(int $id): Response 
    { 
        $products = [
            1 => [
                'id' => 1, 
                'name' => 'Wireless Headphones', 
                'price' => 79.99, 
                'description' => 'High-quality sound with noise cancellation.', 
                'category' => 'Electronics', 
                'image' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=500&q=80'
            ],
            2 => [
                'id' => 2, 
                'name' => 'Classic Leather Jacket', 
                'price' => 149.99, 
                'description' => 'A timeless leather jacket for any season.', 
                'category' => 'Fashion', 
                'image' => 'https://images.unsplash.com/photo-1520975916090-3105956dac38?auto=format&fit=crop&w=500&q=80'
            ],
            [
                'id' => 3, 
                'name' => 'Smart Watch', 
                'price' => 199.99, 
                'category' => 'Electronics', 
                'image' => 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?auto=format&fit=crop&w=500&q=80',
                'description' => 'A stylish and functional smart watch to track your health and notifications.'
            ]
        ];

        $product = $products[$id] ?? null;

        if (!$product) {
            throw $this->createNotFoundException('Produit introuvable.');
        }

        return $this->render('main/product_details.html.twig', [
            'product' => $product
        ]); 
    }

    /**
     * Page du Panier : Récupère les données via le CartHandler
     */
    #[Route('/cart', name: 'app_cart')]
    public function cart(CartHandler $cartHandler): Response 
    { 
        // Récupération sécurisée via le service
        $cartItems = $cartHandler->getCartItems();
        $total = 0;

        // Calcul du total avec vérification de type (évite l'erreur "int offset")
        if (is_array($cartItems)) {
            foreach ($cartItems as $item) {
                if (is_array($item) && isset($item['price'], $item['quantity'])) {
                    $total += $item['price'] * $item['quantity'];
                }
            }
        }

        return $this->render('main/cart.html.twig', [
            'items' => is_array($cartItems) ? $cartItems : [],
            'total' => $total
        ]); 
    }

    #[Route('/login', name: 'app_login')]
    public function login(): Response 
    { 
        return $this->render('main/login.html.twig'); 
    }

    #[Route('/profile', name: 'app_profile')]
    public function profile(): Response 
    { 
        return $this->render('main/profile.html.twig'); 
    }
}