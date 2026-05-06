<?php

use app\models\Author;
use app\models\Book;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Book $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="book-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'name')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'year')->textInput() ?>

    <?= $form->field($model, 'short_description')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'isbn')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'image')->fileInput() ?>

    <?php
        $authorList = Author::find()->all();
        $authorIDSelected = [];

        if ($model->id) {
            $authorSelected = Author::getAuthorListByBook($model->id);
            $authorIDSelected = ArrayHelper::map($authorSelected, 'id', function ($model) {
                return ['Selected' => true];
            });
        }

        $authorList = ArrayHelper::map($authorList, 'id', function($model) {
            return $model->lastname . ' ' . $model->name . ' ' . $model->surname;
        });
    ?>

    <?= $form->field($model, 'author')->dropDownList($authorList, [
        'options' => $authorIDSelected,
        'multiple' => true,
        'size' => 10,
    ]) ?>

    <div class="form-group">
        <?= Html::submitButton('Сохранить', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
