<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%author}}`.
 */
class m260428_061408_create_author_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%author}}', [
            'id' => $this->primaryKey(),
            'name' => $this->string()->notNull(),
            'lastname' => $this->string()->notNull(),
            'surname' => $this->string()->null(),
            'user_id' => $this->integer()->null(),
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
        ]);

        $this->createIndex('idx-author-name', '{{%author}}', 'name');
        $this->createIndex('idx-author-lastname', '{{%author}}', 'lastname');
        $this->createIndex('idx-author-surname', '{{%author}}', 'surname');

        $this->addForeignKey(
            'fk-author-user-id',
            '{{%author}}',
            'user_id',
            '{{%user}}',
            'id',
            'SET NULL',
            'CASCADE'
        );

        $names = ['Александр', 'Дмитрий', 'Сергей', 'Андрей', 'Алексей'];
        $lastnames = ['Иванов', 'Петров', 'Сидоров', 'Кузнецов', 'Смирнов'];
        $surnames = ['Иванович', 'Петрович', 'Сергеевич', 'Алексеевич', 'Николаевич'];

        $random_users = [];
        for ($i = 1; $i <= 50; $i++) {
            $random_users[] = [
                $names[array_rand($names)],
                $lastnames[array_rand($lastnames)],
                $surnames[array_rand($surnames)],
                rand(1,4),
                time(),
                time()
            ];
        }

        $this->batchInsert('{{%author}}',
            ['name', 'lastname', 'surname', 'user_id', 'created_at', 'updated_at'],
            $random_users
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey('fk-author-user-id', '{{%author}}');
        $this->dropTable('{{%author}}');
    }
}
