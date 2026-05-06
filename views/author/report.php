<?php

use app\models\Author;
use app\models\Book;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\Book $select_year */
/** @var app\models\Book $years */
/** @var app\models\Author $top */

$this->title = 'Отчёт';
$this->params['breadcrumbs'][] = ['label' => 'Авторы', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="author-report">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>Выберите год</p>

    <select id="year" class="form-control">
        <?php
        if ($years) {
            foreach ($years as $year) {
                echo "<option " . ($year == $select_year ? "selected " : "") . " value='".$year."'>".$year."</option>";
            }
        }
        ?>
    </select>

    <h3>10 лучших авторов за <?= $select_year ?> год</h3>
    <table class="table-bordered text-center">
        <tr>
            <td>Автор</td>
            <td>Количество книг</td>
        </tr>

    <?php
        if ($top) {
            foreach ($top as $item) { ?>
                <tr>
                    <td><?= Html::a($item['lastname'] . " " . $item['name'] . " " . $item['surname'], ['/author/view', 'id' => $item['id']]) ?></td>
                    <td><?= $item['count'] ?></td>
                </tr>
            <?php }
        }
    ?>
    </table>

</div>
