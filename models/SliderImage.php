<?php

namespace app\models;

use yii\db\ActiveRecord;

class SliderImage extends ActiveRecord
{
    public static function tableName()
    {
        return 'slider_images';
    }
    
    public static function getActiveImages()
    {
        return self::find()
            ->where(['is_active' => 1])
            ->orderBy(['display_order' => SORT_ASC])
            ->all();
    }
}