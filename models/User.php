<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;
use yii\web\IdentityInterface;
use yii\behaviors\TimestampBehavior;

/**
 * Class User
 * @package app\models
 * @property int $id
 * @property string $username
 * @property string $password
 * @property string $full_name
 * @property string $phone
 * @property string $email
 * @property string $role
 * @property string $created_at
 * @property string $updated_at
 */
class User extends ActiveRecord implements IdentityInterface
{
    const ROLE_USER = 'user';
    const ROLE_ADMIN = 'admin';
    
    const SCENARIO_REGISTER = 'register';
    const SCENARIO_DEFAULT = 'default';
    
    public $password_input;
    public $password_repeat;

    public static function tableName()
    {
        return 'users';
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

    public function scenarios()
    {
        $scenarios = parent::scenarios();
        $scenarios[self::SCENARIO_REGISTER] = ['username', 'password_input', 'password_repeat', 'full_name', 'phone', 'email'];
        $scenarios[self::SCENARIO_DEFAULT] = ['username', 'full_name', 'phone', 'email'];
        return $scenarios;
    }

    public function rules()
    {
        return [
            [['username', 'full_name', 'phone', 'email'], 'required', 'message' => 'Это поле обязательно для заполнения'],
            
            ['username', 'unique', 'message' => 'Этот логин уже занят'],
            ['username', 'match', 'pattern' => '/^[a-zA-Z0-9_]+$/', 'message' => 'Логин должен содержать только латинские буквы, цифры и подчеркивания'],
            ['username', 'string', 'min' => 6, 'max' => 50, 'tooShort' => 'Логин должен содержать минимум 6 символов'],
            
            ['password_input', 'required', 'on' => self::SCENARIO_REGISTER, 'message' => 'Пароль обязателен для заполнения'],
            ['password_input', 'string', 'min' => 6, 'tooShort' => 'Пароль должен содержать минимум 6 символов'],
            ['password_repeat', 'required', 'on' => self::SCENARIO_REGISTER, 'message' => 'Повторение пароля обязательно'],
            ['password_repeat', 'compare', 'compareAttribute' => 'password_input', 'message' => 'Пароли не совпадают'],
            
            ['full_name', 'match', 'pattern' => '/^[а-яА-ЯёЁ\s]+$/u', 'message' => 'ФИО должно содержать только кириллические буквы и пробелы'],
            ['full_name', 'string', 'max' => 100],
            
            ['phone', 'match', 'pattern' => '/^\+7\(\d{3}\)-\d{3}-\d{2}-\d{2}$/', 'message' => 'Телефон должен быть в формате +7(XXX)-XXX-XX-XX'],
            
            ['email', 'email', 'message' => 'Введите корректный email адрес'],
            ['email', 'string', 'max' => 100],
            
            ['role', 'default', 'value' => self::ROLE_USER],
            ['role', 'in', 'range' => [self::ROLE_USER, self::ROLE_ADMIN]],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'username' => 'Логин',
            'password_input' => 'Пароль',
            'password_repeat' => 'Повторите пароль',
            'full_name' => 'ФИО',
            'phone' => 'Телефон',
            'email' => 'Email',
            'role' => 'Роль',
            'created_at' => 'Дата регистрации',
        ];
    }

    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            if ($this->password_input) {
                $this->password = Yii::$app->security->generatePasswordHash($this->password_input);
            }
            return true;
        }
        return false;
    }

    // IdentityInterface methods
    public static function findIdentity($id)
    {
        return static::findOne($id);
    }

    public static function findIdentityByAccessToken($token, $type = null)
    {
        return null;
    }

    public function getId()
    {
        return $this->id;
    }

    public function getAuthKey()
    {
        return null;
    }

    public function validateAuthKey($authKey)
    {
        return false;
    }

    public static function findByUsername($username)
    {
        return static::findOne(['username' => $username]);
    }

    public function validatePassword($password)
    {
        return Yii::$app->security->validatePassword($password, $this->password);
    }

    public function isAdmin()
    {
        return $this->role === self::ROLE_ADMIN;
    }
}