<?php

declare(strict_types=1);

namespace backend\controllers;

use common\services\Admin\ReportService;
use Yii;
use yii\web\Response;

final class ReportController extends Controller
{
    public function __construct(
        $id,
        $module,
        private readonly ReportService $reportService,
        $config = [],
    ) {
        parent::__construct($id, $module, $config);
    }

    protected function requiredPermission(): string
    {
        return 'manageReports';
    }

    public function actionSales(): string
    {
        [$from, $to, $fromDate, $toDate] = $this->resolveRange();

        return $this->render('sales', [
            'report' => $this->reportService->getSalesReport($from, $to),
            'fromDate' => $fromDate,
            'toDate' => $toDate,
        ]);
    }

    public function actionExport(): Response
    {
        [$from, $to] = $this->resolveRange();
        $orders = $this->reportService->getOrdersBetween($from, $to);

        $handle = fopen('php://temp', 'r+');
        fputcsv($handle, ['buyurtma', 'sana', 'mijoz', 'telefon', 'holati', 'mahsulotlar', 'chegirma', 'jami']);

        foreach ($orders as $order) {
            fputcsv($handle, [
                $order->order_number,
                date('Y-m-d H:i', $order->created_at),
                $order->full_name,
                $order->phone,
                $order->getStatusLabel(),
                $order->items_total,
                $order->discount_amount,
                $order->total,
            ]);
        }

        rewind($handle);
        $csv = stream_get_contents($handle);
        fclose($handle);

        return Yii::$app->response->sendContentAsFile(
            (string) $csv,
            'savdo-hisoboti-' . date('Y-m-d') . '.csv',
            ['mimeType' => 'text/csv'],
        );
    }

    /**
     * @return array{0: int, 1: int, 2: string, 3: string}
     */
    private function resolveRange(): array
    {
        $fromDate = (string) Yii::$app->request->get('from', date('Y-m-01'));
        $toDate = (string) Yii::$app->request->get('to', date('Y-m-d'));

        $from = strtotime($fromDate . ' 00:00:00') ?: strtotime('first day of this month midnight');
        $to = strtotime($toDate . ' 23:59:59') ?: time();

        return [$from, $to, $fromDate, $toDate];
    }
}
