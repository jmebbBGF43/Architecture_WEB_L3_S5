<?php

namespace app\models;

use yii\base\Model;

class RechercheVoyageForm extends Model
{
    public string $depart = '';
    public string $arrivee = '';
    public int $nbPlace = 1;
    public bool $correspondance = false;

    public function rules(): array
    {
        return [
            [['depart', 'arrivee', 'nbPlace'], 'required', 'message' => 'Ce champ est obligatoire'],
            [['depart', 'arrivee'], 'trim'],
            [['depart', 'arrivee'], 'string', 'min' => 2, 'max' => 100],
            ['nbPlace', 'integer', 'min' => 1, 'max' => 10],
            ['correspondance', 'boolean'],
        ];
    }
}
