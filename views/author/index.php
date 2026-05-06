<?php

use app\models\Author;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\AuthorSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Авторы';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="author-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= !Yii::$app->user->isGuest ? Html::a('Добавить автора', ['create'], ['class' => 'btn btn-success']) : "" ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

//            'id',
            'name',
            'lastname',
            'surname',
//            'user_id',
            //'created_at',
            //'updated_at',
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
