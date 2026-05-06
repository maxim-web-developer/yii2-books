<?php
namespace app\services;

use app\models\Subscribe;

interface SubscribeServiceInterface
{
    public function createSubscribe(Subscribe $model, array $postData, int $authorId): bool;
}