<?php

use app\models\Author;
use app\models\Book;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\BookSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Книги';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="book-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= !Yii::$app->user->isGuest ? Html::a('Добавить книгу', ['create'], ['class' => 'btn btn-success']) : "" ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

//            'id',
            'name',
            'year',
            'short_description',
//            'isbn',
            //'image',
            //'user_id',
            //'created_at',
            //'updated_at',
            [
                'attribute' => 'Авторы',
                'format' => 'raw',
                'value' => function($model){
                    $authors = Author::getAuthorListByBook($model->id);
                    $html = '';

                    if ($authors) {
                        foreach ($authors as $author) {
                            $html .= '<li>' . $author->lastname . ' ' . $author->name . ' ' . $author->surname . '</li>';
                        }
                    }
                    return "<ul>" . $html . "</ul>";
                }
            ],
            [
                'class' => 'yii\grid\ActionColumn',
                'template' => '{view} {update} {delete}',
                'buttons' => [
                    'view' => function ($url,$model) {
                        return Html::a(
                            'Просмотр',
                            $url);
                    },
                    'delete' => function ($url,$model) {

                        return false;
                    },
                    'update' => function ($url,$model,$key) {
                        return !Yii::$app->user->isGuest && (
                            Yii::$app->user->identity->id === $model->user_id ||
                            Yii::$app->user->identity->group === "admin"
                        ) ? Html::a(
                            'Редактировать',
                            $url) : false;
                    },
                ],
            ],
        ],
    ]); ?>


</div>
