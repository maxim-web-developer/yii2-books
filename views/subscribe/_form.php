<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Subscribe $model */
/** @var app\models\Author $author_id */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="subscribe-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'username')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'phone')->textInput(['maxlength' => true, "placeholder" => "+7 (999) 999-99-99"]) ?>

    <div class="form-group">
        <?= Html::submitButton('Оформить', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
