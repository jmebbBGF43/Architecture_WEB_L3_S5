<?php

namespace app\models;

use yii\db\ActiveRecord;

class Voyage extends ActiveRecord
{
    public static function tableName() {
        return 'fredouil.voyage';
    }

    public function getTrajetObj() {
        return $this->hasOne(Trajet::class, ['id' => 'trajet']);
    }

    public function getInternauteObj() {
        return $this->hasOne(Internaute::class, ['id' => 'conducteur']);
    }

    public function getTypeVehiculeObj() {
        return $this->hasOne(TypeVehicule::class, ['id' => 'idtypev']);
    }

    public function getMarqueVehiculeObj() {
        return $this->hasOne(MarqueVehicule::class, ['id' => 'idmarquev']);
    }

    public function getReservationsObj() {
        return $this->hasMany(Reservation::class, ['voyage' => 'id']);
    }

    public static function getVoyagesByTrajetId(int $id_Trajet): array {
        return static::findAll(['trajet' => $id_Trajet]);
    }

    public static function getVoyagesByTrajetIdLibre(int $id_Trajet, $nbPassager): array {
        $voyagesLibre = [];
        $tempVoyages = static::getVoyagesByTrajetId($id_Trajet);
        foreach ($tempVoyages as $voyage) {
            $reservations = Reservation::findAll(['voyage' => $voyage->id]);
            $sum = 0;
            foreach($reservations as $reservation){
                $sum += $reservation->nbplaceresa;
            }
            if($voyage->nbplacedispo >= $sum + $nbPassager){
                $voyagesLibre[] = $voyage;
            }
        }
        return $voyagesLibre;
    }

    public static function getVoyagesByTrajetIdComplet(int $id_Trajet): array {
        $voyagesComplet = [];
        $tempVoyages = static::getVoyagesByTrajetId($id_Trajet);
        foreach ($tempVoyages as $voyage) {
            $reservations = Reservation::findAll(['voyage' => $voyage->id]);
            $sum = 0;
            foreach($reservations as $reservation){
                $sum += $reservation->nbplaceresa;
            }
            if($voyage->nbplacedispo <= $sum){
                $voyagesComplet[] = $voyage;
            }
        }
        return $voyagesComplet;
    }

    public static function getVoyagesByTrajetIdLibreTrop(int $id_Trajet,$nbPassager): array {
        $voyagesTropPassager = [];
        $tempVoyages = static::getVoyagesByTrajetId($id_Trajet);
        foreach ($tempVoyages as $voyage) {
            $reservations = Reservation::findAll(['voyage' => $voyage->id]);
            $sum = 0;
            foreach($reservations as $reservation){
                $sum += $reservation->nbplaceresa;
            }
            if($voyage->nbplacedispo <= $sum + $nbPassager && $voyage->nbplacedispo > $sum){
                $voyagesTropPassager[] = $voyage;
            }
        }
        return $voyagesTropPassager;
    }

    public static function getAllVoaygesListByTrajetId(int $id_Trajet, $nbPassager): array {
        $voyages = [[], [], []]; //libre, libre mais trop, complet
        $tempVoyages = static::getVoyagesByTrajetId($id_Trajet);
        foreach ($tempVoyages as $voyage) {
            $reservations = Reservation::findAll(['voyage' => $voyage->id]);
            $sum = 0;
            foreach($reservations as $reservation){
                $sum += $reservation->nbplaceresa;
            }
            if($voyage->nbplacedispo >= $sum + $nbPassager){
                $voyages[0][] = $voyage;
            }
            else if($voyage->nbplacedispo <= $sum + $nbPassager && $voyage->nbplacedispo > $sum){
                $voyages[1][] = $voyage;
            }
            else{
                $voyages[2][] = $voyage;
            }
        }
        return $voyages;
    }

    public function getNbPlacesRestantes() {
        $reservations = $this->reservationsObj;
        $sum = 0;
        foreach ($reservations as $reservation) {
            $sum += $reservation->nbplaceresa;
        }
        $result = $this->nbplacedispo - $sum;
        return $result < 0 ? 0 : $result;
    }

    public function getCoutTotal(int $nbPassagers) {
        if($this->trajetObj !== null){
            return round($this->trajetObj->distance * $this->tarif * $nbPassagers, 2);
        }
        return 0;
    }

    public function getPseudoConducteur() {
        return $this->internauteObj->pseudo;
    }
}
