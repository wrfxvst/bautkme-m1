<?php

namespace app\models;

use yii\db\ActiveRecord;

class BookCondition extends ActiveRecord
{
    public static function tableName()
    {
        return 'book_conditions';
    }
    
    public static function getConditions()
    {
        return self::find()->indexBy('id')->column();
    }
}