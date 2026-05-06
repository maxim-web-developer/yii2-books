<?php

namespace app\controllers;

use app\models\Author;
use app\models\AuthorSearch;
use app\models\Book;
use app\services\AuthorServiceInterface;
use app\services\BookServiceInterface;
use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\web\Response;

/**
 * AuthorController implements the CRUD actions for Author model.
 */
class AuthorController extends Controller
{
    public function __construct(
        $id,
        $module,
        private AuthorServiceInterface $authorService,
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
     * Lists all Author models.
     */
    public function actionIndex(): string
    {
        $searchModel = new AuthorSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionReport(int $year = 2026): string
    {
        $years = $this->bookService->getYearsForFilter();
        $top = $this->authorService->getTopAuthors($year);

        return $this->render('report', [
            'select_year' => $year,
            'years' => $years,
            'top' => $top,
        ]);
    }

    /**
     * Displays a single Author model.
     */
    public function actionView(int $id): string
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
            'books' => $this->bookService->getBooksByAuthor($id)
        ]);
    }

    public function actionCreate() : Response|string
    {
        $model = new Author();

        if ($this->request->isPost) {
            if ($model->load($this->request->post())) {
                $model->user_id = Yii::$app->user->id ?? null;

                if ($model->save()) {
                    Yii::$app->session->setFlash('success', "Автор успешно создан.");
                    return $this->redirect(['view', 'id' => $model->id]);
                }

                Yii::$app->session->setFlash('error', "Ошибка при создании автора.");
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    public function actionUpdate(int $id): Response|string
    {
        $model = $this->findModel($id);

        if ($model->user_id !== Yii::$app->user->id && Yii::$app->user->identity?->group !== "admin") {
            Yii::$app->session->setFlash('error', "У вас нет прав на редактирование этого автора.");
            return $this->redirect(['view', 'id' => $model->id]);
        }

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', "Данные автора успешно обновлены.");
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    public function actionDelete(int $id): Response
    {
        $model = $this->findModel($id);

        if ($model->user_id === Yii::$app->user->id || Yii::$app->user->identity?->group === "admin") {
            if ($model->delete()) {
                Yii::$app->session->setFlash('success', "Автор успешно удален.");
            } else {
                Yii::$app->session->setFlash('error', "Не удалось удалить автора.");
            }
        } else {
            Yii::$app->session->setFlash('error', "Недостаточно прав для удаления.");
        }

        return $this->redirect(['index']);
    }

    protected function findModel(int $id): Author
    {
        if (($model = Author::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
