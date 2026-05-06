<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Subscribe $model */
/** @var app\models\Author $author */

$this->title = 'Оформить подписку на автора ' . $author->lastname . " " . $author->name . " " . $author->surname;
$this->params['breadcrumbs'][] = ['label' => 'Авторы', 'url' => ['/author']];
$this->params['breadcrumbs'][] = ['label' => $author->lastname . " " . $author->name . " " . $author->surname, 'url' => ['/author/view', 'id' => $author->id]];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="subscribe-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
        'author_id' => $author->id
    ]) ?>

</div>
