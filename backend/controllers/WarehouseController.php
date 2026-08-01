<?php

declare(strict_types=1);

namespace backend\controllers;

use common\exceptions\DomainException;
use common\models\ProductVariant;
use common\models\StockMovement;
use common\repositories\ProductVariantRepository;
use common\repositories\StockMovementRepository;
use common\services\Warehouse\StockMovementService;
use Yii;
use yii\data\Pagination;
use yii\filters\VerbFilter;
use yii\web\NotFoundHttpException;
use yii\web\Response;
use yii\web\UploadedFile;

final class WarehouseController extends Controller
{
    private const PAGE_SIZE = 30;

    public function __construct(
        $id,
        $module,
        private readonly ProductVariantRepository $productVariantRepository,
        private readonly StockMovementRepository $stockMovementRepository,
        private readonly StockMovementService $stockMovementService,
        $config = [],
    ) {
        parent::__construct($id, $module, $config);
    }

    protected function requiredPermission(): string
    {
        return 'manageWarehouse';
    }

    public function behaviors(): array
    {
        return [
            ...parent::behaviors(),
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'stock-in' => ['get', 'post'],
                    'stock-out' => ['get', 'post'],
                    'import' => ['get', 'post'],
                ],
            ],
        ];
    }

    public function actionIndex(): string
    {
        return $this->render('index', [
            'variants' => $this->productVariantRepository->findAllWithProduct(),
        ]);
    }

    public function actionMovements(): string
    {
        $variantId = Yii::$app->request->get('variantId');
        $variantId = $variantId !== null ? (int) $variantId : null;

        $pagination = new Pagination([
            'totalCount' => $this->stockMovementRepository->countAll($variantId),
            'defaultPageSize' => self::PAGE_SIZE,
        ]);

        return $this->render('movements', [
            'entries' => $this->stockMovementRepository->findRecent($pagination->limit, $pagination->offset, $variantId),
            'pagination' => $pagination,
            'variant' => $variantId !== null ? $this->findVariant($variantId) : null,
        ]);
    }

    public function actionStockIn(int $variantId): string|Response
    {
        return $this->handleMovementForm($variantId, StockMovement::TYPE_IN);
    }

    public function actionStockOut(int $variantId): string|Response
    {
        return $this->handleMovementForm($variantId, StockMovement::TYPE_OUT);
    }

    private function handleMovementForm(int $variantId, string $type): string|Response
    {
        $variant = $this->findVariant($variantId);
        $reasons = $type === StockMovement::TYPE_IN
            ? [StockMovement::REASON_PURCHASE, StockMovement::REASON_RETURN, StockMovement::REASON_ADJUSTMENT]
            : [StockMovement::REASON_ADJUSTMENT, StockMovement::REASON_CORRECTION];

        if (Yii::$app->request->isPost) {
            $quantity = (int) Yii::$app->request->post('quantity');
            $reason = (string) Yii::$app->request->post('reason');
            $comment = (string) Yii::$app->request->post('comment', '');

            try {
                $this->stockMovementService->move(
                    $variant,
                    $type,
                    $quantity,
                    $reason,
                    $comment,
                    (int) Yii::$app->user->id,
                );
                Yii::$app->session->setFlash('success', $type === StockMovement::TYPE_IN ? 'Kirim qayd etildi.' : 'Chiqim qayd etildi.');

                return $this->redirect(['index']);
            } catch (DomainException $e) {
                Yii::$app->session->setFlash('error', $e->getMessage());
            }
        }

        return $this->render('movement-form', [
            'variant' => $variant,
            'type' => $type,
            'reasons' => $reasons,
        ]);
    }

    public function actionExport(): Response
    {
        $variants = $this->productVariantRepository->findAllWithProduct();

        $handle = fopen('php://temp', 'r+');
        fputcsv($handle, ['sku', 'mahsulot', 'variant_id', 'narx', 'qoldiq', 'holati']);

        foreach ($variants as $variant) {
            fputcsv($handle, [
                $variant->sku,
                $variant->product->name,
                $variant->id,
                $variant->price,
                $variant->stock_quantity,
                $variant->status === ProductVariant::STATUS_ACTIVE ? 'faol' : 'nofaol',
            ]);
        }

        rewind($handle);
        $csv = stream_get_contents($handle);
        fclose($handle);

        return Yii::$app->response->sendContentAsFile(
            (string) $csv,
            'ombor-qoldigi-' . date('Y-m-d') . '.csv',
            ['mimeType' => 'text/csv'],
        );
    }

    public function actionImport(): string|Response
    {
        if (Yii::$app->request->isPost) {
            $file = UploadedFile::getInstanceByName('file');

            if ($file === null) {
                Yii::$app->session->setFlash('error', 'Fayl tanlanmadi.');

                return $this->redirect(['import']);
            }

            [$applied, $errors] = $this->importCsv($file->tempName);

            Yii::$app->session->setFlash('success', "{$applied} ta qator qayta ishlandi.");

            if ($errors !== []) {
                Yii::$app->session->setFlash('error', implode(' ', $errors));
            }

            return $this->redirect(['index']);
        }

        return $this->render('import');
    }

    /**
     * CSV format: sku,quantity,type[,comment] — type is "in" or "out".
     *
     * @return array{0: int, 1: string[]}
     */
    private function importCsv(string $tempPath): array
    {
        $handle = fopen($tempPath, 'r');

        if ($handle === false) {
            return [0, ['Faylni ochib bo\'lmadi.']];
        }

        $applied = 0;
        $errors = [];
        $rowNumber = 0;
        fgetcsv($handle);

        while (($row = fgetcsv($handle)) !== false) {
            $rowNumber++;

            if (count($row) < 3) {
                $errors[] = "Qator {$rowNumber}: ustunlar yetarli emas.";

                continue;
            }

            [$sku, $quantity, $type] = $row;
            $comment = $row[3] ?? null;
            $variant = ProductVariant::findOne(['sku' => trim($sku)]);

            if ($variant === null) {
                $errors[] = "Qator {$rowNumber}: SKU topilmadi ({$sku}).";

                continue;
            }

            try {
                $this->stockMovementService->move(
                    $variant,
                    trim($type) === StockMovement::TYPE_OUT ? StockMovement::TYPE_OUT : StockMovement::TYPE_IN,
                    (int) $quantity,
                    StockMovement::REASON_IMPORT,
                    $comment,
                    (int) Yii::$app->user->id,
                );
                $applied++;
            } catch (DomainException $e) {
                $errors[] = "Qator {$rowNumber}: {$e->getMessage()}";
            }
        }

        fclose($handle);

        return [$applied, $errors];
    }

    private function findVariant(int $id): ProductVariant
    {
        $variant = $this->productVariantRepository->findById($id);

        if ($variant === null) {
            throw new NotFoundHttpException('Variant topilmadi.');
        }

        return $variant;
    }
}
