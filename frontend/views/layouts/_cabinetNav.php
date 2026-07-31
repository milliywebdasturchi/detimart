<?php

declare(strict_types=1);

/** @var yii\web\View $this */

use common\repositories\NotificationRepository;
use yii\helpers\Html;

$items = [
    ['label' => 'Profil', 'url' => ['/profile/index'], 'route' => 'profile'],
    ['label' => 'Buyurtmalarim', 'url' => ['/order/index'], 'route' => 'order'],
    ['label' => 'Manzillarim', 'url' => ['/address/index'], 'route' => 'address'],
    ['label' => 'Sevimlilar', 'url' => ['/wishlist/index'], 'route' => 'wishlist'],
    ['label' => 'Solishtirish', 'url' => ['/compare/index'], 'route' => 'compare'],
    ['label' => 'Bildirishnomalar', 'url' => ['/notification/index'], 'route' => 'notification'],
];

$currentRoute = Yii::$app->controller->id;
$notificationRepository = Yii::$container->get(NotificationRepository::class);
$unreadCount = $notificationRepository->countUnreadByUser((int) Yii::$app->user->id);
?>
<ul class="nav nav-pills flex-wrap gap-2 mb-4">
    <?php foreach ($items as $item): ?>
        <li class="nav-item">
            <?= Html::a(
                Html::encode($item['label']) . ($item['route'] === 'notification' && $unreadCount > 0
                    ? ' <span class="badge text-bg-danger">' . $unreadCount . '</span>'
                    : ''),
                $item['url'],
                ['class' => 'nav-link' . ($currentRoute === $item['route'] ? ' active' : ''), 'encode' => false],
            ) ?>
        </li>
    <?php endforeach; ?>
</ul>
