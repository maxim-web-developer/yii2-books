<?php

namespace app\controllers;

use app\models\User;
use app\models\UserSearch;
use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\web\Response;

/**
 * UserController implements the CRUD actions for User model.
 */
class UserController extends Controller
{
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
                'access' => [
                    'class' => AccessControl::class,
                    'rules' => [
                        [
                            'allow' => true,
                            'actions' => ['index', 'view', 'create', 'update', 'delete'],
                            'matchCallback' => function ($rule, $action) {
                                // Разрешить, если пользователь не гость и его логин 'admin'
                                return !Yii::$app->user->isGuest && Yii::$app->user->identity->group === User::ROLE_ADMIN;
                            }
                        ],
                    ],
                    // Если доступа нет, перенаправит на страницу логина
                    'denyCallback' => function ($rule, $action) {
                        throw new \yii\web\ForbiddenHttpException('Доступ только для администраторов.');
                    }
                ],
            ]
        );
    }

    /**
     * Lists all User models.
     */
    public function actionIndex(): string
    {
        $searchModel = new UserSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single User model.
     */
    public function actionView(int $id): string
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    /**
     * Creates a new User model.
     */
    public function actionCreate(): Response|string
    {
        $model = new User();

        if ($this->request->isPost) {
            if ($model->load($this->request->post())) {
                $model->password_hash = Yii::$app->security->generatePasswordHash((string)$model->password_hash);
                $model->auth_key = Yii::$app->security->generateRandomString();

                if ($model->save()) {
                    Yii::$app->session->setFlash('success', "Пользователь успешно создан.");
                    return $this->redirect(['view', 'id' => $model->id]);
                }

                Yii::$app->session->setFlash('error', "Ошибка при создании пользователя.");
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing User model.
     */
    public function actionUpdate(int $id): Response|string
    {
        $model = $this->findModel($id);
        $oldPassword = $model->password_hash;

        if ($model->load(Yii::$app->request->post())) {
            if (!empty($model->password_hash)) {
                $model->password_hash = Yii::$app->security->generatePasswordHash((string) $model->password_hash);
                $model->auth_key = Yii::$app->security->generateRandomString();
            } else {
                $model->password_hash = $oldPassword;
            }

            if ($model->save()) {
                Yii::$app->session->setFlash('success', "Данные пользователя обновлены.");
                return $this->redirect(['view', 'id' => $model->id]);
            }
        }

        $model->password_hash = '';

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing User model.
     */
    public function actionDelete(int $id): Response
    {
        $model = $this->findModel($id);

        if ($model->id === Yii::$app->user->id) {
            Yii::$app->session->setFlash('error', "Вы не можете удалить собственную учетную запись.");
        } else {
            $model->delete();
            Yii::$app->session->setFlash('success', "Пользователь удален.");
        }

        return $this->redirect(['index']);
    }

    /**
     * Finds the User model based on its primary key value.
     */
    protected function findModel(int $id): User
    {
        if (($model = User::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('Пользователь не найден.');
    }
}
