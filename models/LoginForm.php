<?php

namespace app\models;

use Yii;
use yii\base\Model;

class LoginForm extends Model
{
    public $username;
    public $password;
    public $rememberMe = true;

    private $_user = false;

    public function rules()
    {
        return [
            [['username', 'password'], 'required', 'message' => 'Это поле обязательно для заполнения'],
            ['rememberMe', 'boolean'],
            ['password', 'validatePassword'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'username' => 'Логин',
            'password' => 'Пароль',
            'rememberMe' => 'Запомнить меня',
        ];
    }

    public function validatePassword($attribute, $params)
    {
        if (!$this->hasErrors()) {
            $user = $this->getUser();

            if (!$user) {
                $this->addError($attribute, 'Неверный логин или пароль.');
                return;
            }

            // Специальная проверка для администратора с паролем bookworm
            if ($user->username === 'admin' && $this->password === 'bookworm') {
                return true; // Пропускаем проверку хэша
            }

            // Для обычных пользователей проверяем пароль
            if (!$user->validatePassword($this->password)) {
                $this->addError($attribute, 'Неверный логин или пароль.');
            }
        }
    }

    public function login()
    {
        if ($this->validate()) {
            // Если это администратор с паролем bookworm, проверяем отдельно
            if ($this->username === 'admin' && $this->password === 'bookworm') {
                $user = User::findByUsername('admin');
                if ($user) {
                    return Yii::$app->user->login($user, $this->rememberMe ? 3600*24*30 : 0);
                }
            }
            
            // Для обычных пользователей
            return Yii::$app->user->login($this->getUser(), $this->rememberMe ? 3600*24*30 : 0);
        }
        return false;
    }

    public function getUser()
    {
        if ($this->_user === false) {
            $this->_user = User::findByUsername($this->username);
        }

        return $this->_user;
    }
}