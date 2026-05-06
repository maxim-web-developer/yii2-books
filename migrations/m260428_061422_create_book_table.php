<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%book}}`.
 */
class m260428_061422_create_book_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%book}}', [
            'id' => $this->primaryKey(),
            'name' => $this->string()->notNull(),
            'year' => $this->integer()->notNull(),
            'short_description' => $this->string()->notNull(),
            'isbn' => $this->string(13)->notNull(),
            'image' => $this->string()->null(),
            'user_id' => $this->integer()->null(),
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
        ]);

        $this->createIndex('idx-book-name', '{{%book}}', 'name');
        $this->createIndex('idx-book-year', '{{%book}}', 'year');
        $this->createIndex('idx-book-short_description', '{{%book}}', 'short_description');

        $this->addForeignKey(
            'fk-book-user-id',
            '{{%book}}',
            'user_id',
            '{{%user}}',
            'id',
            'SET NULL',
            'CASCADE'
        );

        $templates = [
            'основы' => ['Тайны', 'Искусство', 'История', 'Путь', 'Философия', 'Секреты', 'Мир', 'Код', 'Архитектура', 'Призраки'],
            'прилагательные' => ['древнего', 'цифрового', 'забытого', 'великого', 'последнего', 'нового', 'темного', 'чистого', 'скрытого', 'бесконечного'],
            'существительные' => ['города', 'разума', 'океана', 'кода', 'времени', 'неба', 'леса', 'мира', 'человека', 'будущего']
        ];

        $books = [];

        while (count($books) < 100) {
            $title = $templates['основы'][array_rand($templates['основы'])] . ' ' .
                $templates['прилагательные'][array_rand($templates['прилагательные'])] . ' ' .
                $templates['существительные'][array_rand($templates['существительные'])];

            // Добавляем только если такого названия еще нет
            if (!in_array($title, $books)) {
                $books[] = $title;
            }
        }

        $random_books = [];

        foreach ($books as $book) {
            $random_books[] = [
                $book,
                rand(2000, 2026),
                'Краткое описание книги ' . $book,
                (string) random_int(1000000000000, 9999999999999),
                rand(1,4),
                time(),
                time()
            ];
        }



        $this->batchInsert('{{%book}}',
            ['name', 'year', 'short_description', 'isbn', 'user_id', 'created_at', 'updated_at'],
            $random_books
        );


    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey('fk-book-user-id', '{{%book}}');
        $this->dropTable('{{%book}}');
    }
}
