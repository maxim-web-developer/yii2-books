<?php

use app\models\User;
use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\Author $model */
/** @var app\models\Book $books */

$this->title = $model->lastname . " " . $model->name . " " . $model->surname;
$this->params['breadcrumbs'][] = ['label' => 'Авторы', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="author-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?php
        if ($model->user_id == Yii::$app->user->id || User::checkAdmin()) {
        ?>
            <?= Html::a('Изменить', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
            <?= Html::a('Удалить', ['delete', 'id' => $model->id], [
                'class' => 'btn btn-danger',
                'data' => [
                    'confirm' => 'Вы действительно хотите удалить автора?',
                    'method' => 'post',
                ],
            ]) ?>
        <?php
        } ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
//            'id',
            'name',
            'lastname',
            'surname',
//            'user_id',
//            'created_at',
//            'updated_at',
        ],
    ]) ?>

    <p>Вы можете <?= Html::a('оформить подписку', ['/subscribe/create', 'author_id' => $model->id], ['class' => '']) ?> на новые книги данного автора</p>

    <p>Все книги данного автора:</p>

    <ul>
    <?php
    if ($books) {
        foreach ($books as $book) {
            echo "<li>" . Html::a($book->name, ['/book/view', 'id' => $book->id]) . "</li>";
        }
    }
    ?>
    </ul>

</div>
