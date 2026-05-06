<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%author_to_book}}`.
 */
class m260428_061443_create_author_to_book_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%author_to_book}}', [
            'id' => $this->primaryKey(),
            'author_id' => $this->integer()->null(),
            'book_id' => $this->integer()->null(),
        ]);

        $this->createIndex('idx-author_to_book-author-id', '{{%author_to_book}}', 'author_id');
        $this->createIndex('idx-author_to_book-book-id', '{{%author_to_book}}', 'book_id');

        $this->addForeignKey(
            'fk-author_to_book-author-id',
            '{{%author_to_book}}',
            'author_id',
            '{{%author}}',
            'id',
            'SET NULL',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk-author_to_book-book-id',
            '{{%author_to_book}}',
            'book_id',
            '{{%book}}',
            'id',
            'SET NULL',
            'CASCADE'
        );

        $random_links = [];
        $pairs = [];

        for ($i = 1; $i <= 500; $i++) {
            $aId = rand(1, 50);
            $bId = rand(1, 100);
            $key = "{$aId}-{$bId}";

            if (!isset($pairs[$key])) {
                $pairs[$key] = true;
                $random_links[] = [$aId, $bId];
            }
        }

        $this->batchInsert('{{%author_to_book}}',
            ['author_id', 'book_id'],
            $random_links
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey('fk-author_to_book-author-id', '{{%author_to_book}}');
        $this->dropForeignKey('fk-author_to_book-book-id', '{{%author_to_book}}');
        $this->dropTable('{{%author_to_book}}');
    }
}
