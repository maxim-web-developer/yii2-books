<?php
namespace app\services;

use Yii;
use app\models\Subscribe;
use Exception;

class SubscribeService implements SubscribeServiceInterface
{
    public function createSubscribe(Subscribe $model, array $postData, int $authorId): bool
    {
        if (!$model->load($postData)) {
            return false;
        }

        $model->author_id = $authorId;
        $model->user_id = Yii::$app->user->id ?? null;

        $model->phone = preg_replace('/[^\d]/', '', (string)$model->phone);

        if ($this->isAlreadySubscribed($model->phone, $model->user_id, $authorId)) {
            $model->addError('phone', 'Вы уже подписаны на этого автора.');
            return false;
        }

        $transaction = Yii::$app->db->beginTransaction();
        try {
            if (!$model->save()) {
                throw new Exception('Ошибка сохранения подписки.');
            }

            $this->sendNotification($model);

            $transaction->commit();
            return true;
        } catch (Exception $e) {
            $transaction->rollBack();
            Yii::error($e->getMessage());
            return false;
        }
    }

    private function isAlreadySubscribed(?string $phone, ?int $userId, int $authorId): bool
    {
        $query = Subscribe::find()->where(['author_id' => $authorId]);
        if ($userId) {
            return $query->andWhere(['user_id' => $userId])->exists();
        }
        return $query->andWhere(['phone' => $phone])->exists();
    }

    private function sendNotification(Subscribe $model): void
    {
        Yii::info("Новая подписка: Автор ID {$model->author_id}, Телефон {$model->phone}", 'subscription');
    }
}