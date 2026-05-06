<?php

/** @var yii\web\View $this */
/** @var app\models\Book $books */

$this->title = 'Каталог книг';
?>
<div class="site-index">

    <div class="jumbotron text-center bg-transparent mt-5 mb-5">
        <h1 class="display-4">Каталог книг!</h1>
    </div>

    <div class="body-content">

        <div class="row">
            <?php
                if ($books) {
                    foreach ($books as $book) { ?>
                        <div class="col-lg-4 mb-3">
                            <h2><?=$book['name']?></h2>
                            <p><?=$book['fullName']?></p>

                            <p><?=$book['short_description']?></p>

                            <p><a class="btn btn-outline-secondary" href="/web/book/view?id=<?=$book['id']?>">Подробнее &raquo;</a></p>
                        </div>
                    <?php }
                }
            ?>
        </div>

    </div>
</div>
