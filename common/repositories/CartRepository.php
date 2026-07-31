<?php

declare(strict_types=1);

namespace common\repositories;

use common\models\Cart;
use common\models\CartItem;

/**
 * @method Cart|null findById(int $id)
 */
final class CartRepository extends Repository
{
    protected function modelClass(): string
    {
        return Cart::class;
    }

    public function findByUser(int $userId): ?Cart
    {
        return Cart::findOne(['user_id' => $userId]);
    }

    public function findBySession(string $sessionId): ?Cart
    {
        return Cart::findOne(['session_id' => $sessionId]);
    }

    public function findOrCreateForUser(int $userId): Cart
    {
        $cart = $this->findByUser($userId);

        if ($cart !== null) {
            return $cart;
        }

        $cart = new Cart();
        $cart->user_id = $userId;
        $cart->save(false);

        return $cart;
    }

    public function findOrCreateForSession(string $sessionId): Cart
    {
        $cart = $this->findBySession($sessionId);

        if ($cart !== null) {
            return $cart;
        }

        $cart = new Cart();
        $cart->session_id = $sessionId;
        $cart->save(false);

        return $cart;
    }

    public function findItem(int $cartId, int $productVariantId): ?CartItem
    {
        return CartItem::findOne(['cart_id' => $cartId, 'product_variant_id' => $productVariantId]);
    }
}
