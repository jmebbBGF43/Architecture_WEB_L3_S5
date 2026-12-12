<?php

namespace app\models;

use Yii;
use yii\base\Model;

class ReservationForm extends Model
{
    public int $nbPlaces = 1;

    public function rules(): array
    {
        return [
            ['nbPlaces', 'required', 'message' => 'Ce champ est obligatoire.'],
            ['nbPlaces', 'integer', 'min' => 1, 'max' => 10, 'tooSmall' => 'Minimum 1 place', 'tooBig' => 'Maximum 10 places'],
            ['nbPlaces', 'validatePlacesDisponibles'],
        ];
    }

    public function validatePlacesDisponibles(string $attribute): void
    {
        if ($this->hasErrors()) {
            return;
        }
    }

    public function enregistrer(Voyage $voyage, int $voyageurId): bool
    {
        if (!$this->validate()) {
            return false;
        }

        if ($voyage->conducteur === $voyageurId) {
            $this->addError('nbPlaces', 'Vous ne pouvez pas réserver votre propre voyage');
            return false;
        }

        $transaction = Yii::$app->db->beginTransaction();

        try {
            $voyageVerrouille = Voyage::find()->where(['id' => $voyage->id])->one();

            if ($voyageVerrouille === null) {
                $this->addError('nbPlaces', 'Voyage introuvable');
                $transaction->rollBack();
                return false;
            }

            $placesRestantes = $voyageVerrouille->getNbPlacesRestantes();
            if ($this->nbPlaces > $placesRestantes) {
                $this->addError('nbPlaces', 'Il ne reste que ' . $placesRestantes . ' place disponible');
                $transaction->rollBack();
                return false;
            }

            $reservation = new Reservation();
            $reservation->voyage = $voyageVerrouille->id;
            $reservation->voyageur = $voyageurId;
            $reservation->nbplaceresa = $this->nbPlaces;

            if (!$reservation->save()) {
                $this->addError('nbPlaces', "Impossible d'enregistrer la réservation");
                $transaction->rollBack();
                return false;
            }

            $transaction->commit();
            return true;
        } catch (\Throwable $e) {
            $transaction->rollBack();
            $this->addError('nbPlaces', "Erreur lors de l'enregistrement de la réservation");
            return false;
        }
    }
}
