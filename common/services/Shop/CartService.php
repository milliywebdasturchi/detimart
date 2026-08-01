<?php

declare(strict_types=1);

namespace common\services\Shop;

use common\exceptions\DomainException;
use common\models\Cart;
use common\models\CartItem;
use common\models\ProductVariant;
use common\repositories\CartRepository;
use common\repositories\ProductVariantRepository;
use common\services\Service;
use Yii;

final class CartService extends Service
{
    public function __construct(
        private readonly CartRepository $cartRepository,
        private readonly ProductVariantRepository $productVariantRepository,
        $config = [],
    ) {
        parent::__construct($config);
    }

    /**
     * Resolves the cart for the current visitor: by `user_id` when logged in, otherwise by the
     * PHP session id (a fresh cart is created on first use either way).
     */
    public function resolveCurrentCart(): Cart
    {
        if (!Yii::$app->user->isGuest) {
            return $this->cartRepository->findOrCreateForUser((int) Yii::$app->user->id);
        }

        $session = Yii::$app->session;
        $session->open();

        return $this->cartRepository->findOrCreateForSession($session->id);
    }

    public function addItem(Cart $cart, int $productVariantId, int $quantity = 1): CartItem
    {
        $variant = $this->productVariantRepository->findById($productVariantId);

        if ($variant === null || $variant->status !== ProductVariant::STATUS_ACTIVE) {
            throw new DomainException(Yii::t('app', 'Mahsulot variant topilmadi.'));
        }

        $item = $this->cartRepository->findItem((int) $cart->id, $productVariantId);
        $newQuantity = $quantity + ($item->quantity ?? 0);

        $this->assertInStock($variant, $newQuantity);

        if ($item === null) {
            $item = new CartItem();
            $item->cart_id = $cart->id;
            $item->product_variant_id = $productVariantId;
        }

        $item->quantity = $newQuantity;
        $item->price = $variant->getEffectivePrice();
        $item->save(false);

        return $item;
    }

    public function updateQuantity(Cart $cart, int $cartItemId, int $quantity): void
    {
        $item = $this->requireOwnItem($cart, $cartItemId);

        if ($quantity <= 0) {
            $item->delete();

            return;
        }

        $this->assertInStock($item->productVariant, $quantity);

        $item->quantity = $quantity;
        $item->save(false);
    }

    public function removeItem(Cart $cart, int $cartItemId): void
    {
        $this->requireOwnItem($cart, $cartItemId)->delete();
    }

    /**
     * Called right after a successful login: folds the guest session cart into the
     * now-identified user's cart, summing quantities and respecting available stock.
     */
    public function mergeGuestCartIntoUser(string $sessionId, int $userId): void
    {
        $guestCart = $this->cartRepository->findBySession($sessionId);

        if ($guestCart === null) {
            return;
        }

        $userCart = $this->cartRepository->findOrCreateForUser($userId);

        foreach ($guestCart->items as $guestItem) {
            try {
                $this->addItem($userCart, (int) $guestItem->product_variant_id, $guestItem->quantity);
            } catch (DomainException) {
                // Skip items that no longer fit in stock rather than failing the whole login.
            }
        }

        $guestCart->delete();
    }

    public function getTotal(Cart $cart): float
    {
        $total = 0.0;

        foreach ($cart->items as $item) {
            $total += $item->getLineTotal();
        }

        return $total;
    }

    private function assertInStock(ProductVariant $variant, int $quantity): void
    {
        if ($quantity > $variant->stock_quantity) {
            throw new DomainException(Yii::t('app', 'Omborda yetarli mahsulot yo\'q. Mavjud: {qty} dona.', [
                'qty' => $variant->stock_quantity,
            ]));
        }
    }

    private function requireOwnItem(Cart $cart, int $cartItemId): CartItem
    {
        $item = CartItem::findOne(['id' => $cartItemId, 'cart_id' => $cart->id]);

        if ($item === null) {
            throw new DomainException(Yii::t('app', 'Savat elementi topilmadi.'));
        }

        return $item;
    }
}
