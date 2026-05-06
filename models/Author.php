<?php

namespace app\models;

use Yii;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveQuery;
use yii\db\ActiveRecord;

/**
 * This is the model class for table "author".
 *
 * @property int $id
 * @property string|null $name
 * @property string|null $lastname
 * @property string|null $surname
 * @property int|null $user_id
 * @property int $created_at
 * @property int $updated_at
 */
class Author extends ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName() : string
    {
        return 'author';
    }

    /**
     * {@inheritdoc}
     */
    public function rules(): array
    {
        return [
            [['name', 'lastname', 'surname', 'user_id'], 'default', 'value' => null],
            [['name', 'lastname'], 'required'],
            [['user_id'], 'integer'],
            [['name', 'lastname'], 'string', 'min' => 5, 'max' => 255],
            [['name', 'lastname', 'surname'], 'string', 'max' => 255],
            [['name', 'lastname', 'surname'], 'match',
                'pattern' => '/^[а-яё\s]+$/iu',
                'message' => 'Разрешены только русские буквы и пробелы.'
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'name' => 'Имя',
            'lastname' => 'Фамилия',
            'surname' => 'Отчество',
            'user_id' => 'User ID',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    public function behaviors(): array
    {
        return [
            [
                'class' => TimestampBehavior::class,
            ],
        ];
    }

    public function beforeValidate() : bool
    {
        if ($this->name) {
            $this->name = preg_replace('/\s+/u', ' ', trim((string)$this->name));
        }
        if ($this->lastname) {
            $this->lastname = preg_replace('/\s+/u', ' ', trim((string)$this->lastname));
        }
        if ($this->surname) {
            $this->surname = preg_replace('/\s+/u', ' ', trim((string)$this->surname));
        }

        return parent::beforeValidate();
    }

    public function getAuthorToBooks(): ActiveQuery
    {
        return $this->hasMany(AuthorToBook::class, ['author_id' => 'id']);
    }

    public function getUser(): ActiveQuery
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }

    /**
     * Получить список авторов конкретной книги
     * @return self[]
     */
    public static function getAuthorListByBook(int $bookId) : array
    {
        return self::find()
            ->alias('a')
            ->innerJoin('author_to_book ab', 'a.id = ab.author_id')
            ->where(['ab.book_id' => $bookId])
            ->all();
    }

    /**
     * Топ-10 авторов по количеству книг за конкретный год
     * @return array[]
     */
    public static function topAuthors(int $year): array
    {
        return (new \yii\db\Query())
            ->select([
                'a.id', 'a.name', 'a.lastname', 'a.surname',
                'b.year',
                'count' => 'COUNT(a.id)'
            ])
            ->from(['a' => self::tableName()])
            ->leftJoin('author_to_book ab', 'ab.author_id = a.id')
            ->leftJoin('book b', 'b.id = ab.book_id')
            ->where(['b.year' => $year])
            ->groupBy(['a.id', 'a.name', 'a.lastname', 'a.surname', 'b.year'])
            ->orderBy(['count' => SORT_DESC])
            ->limit(10)
            ->all();
    }
}
