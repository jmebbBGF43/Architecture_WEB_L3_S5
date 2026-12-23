<?php

namespace app\models;

use yii\db\ActiveRecord;
use Yii;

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

    public static function getCorrespondances(string $depart, string $arrivee, int $nbPlace, int $maxProfondeur = 10): array
    {
        $departClean = trim($depart);
        $arriveeClean = trim($arrivee);

        if ($departClean === '' || $arriveeClean === '' || $maxProfondeur < 1) {
            return [];
        }

        $tousLesVoyages = static::find()->with('trajetObj')->all();
        $resultats = [];

        foreach ($tousLesVoyages as $voyage) {
            $trajetCourant = $voyage->trajetObj;
            if ($trajetCourant === null) {
                continue;
            }
            if (trim((string) $trajetCourant->depart) !== $departClean) {
                continue;
            }
            if ($voyage->getNbPlacesRestantes() < $nbPlace) {
                continue;
            }

            $cheminInitial = [$voyage];
            $visites = [(int) $trajetCourant->id => true];

            if (trim((string) $trajetCourant->arrivee) === $arriveeClean) {
                $resultats[] = $cheminInitial;
            } elseif ($maxProfondeur > 1) {
                $suites = static::explorerCorrespondances($tousLesVoyages,$voyage,$arriveeClean,$nbPlace,1,$maxProfondeur,$cheminInitial,$visites);
                foreach ($suites as $suite) {
                    $resultats[] = $suite;
                }
            }
        }

        return $resultats;
    }

    private static function explorerCorrespondances(array $tousLesVoyages,Voyage $voyagePrecedent,string $arriveeCible,int $nbPlace,int $profondeurActuelle,int $maxProfondeur,array $cheminActuel,array $visites): array {
        if ($profondeurActuelle >= $maxProfondeur) {
            return [];
        }

        $trajetPrecedent = $voyagePrecedent->trajetObj;
        if ($trajetPrecedent === null) {
            return [];
        }

        $heureArriveeEstimee = (float) $voyagePrecedent->heuredepart + ((float) $trajetPrecedent->distance / 60.0);
        $heureDepartMinimum = (int) ceil($heureArriveeEstimee);
        $villeEtape = trim((string) $trajetPrecedent->arrivee);
        $cheminsTrouves = [];

        foreach ($tousLesVoyages as $prochainVoyage) {
            $prochainTrajet = $prochainVoyage->trajetObj;
            if ($prochainTrajet === null) {
                continue;
            }
            if (trim((string) $prochainTrajet->depart) !== $villeEtape) {
                continue;
            }
            if ((int) $prochainVoyage->heuredepart < $heureDepartMinimum) {
                continue;
            }
            if ($prochainVoyage->getNbPlacesRestantes() < $nbPlace) {
                continue;
            }
            if (isset($visites[(int) $prochainTrajet->id])) {
                continue;
            }

            $nouveauChemin = $cheminActuel;
            $nouveauChemin[] = $prochainVoyage;

            $nouvellesVisites = $visites;
            $nouvellesVisites[(int) $prochainTrajet->id] = true;

            if (trim((string) $prochainTrajet->arrivee) === $arriveeCible) {
                $cheminsTrouves[] = $nouveauChemin;
            } elseif ($profondeurActuelle + 1 < $maxProfondeur) {
                $suites = static::explorerCorrespondances($tousLesVoyages,$prochainVoyage,$arriveeCible,$nbPlace,$profondeurActuelle + 1,$maxProfondeur,$nouveauChemin,$nouvellesVisites                );
                foreach ($suites as $suite) {
                    $cheminsTrouves[] = $suite;
                }
            }
        }

        return $cheminsTrouves;
    }
    public function supprimerAvecReservations(): bool
    {
        $transaction = Yii::$app->db->beginTransaction();

        try {
            Reservation::deleteAll(['voyage' => $this->id]);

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
