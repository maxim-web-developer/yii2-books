<?php

namespace app\controllers;

use app\models\Author;
use app\models\Subscribe;
use app\models\SubscribeSearch;
use app\services\SubscribeServiceInterface;
use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\web\Response;

/**
 * SubscribeController implements the CRUD actions for Subscribe model.
 */
class SubscribeController extends Controller
{
    public function __construct(
        $id,
        $module,
        private SubscribeServiceInterface $subscribeService,
        $config = []
    ) {
        parent::__construct($id, $module, $config);
    }

    /**
     * @inheritDoc
     */
    public function behaviors(): array
    {
        return array_merge(
            parent::behaviors(),
            [
                'verbs' => [
                    'class' => VerbFilter::class,
                    'actions' => [
                        'delete' => ['POST'],
                    ],
                ],
            ]
        );
    }

    /**
     * Lists all Subscribe models.
     */
    public function actionIndex(): Response
    {
        return $this->redirect(['/']);
    }

    /**
     * Displays a single Subscribe model.
     */
    public function actionView(int $id): Response
    {
        return $this->redirect(['/']);
    }

    /**
     * Creates a new Subscribe model.
     */
    public function actionCreate(int $author_id): Response|string
    {
        $author = Author::findOne($author_id);

        if (!$author) {
            throw new NotFoundHttpException('Автор не найден.');
        }

        if (!Yii::$app->user->isGuest) {
            $exists = Subscribe::findOne(['user_id' => Yii::$app->user->id, 'author_id' => $author_id]);
            if ($exists) {
                Yii::$app->session->setFlash('info', "Вы уже подписаны на автора.");
                return $this->redirect(['/author/view', 'id' => $author_id]);
            }
        }

        $model = new Subscribe();

        if ($this->subscribeService->createSubscribe($model, $this->request->post(), $author_id)) {
            Yii::$app->session->setFlash('success', "Подписка на автора оформлена!");
            return $this->redirect(['/author/view', 'id' => $author_id]);
        }

        return $this->render('create', [
            'author' => $author,
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing Subscribe model.
     */
    public function actionUpdate(int $id): Response
    {
        return $this->redirect(['/']);
    }

    /**
     * Deletes an existing Subscribe model.
     */
    public function actionDelete(int $id): Response
    {
        return $this->redirect(['/']);
    }

    /**
     * Finds the Subscribe model based on its primary key value.
     */
    protected function findModel(int $id): Subscribe
    {
        if (($model = Subscribe::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
