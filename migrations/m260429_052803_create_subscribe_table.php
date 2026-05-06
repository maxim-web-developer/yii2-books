<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%subscribe}}`.
 */
class m260429_052803_create_subscribe_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%subscribe}}', [
            'id' => $this->primaryKey(),
            'username' => $this->string()->notNull(),
            'phone' => $this->string(20)->notNull(),
            'author_id' => $this->integer()->notNull(),
            'user_id' => $this->integer()->null(),
            'created_at' => $this->integer()->notNull(),
        ]);

        $this->addForeignKey(
            'fk-subscribe-author-id',
            'subscribe',
            'author_id',
            'author',
            'id',
            'SET DEFAULT',
            'SET DEFAULT'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey('fk-subscribe-author-id', '{{%subscribe}}');
        $this->dropTable('{{%subscribe}}');
    }
}
