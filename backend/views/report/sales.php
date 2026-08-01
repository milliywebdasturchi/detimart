<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var array $report */
/** @var string $fromDate */
/** @var string $toDate */

use common\models\Order;
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Savdo hisoboti';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="report-sales">

    <div class="card mb-4">
        <div class="card-body">
            <form method="get" class="row g-2 align-items-end">
                <div class="col-auto">
                    <label class="form-label small fw-semibold">Sanadan</label>
                    <input type="date" name="from" class="form-control" value="<?= Html::encode($fromDate) ?>">
                </div>
                <div class="col-auto">
                    <label class="form-label small fw-semibold">Sanagacha</label>
                    <input type="date" name="to" class="form-control" value="<?= Html::encode($toDate) ?>">
                </div>
                <div class="col-auto">
                    <?= Html::submitButton('Filtrlash', ['class' => 'btn btn-primary']) ?>
                    <?= Html::a('CSV eksport', Url::to(['export', 'from' => $fromDate, 'to' => $toDate]), ['class' => 'btn btn-outline-secondary']) ?>
                </div>
            </form>
        </div>
    </div>

    <div class="row">
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="small-box text-bg-success">
                <div class="inner">
                    <h3><?= Html::encode(number_format($report['revenue'], 0, '.', ' ')) ?></h3>
                    <p>Savdo (so'm)</p>
                </div>
                <i class="small-box-icon bi bi-cash-coin"></i>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="small-box text-bg-primary">
                <div class="inner">
                    <h3><?= $report['orderCount'] ?></h3>
                    <p>Buyurtmalar soni</p>
                </div>
                <i class="small-box-icon bi bi-receipt"></i>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="small-box text-bg-info">
                <div class="inner">
                    <h3><?= Html::encode(number_format($report['averageOrderValue'], 0, '.', ' ')) ?></h3>
                    <p>O'rtacha buyurtma (so'm)</p>
                </div>
                <i class="small-box-icon bi bi-graph-up"></i>
            </div>
        </div>
    </div>

    <div class="row g-4 mt-1">
        <div class="col-lg-5">
            <div class="card">
                <div class="card-header"><strong>Holatlar bo'yicha</strong></div>
                <ul class="list-group list-group-flush">
                    <?php foreach (Order::statusList() as $status): ?>
                        <li class="list-group-item d-flex justify-content-between">
                            <span><?= Html::encode(Order::statusLabel($status)) ?></span>
                            <span class="badge <?= Order::statusBadgeClass($status) ?>"><?= $report['statusBreakdown'][$status] ?? 0 ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card">
                <div class="card-header"><strong>Eng ko'p sotilgan mahsulotlar</strong></div>
                <div class="card-body p-0">
                    <table class="table table-striped mb-0">
                        <thead>
                        <tr>
                            <th>Mahsulot</th>
                            <th>Sotilgan miqdor</th>
                            <th>Savdo</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php if ($report['topProducts'] === []): ?>
                            <tr>
                                <td colspan="3" class="text-center text-body-secondary">Ma'lumot yo'q.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($report['topProducts'] as $row): ?>
                                <tr>
                                    <td><?= Html::encode($row['product_name']) ?></td>
                                    <td><?= $row['quantity'] ?> dona</td>
                                    <td><?= Html::encode(number_format($row['revenue'], 0, '.', ' ')) ?> so'm</td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</div>
