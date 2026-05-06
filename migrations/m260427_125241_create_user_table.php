<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%user}}`.
 */
class m260427_125241_create_user_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%user}}', [
            'id' => $this->primaryKey(),
			'username' => $this->string()->null(),
            'phone' => $this->string(20)->notNull()->unique(),
            'auth_key' => $this->string(32)->notNull(),
            'password_hash' => $this->string()->notNull(),
            'password_reset_token' => $this->string()->unique(),
            'email' => $this->string()->null()->unique(),
            'group' => "ENUM('admin', 'user') NOT NULL DEFAULT 'user'",
            'status' => $this->smallInteger()->notNull()->defaultValue(10),
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
        ]);

        $this->batchInsert('{{%user}}',
            ['username', 'phone', 'email', 'password_hash', 'auth_key', 'status', 'group', 'created_at', 'updated_at'],
            [
                ['admin', '+71111111110', 'adm@test.ru', Yii::$app->security->generatePasswordHash('admin'), Yii::$app->security->generateRandomString(), 10, 'admin', time(), time()],
                ['user1', '+71111111111', 'u1@test.ru', Yii::$app->security->generatePasswordHash('user1'), Yii::$app->security->generateRandomString(), 10, 'user', time(), time()],
                ['user2', '+71111111112', 'u2@test.ru', Yii::$app->security->generatePasswordHash('user2'), Yii::$app->security->generateRandomString(), 10, 'user', time(), time()],
                ['user3', '+71111111113', 'u3@test.ru', Yii::$app->security->generatePasswordHash('user3'), Yii::$app->security->generateRandomString(), 10, 'user', time(), time()],
            ]
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%user}}');
    }
}
