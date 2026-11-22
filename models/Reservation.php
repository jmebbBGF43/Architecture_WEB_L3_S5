<?php

namespace app\models;

use yii\db\ActiveRecord;

class Reservation extends ActiveRecord
{
    public static function tableName() {
        return 'fredouil.reservation';
    }

    public function getInternauteObj() {
        return $this->hasOne(Internaute::class, ['id' => 'voyageur']);
    }

    public function getVoyageObj() {
        return $this->hasOne(Voyage::class, ['id' => 'voyage']);
    }

    public static function getReservationsByVoyageId(int $id): array {
        return static::findAll(['voyage' => $id]);
    }
}
