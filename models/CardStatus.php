<?php

namespace app\models;

use yii\db\ActiveRecord;

class CardStatus extends ActiveRecord
{
    public static function tableName()
    {
        return 'card_statuses';
    }
    
    public static function getStatuses()
    {
        return self::find()->indexBy('id')->column();
    }
}