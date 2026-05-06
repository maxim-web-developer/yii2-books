<?php

namespace app\models;

use Yii;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveQuery;
use yii\db\Expression;
use yii\helpers\ArrayHelper;

/**
 * This is the model class for table "book".
 *
 * @property int $id
 * @property string $name
 * @property int|null $year
 * @property string|null $short_description
 * @property string|null $isbn
 * @property string|null $image
 * @property int|null $user_id
 * @property int $created_at
 * @property int $updated_at
 */
class Book extends \yii\db\ActiveRecord
{

    public $author;

    /**
     * {@inheritdoc}
     */
    public static function tableName() : string
    {
        return 'book';
    }

    /**
     * {@inheritdoc}
     */
    public function rules(): array
    {
        return [
            [['year', 'short_description', 'isbn', 'image', 'user_id'], 'default', 'value' => null],
            [['name', 'year', 'short_description', 'isbn'], 'required'],
            [['user_id'], 'integer'],
            [['name'], 'string', 'min' => 5, 'max' => 255],
            [['short_description'], 'string', 'min' => 20, 'max' => 255],
            [['image'], 'file', 'skipOnEmpty' => true, 'extensions' => 'png, jpg, jpeg', 'maxSize' => 1024 * 1024 * 5],
            ['isbn', 'match', 'pattern' => '/^\d{13}$/', 'message' => 'Поле должно содержать ровно 13 цифр.'],
            ['year', 'match', 'pattern' => '/^\d{4}$/', 'message' => 'Поле должно содержать ровно 4 цифры.'],
            [['author'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'name' => 'Название',
            'year' => 'Год издания',
            'short_description' => 'Краткое описание',
            'isbn' => 'ISBN',
            'image' => 'Изображение обложки',
            'user_id' => 'User ID',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
            'author' => 'Авторы',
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
        if ($this->short_description) {
            $this->short_description = preg_replace('/\s+/u', ' ', trim((string)$this->short_description));
        }

        return parent::beforeValidate();
    }

    /**
     * Gets query for [[AuthorToBooks]].
     */
    public function getAuthorToBooks() : ActiveQuery
    {
        return $this->hasMany(AuthorToBook::class, ['book_id' => 'id']);
    }

    /**
     * Gets query for [[User]].
     */
    public function getUser() : ActiveQuery
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }
}
