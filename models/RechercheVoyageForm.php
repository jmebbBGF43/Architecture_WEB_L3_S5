<?php

namespace app\models;

use yii\base\Model;

class RechercheVoyageForm extends Model
{
    public $depart;
    public $arrivee;
    public $nbPlace;

    public function rules()
    {
        return [
            [['depart', 'arrivee'], 'required', 'message' => 'Ce champ est requis.'],
            [['depart', 'arrivee'], 'string', 'max' => 100],
            ['nbPlace', 'required'],
            ['nbPlace', 'integer', 'min' => 1, 'max' => 10, 'tooSmall' => 'Minimum 1 place.', 'tooBig' => 'Maximum 10 place.'],
            ['nbPlace', 'default', 'value' => 1],
        ];
    }
}
