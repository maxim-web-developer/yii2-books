<?php

namespace app\models;

use Yii;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveQuery;
use yii\db\ActiveRecord;

/**
 * This is the model class for table "subscribe".
 *
 * @property int $id
 * @property string $username
 * @property string $phone
 * @property int $author_id
 * @property int|null $user_id
 * @property int $created_at
 *
 * @property Author $author
 */
class Subscribe extends ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName() : string
    {
        return 'subscribe';
    }

    /**
     * {@inheritdoc}
     */
    public function rules(): array
    {
        return [
            [['user_id'], 'default', 'value' => null],
            [['username', 'phone', 'author_id'], 'required'],
            [['author_id', 'user_id'], 'integer'],
            [['username'], 'string', 'min' => 5, 'max' => 255],
            [['phone'], 'string', 'max' => 20],
            [['author_id'], 'exist', 'skipOnError' => true, 'targetClass' => Author::class, 'targetAttribute' => ['author_id' => 'id']],
            [['username'], 'match',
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
            'username' => 'ФИО',
            'phone' => 'Телефон',
            'author_id' => 'Author ID',
            'user_id' => 'User ID',
            'created_at' => 'Created At',
        ];
    }

    public function behaviors(): array
    {
        return [
            [
                'class' => TimestampBehavior::class,
                'updatedAtAttribute' => false,
            ],
        ];
    }

    public function beforeValidate() : bool
    {
        if ($this->phone) {
            $this->phone = preg_replace('/[^\d]/', '', (string) $this->phone);
        }

        if ($this->username) {
            $this->username = preg_replace('/\s+/u', ' ', trim((string)$this->username));
        }

        return parent::beforeValidate();
    }

    public function getAuthor() : ActiveQuery
    {
        return $this->hasOne(Author::class, ['id' => 'author_id']);
    }

}
