<?php

declare(strict_types=1);

namespace backend\controllers;

use common\bootstrap\LanguageBootstrap;
use common\models\LoginForm;
use common\repositories\BrandRepository;
use common\repositories\CategoryRepository;
use common\repositories\ProductRepository;
use common\services\Admin\DashboardService;
use common\services\Auth\LoginHistoryService;
use Yii;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Cookie;
use yii\web\ErrorAction;
use yii\web\Response;

/**
 * Site controller
 */
class SiteController extends Controller
{
    public function __construct(
        $id,
        $module,
        private readonly ProductRepository $productRepository,
        private readonly CategoryRepository $categoryRepository,
        private readonly BrandRepository $brandRepository,
        private readonly LoginHistoryService $loginHistoryService,
        private readonly DashboardService $dashboardService,
        $config = [],
    ) {
        parent::__construct($id, $module, $config);
    }

    /**
     * {@inheritdoc}
     */
    public function behaviors(): array
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'actions' => ['login', 'error', 'set-language'],
                        'allow' => true,
                    ],
                    [
                        'actions' => ['logout', 'index'],
                        'allow' => true,
                        'roles' => ['accessBackend'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'logout' => ['post'],
                ],
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function actions(): array
    {
        return [
            'error' => [
                'class' => ErrorAction::class,
            ],
        ];
    }

    /**
     * Displays homepage.
     *
     * @return string
     */
    public function actionIndex(): string
    {
        return $this->render('index', [
            'productCount' => $this->productRepository->count(),
            'categoryCount' => $this->categoryRepository->count(),
            'brandCount' => $this->brandRepository->count(),
            'orderStats' => $this->dashboardService->getOrderStats(),
            'recentOrders' => $this->dashboardService->getRecentOrders(),
            'lowStockVariants' => $this->dashboardService->getLowStockVariants(),
        ]);
    }

    /**
     * Switches the admin panel language and remembers the choice in a long-lived cookie.
     */
    public function actionSetLanguage(string $lang): Response
    {
        if (in_array($lang, LanguageBootstrap::SUPPORTED_LANGUAGES, true)) {
            Yii::$app->response->cookies->add(new Cookie([
                'name' => LanguageBootstrap::COOKIE_NAME,
                'value' => $lang,
                'expire' => time() + 365 * 24 * 3600,
            ]));
        }

        return $this->redirect(Yii::$app->request->referrer ?: ['index']);
    }

    /**
     * Login action.
     *
     * @return string|Response
     */
    public function actionLogin(): string|Response
    {
        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        $this->layout = 'blank';

        $model = new LoginForm();
        if ($model->load(Yii::$app->request->post())) {
            if ($model->login()) {
                $this->loginHistoryService->record((int) Yii::$app->user->id, null, $model->username, true);

                return $this->goBack();
            }

            $this->loginHistoryService->record(null, null, $model->username, false);
        }

        $model->password = '';

        return $this->render('login', [
            'model' => $model,
        ]);
    }

    /**
     * Logout action.
     *
     * @return Response
     */
    public function actionLogout(): Response
    {
        Yii::$app->user->logout();

        return $this->goHome();
    }
}
