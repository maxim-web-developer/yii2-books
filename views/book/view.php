<?php

use app\models\Author;
use app\models\User;
use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\Book $model */

$this->title = $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Книги', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="book-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?php
        if ($model->user_id == Yii::$app->user->id || User::checkAdmin()) {
        ?>
            <?= Html::a('Изменить', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
            <?= Html::a('Удалить', ['delete', 'id' => $model->id], [
                'class' => 'btn btn-danger',
                'data' => [
                    'confirm' => 'Вы действительно хотите удалить книгу?',
                    'method' => 'post',
                ],
            ]) ?>
        <?php
        }
        ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
//            'id',
            'name',
            'year',
            'short_description',
            'isbn',
            [
                'label' => 'Изображение Обложки',
                'format' => 'raw',
                'value' => function($model)
                {
                    if($file = $model->image)
                        return '<a href="/web/'.$file.'" target="_blank"><img src="/web/'.$file.'" width="400px"></a>';
                    else return '';
                }
            ],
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
//            'user_id',
//            'created_at',
//            'updated_at',
        ],
    ]) ?>

</div>
