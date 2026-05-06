<?php

namespace app\controllers;

use app\models\AuthorToBook;
use app\models\Book;
use app\models\BookSearch;
use app\models\User;
use app\services\BookServiceInterface;
use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\web\Response;
use yii\web\UploadedFile;

/**
 * BookController implements the CRUD actions for Book model.
 */
class BookController extends Controller
{
    public function __construct(
        $id,
        $module,
        private BookServiceInterface $bookService,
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
     * Lists all Book models.
     */
    public function actionIndex(): string
    {
        $searchModel = new BookSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Book model.
     */
    public function actionView(int $id): string
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    /**
     * Creates a new Book model.
     */
    public function actionCreate(): Response|string
    {
        $model = new Book();

        if ($this->request->isPost) {
            if ($this->bookService->createBook($model, $this->request->post())) {
                Yii::$app->session->setFlash('success', "Книга добавлена!");
                return $this->redirect(['view', 'id' => $model->id]);
            }
        }

        $model->loadDefaultValues();
        return $this->render('create', ['model' => $model]);
    }

    /**
     * Updates an existing Book model.
     */
    public function actionUpdate(int $id): Response|string
    {
        $model = $this->findModel($id);

        if ($model->user_id != Yii::$app->user->id && Yii::$app->user->identity->group !== "admin") {
            Yii::$app->session->setFlash('error', "У вас нет прав на редактирование этой книги.");
            return $this->redirect(['view', 'id' => $model->id]);
        }

        if ($this->request->isPost) {
            if ($this->bookService->updateBook($model, $this->request->post())) {
                Yii::$app->session->setFlash('success', "Книга успешно обновлена.");
                return $this->redirect(['view', 'id' => $model->id]);
            }
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing Book model.
     */
    public function actionDelete(int $id): Response
    {
        $model = $this->findModel($id);

        if ($model->user_id === Yii::$app->user->id || Yii::$app->user->identity?->group === User::ROLE_ADMIN) {
            if ($model->image) {
                $this->bookService->deleteBookFile($model->image);
            }

            $model->delete();
            Yii::$app->session->setFlash('success', "Книга удалена.");
        } else {
            Yii::$app->session->setFlash('error', "Недостаточно прав для удаления.");
        }

        return $this->redirect(['index']);
    }

    /**
     * Finds the Book model based on its primary key value.
     */
    protected function findModel(int $id): Book
    {
        if (($model = Book::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
