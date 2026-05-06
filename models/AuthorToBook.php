<?php

namespace app\models;

use Yii;
use yii\db\ActiveQuery;
use yii\db\ActiveRecord;

/**
 * This is the model class for table "author_to_book".
 *
 * @property int $id
 * @property int|null $author_id
 * @property int|null $book_id
 *
 * @property Author $author
 * @property Book $book
 */
class AuthorToBook extends ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName() : string
    {
        return 'author_to_book';
    }

    /**
     * {@inheritdoc}
     */
    public function rules(): array
    {
        return [
            [['author_id', 'book_id'], 'default', 'value' => null],
            [['author_id', 'book_id'], 'integer'],
            [['author_id'], 'exist', 'skipOnError' => true, 'targetClass' => Author::class, 'targetAttribute' => ['author_id' => 'id']],
            [['book_id'], 'exist', 'skipOnError' => true, 'targetClass' => Book::class, 'targetAttribute' => ['book_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'author_id' => 'Author ID',
            'book_id' => 'Book ID',
        ];
    }

    /**
     * Gets query for [[Author]].
     */
    public function getAuthor() : ActiveQuery
    {
        return $this->hasOne(Author::class, ['id' => 'author_id']);
    }

    /**
     * Gets query for [[Book]].
     */
    public function getBook() : ActiveQuery
    {
        return $this->hasOne(Book::class, ['id' => 'book_id']);
    }

}
