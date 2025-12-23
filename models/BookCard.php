<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;
use yii\behaviors\TimestampBehavior;

/**
 * Class BookCard
 * @package app\models
 * @property int $id
 * @property int $user_id
 * @property string $author
 * @property string $title
 * @property string $card_type
 * @property string|null $publisher
 * @property int|null $publication_year
 * @property string|null $binding
 * @property int|null $condition_id
 * @property int $status_id
 * @property string|null $admin_comment
 * @property int $is_active
 * @property string $created_at
 * @property string $updated_at
 * 
 * @property User $user
 * @property CardStatus $status
 * @property BookCondition $condition
 */
class BookCard extends ActiveRecord
{
    const TYPE_SHARE = 'share';
    const TYPE_WANT = 'want';
    
    const BINDING_HARD = 'hard';
    const BINDING_SOFT = 'soft';

    public static function tableName()
    {
        return 'book_cards';
    }

    public function behaviors()
    {
        return [
            [
                'class' => TimestampBehavior::class,
                'createdAtAttribute' => 'created_at',
                'updatedAtAttribute' => 'updated_at',
                'value' => new \yii\db\Expression('NOW()'),
            ],
        ];
    }

    public function rules()
    {
        return [
            [['author', 'title', 'card_type'], 'required', 'message' => 'Это поле обязательно для заполнения'],
            
            ['author', 'string', 'max' => 200],
            ['title', 'string', 'max' => 200],
            
            ['card_type', 'in', 'range' => [self::TYPE_SHARE, self::TYPE_WANT]],
            
            ['publisher', 'string', 'max' => 200],
            ['publisher', 'default', 'value' => null],
            
            ['publication_year', 'integer', 'min' => 1800, 'max' => date('Y'), 'skipOnEmpty' => true],
            ['publication_year', 'default', 'value' => null],
            
            ['binding', 'in', 'range' => [self::BINDING_HARD, self::BINDING_SOFT], 'skipOnEmpty' => true],
            ['binding', 'default', 'value' => null],
            
            ['condition_id', 'integer', 'skipOnEmpty' => true],
            ['condition_id', 'default', 'value' => null],
            ['condition_id', 'exist', 'skipOnError' => true, 'targetClass' => BookCondition::class, 'targetAttribute' => ['condition_id' => 'id']],
            
            ['status_id', 'default', 'value' => 1], // На рассмотрении
            ['status_id', 'exist', 'skipOnError' => true, 'targetClass' => CardStatus::class, 'targetAttribute' => ['status_id' => 'id']],
            
            ['admin_comment', 'string', 'skipOnEmpty' => true],
            ['admin_comment', 'default', 'value' => null],
            
            ['is_active', 'default', 'value' => 1],
            ['is_active', 'boolean'],
            
            ['user_id', 'default', 'value' => Yii::$app->user->id],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'author' => 'Автор книги',
            'title' => 'Название книги',
            'card_type' => 'Тип карточки',
            'publisher' => 'Издательство',
            'publication_year' => 'Год издания',
            'binding' => 'Переплет',
            'condition_id' => 'Состояние книги',
            'status_id' => 'Статус',
            'admin_comment' => 'Комментарий администратора',
            'is_active' => 'Активна',
            'created_at' => 'Дата создания',
            'card_type_name' => 'Тип карточки',
            'binding_name' => 'Переплет',
            'condition_name' => 'Состояние',
            'status_name' => 'Статус',
        ];
    }

    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            // Преобразуем пустые строки в null
            if ($this->binding === '') {
                $this->binding = null;
            }
            if ($this->condition_id === '') {
                $this->condition_id = null;
            }
            if ($this->publisher === '') {
                $this->publisher = null;
            }
            if ($this->publication_year === '') {
                $this->publication_year = null;
            }
            return true;
        }
        return false;
    }

    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }

    public function getStatus()
    {
        return $this->hasOne(CardStatus::class, ['id' => 'status_id']);
    }

    public function getCondition()
    {
        return $this->hasOne(BookCondition::class, ['id' => 'condition_id']);
    }

    public function getCardTypeName()
    {
        $types = [
            self::TYPE_SHARE => 'Готов поделиться',
            self::TYPE_WANT => 'Хочу в свою библиотеку',
        ];
        return $types[$this->card_type] ?? $this->card_type;
    }

    public function getBindingName()
    {
        $bindings = [
            self::BINDING_HARD => 'Твердый',
            self::BINDING_SOFT => 'Мягкий',
        ];
        return $bindings[$this->binding] ?? 'Не указано';
    }

    public function getConditionName()
    {
        return $this->condition ? $this->condition->name : 'Не указано';
    }

    public function getStatusName()
    {
        return $this->status ? $this->status->name : 'Неизвестно';
    }

    public function getCardTypeOptions()
    {
        return [
            self::TYPE_SHARE => 'Готов поделиться',
            self::TYPE_WANT => 'Хочу в свою библиотеку',
        ];
    }

    public function getBindingOptions()
    {
        return [
            self::BINDING_HARD => 'Твердый',
            self::BINDING_SOFT => 'Мягкий',
            '' => 'Не указано' // Добавим пустой вариант
        ];
    }

    public function canDelete()
    {
        return Yii::$app->user->id == $this->user_id && $this->status_id != 3; // Не отклоненные
    }

    public function canMarkUnrelevant()
    {
        return Yii::$app->user->id == $this->user_id && $this->is_active == 1;
    }
}