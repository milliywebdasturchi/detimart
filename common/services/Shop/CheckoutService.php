<?php

declare(strict_types=1);

namespace common\services\Shop;

use common\exceptions\DomainException;
use common\models\Cart;
use common\models\CartItem;
use common\models\CustomerAddress;
use common\models\Notification;
use common\models\Order;
use common\models\OrderItem;
use common\models\OrderStatusHistory;
use common\models\ProductVariant;
use common\models\User;
use common\repositories\CustomerAddressRepository;
use common\services\Customer\NotificationService;
use common\services\Marketing\PromoCodeService;
use common\services\Service;
use common\services\Warehouse\StockMovementService;
use Yii;

/**
 * Turns a cart into an order: Mahsulot -> Savat -> Manzil -> To'lov -> Tasdiqlash -> Buyurtma.
 */
final class CheckoutService extends Service
{
    public function __construct(
        private readonly CustomerAddressRepository $addressRepository,
        private readonly NotificationService $notificationService,
        private readonly StockMovementService $stockMovementService,
        private readonly PromoCodeService $promoCodeService,
        $config = [],
    ) {
        parent::__construct($config);
    }

    public function placeOrder(
        User $user,
        Cart $cart,
        string $fullName,
        string $phone,
        string $region,
        string $addressLine,
        string $deliveryType,
        string $paymentMethod,
        ?string $comment,
        bool $saveAddress,
        ?string $promoCode = null,
    ): Order {
        $items = $cart->items;

        if ($items === []) {
            throw new DomainException(Yii::t('app', 'Savat bo\'sh.'));
        }

        foreach ($items as $item) {
            $variant = $item->productVariant;

            if ($variant->status !== ProductVariant::STATUS_ACTIVE) {
                throw new DomainException(Yii::t('app', 'Savatdagi mahsulotlardan biri endi mavjud emas.'));
            }

            if ($variant->stock_quantity < $item->quantity) {
                throw new DomainException(Yii::t('app', '"{name}" uchun omborda yetarli mahsulot yo\'q. Mavjud: {qty} dona.', [
                    'name' => $variant->product->name,
                    'qty' => $variant->stock_quantity,
                ]));
            }
        }

        $itemsTotal = 0.0;
        foreach ($items as $item) {
            $itemsTotal += $item->getLineTotal();
        }

        $promo = null;
        $discountAmount = 0.0;

        if ($promoCode !== null && trim($promoCode) !== '') {
            $promo = $this->promoCodeService->validateForOrder($promoCode, $itemsTotal);
            $discountAmount = $promo->calculateDiscount($itemsTotal);
        }

        $transaction = Yii::$app->db->beginTransaction();

        try {
            $isOnlinePayment = $paymentMethod !== Order::PAYMENT_CASH;

            $order = new Order();
            $order->order_number = 'PENDING-' . Yii::$app->security->generateRandomString(8);
            $order->user_id = $user->id;
            $order->status = $isOnlinePayment ? Order::STATUS_PAYMENT_PENDING : Order::STATUS_NEW;
            $order->full_name = $fullName;
            $order->phone = $phone;
            $order->region = $region;
            $order->address_line = $addressLine;
            $order->delivery_type = $deliveryType;
            $order->payment_method = $paymentMethod;
            $order->comment = $comment !== '' ? $comment : null;
            $order->promo_code = $promo?->code;
            $order->items_total = (string) $itemsTotal;
            $order->delivery_fee = '0';
            $order->discount_amount = (string) $discountAmount;
            $order->total = (string) ($itemsTotal - $discountAmount);

            if (!$order->save()) {
                throw new DomainException(implode(' ', $order->getFirstErrors()));
            }

            $order->order_number = sprintf('DM-%06d', $order->id);
            $order->save(false, ['order_number']);

            foreach ($items as $item) {
                $variant = $item->productVariant;
                $variantLabel = implode(', ', array_map(
                    static fn ($value): string => $value->value,
                    $variant->attributeValues,
                ));

                $orderItem = new OrderItem();
                $orderItem->order_id = $order->id;
                $orderItem->product_variant_id = $variant->id;
                $orderItem->product_name = $variant->product->name;
                $orderItem->variant_label = $variantLabel !== '' ? $variantLabel : null;
                $orderItem->price = $item->price;
                $orderItem->quantity = $item->quantity;
                $orderItem->line_total = (string) $item->getLineTotal();
                $orderItem->save(false);

                $this->stockMovementService->recordSale($variant, $item->quantity, $order->id);
            }

            $history = new OrderStatusHistory();
            $history->order_id = $order->id;
            $history->status = $order->status;
            $history->save(false);

            if ($saveAddress) {
                $this->saveAddress($user, $fullName, $phone, $region, $addressLine);
            }

            if ($promo !== null) {
                $this->promoCodeService->recordUsage($promo, (int) $order->id, (int) $user->id, $discountAmount);
            }

            CartItem::deleteAll(['cart_id' => $cart->id]);

            $transaction->commit();
        } catch (\Throwable $e) {
            $transaction->rollBack();

            throw $e;
        }

        $this->notificationService->notify(
            (int) $user->id,
            Notification::TYPE_ORDER,
            $order->order_number . ' qabul qilindi',
            'Buyurtmangiz muvaffaqiyatli qabul qilindi. Jami: ' . number_format((float) $order->total, 0, '.', ' ') . " so'm.",
        );

        return $order;
    }

    private function saveAddress(User $user, string $fullName, string $phone, string $region, string $addressLine): void
    {
        $existing = $this->addressRepository->findByUser((int) $user->id);

        $address = new CustomerAddress();
        $address->user_id = $user->id;
        $address->full_name = $fullName;
        $address->phone = $phone;
        $address->region = $region;
        $address->address_line = $addressLine;
        $address->is_default = $existing === [];
        $address->save(false);
    }
}
