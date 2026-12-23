<?php

namespace app\models;

use yii\db\ActiveRecord;
use Yii;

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

    public function annuler(): bool
    {
        $transaction = Yii::$app->db->beginTransaction();

        try {
            if ($this->delete() === false) {
                $transaction->rollBack();
                return false;
            }

            $transaction->commit();
            return true;
        } catch (\Throwable $e) {
            $transaction->rollBack();
            return false;
        }
    }
}
