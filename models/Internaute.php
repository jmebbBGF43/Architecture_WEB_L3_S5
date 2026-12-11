<?php

namespace app\models;

use yii\web\NotFoundHttpException;
use yii\db\ActiveRecord;
use yii\web\IdentityInterface;

class Internaute extends ActiveRecord implements IdentityInterface
{
    public static function tableName() {
        return 'fredouil.internaute';
    }

    public static function getUserByIdentifiant(string $pseudo): Internaute | null {
        $internaute = static::findOne(['pseudo' => $pseudo]);
        if($internaute === null) {
            return null; //throw new NotFoundHttpException("Cet utilisateur n'existe pas");
        }
        return $internaute;
    }

    public function getVoyagesObj() {
        return $this->hasMany(Voyage::class, ['conducteur' => 'id']);
    }

    public function getReservationsObj() {
        return $this->hasMany(Reservation::class, ['voyageur' => 'id']);
    }

    public static function findIdentity($id): Internaute|null {
        return static::findOne($id);
    }

    public static function findIdentityByAccessToken($token, $type = null) {
        return null; // pas d'API = il faut rajouter une colle à la table
    }

    public function getId(): int|string {
        return $this->id;
    }

    public function getAuthKey(): string|null {
        return null; //$this->authKey; il faut ajouter une collone à la table
    }

    public function validateAuthKey($authKey): bool {
        return false; //$this->authKey === $authKey; il faut ajouter une collone à la table
    }

    public function validatePassword(string $password): bool {
        return sha1($password) === $this->pass;
    }

    public function encryptePassword(): bool {
        $this->pass = sha1($this->pass);
        return true;
    }
}
