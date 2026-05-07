<?php

namespace app\models;

use yii\db\ActiveRecord;

/**
 * @property int $author_id
 * @property string phone
 * @property int $created_at
 */
class Subscription extends ActiveRecord
{
    public static function tableName()
    {
        return 'subscriptions';
    }

    public function rules()
    {
        return [
            [['author_id', 'phone'], 'required'],
            [['author_id', 'created_at'], 'integer'],
            ['author_id', 'exist', 'targetClass' => Author::class, 'targetAttribute' => 'id'],
            [['phone'], 'string', 'max' => 20],
            ['phone', 'match', 'pattern' => '/^\+?[78]\d{10}$/', 'message' => 'Введите корректный номер телефона (формат: +79001234567)'],
            [['author_id', 'phone'], 'unique', 'targetAttribute' => ['author_id', 'phone'],
                'message' => 'Вы уже подписаны на этого автора'],

        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id'         => 'ID',
            'author_id'  => 'Автор',
            'phone'      => 'Телефон',
            'created_at' => 'Дата подписки',
        ];
    }


    public function getAuthor()
    {
        return $this->hasOne(Author::class, ['id' => 'author_id']);
    }

    public function beforeSave($insert): bool
    {
        if (parent::beforeSave($insert)) {
            if ($insert) {
                $this->created_at = time();
            }
            // Нормализация номера телефона
            $this->phone = preg_replace('/[^+\d]/', '', $this->phone);
            return true;
        }
        return false;
    }

}