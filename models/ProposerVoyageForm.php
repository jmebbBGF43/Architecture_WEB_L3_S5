<?php
namespace app\models;

use Yii;
use yii\base\Model;

class ProposerVoyageForm extends Model
{
    public string $depart = '';
    public string $arrivee = '';
    public int $heuredepart = 8;
    public float|int|string $tarif = 0.1;
    public int $nbplacedispo = 3;
    public int|string $marquevehicule = '';
    public int|string $typevehicule = '';
    public string $contraintes = '';

    public function rules(): array
    {
        return [
            [['depart', 'arrivee', 'heuredepart', 'tarif', 'nbplacedispo'], 'required', 'message' => 'Ce champ est obligatoire'],
            [['depart', 'arrivee'], 'trim'],
            [['depart', 'arrivee'], 'string', 'min' => 2, 'max' => 100],
            ['arrivee', 'compare', 'compareAttribute' => 'depart', 'operator' => '!=', 'message' => "L'arrivée doit être différente du départ"],
            ['heuredepart', 'integer', 'min' => 0, 'max' => 23, 'tooSmall' => 'Heure entre 0 et 23.', 'tooBig' => 'Heur entre 0 et 23'],
            ['tarif', 'number', 'min' => 0.01, 'tooSmall' => 'Le tarif doit être supérieur à 0'],
            ['nbplacedispo', 'integer', 'min' => 1, 'max' => 10, 'tooSmall' => 'Minimum 1 place', 'tooBig' => 'Maximum 10 places'],
            [['marquevehicule', 'typevehicule'], 'safe'],
            [['contraintes'], 'string', 'max' => 500],
        ];
    }

    public function proposer(int $conducteurId): Voyage|null
    {
        if (!$this->validate()) {
            return null;
        }

        $trajet = Trajet::findOne([
            'depart' => $this->depart,
            'arrivee' => $this->arrivee,
        ]);

        if ($trajet === null) {
            $this->addError('depart', 'Aucun trajet existant trouvé pour ce départ et cette arrivée');
            return null;
        }

        $transaction = Yii::$app->db->beginTransaction();

        try {
            $voyage = new Voyage();
            $voyage->trajet = $trajet->id;
            $voyage->conducteur = $conducteurId;
            $voyage->heuredepart = $this->heuredepart;
            $voyage->tarif = $this->tarif;
            $voyage->nbplacedispo = $this->nbplacedispo;
            $voyage->contraintes = $this->contraintes;

            if ($this->marquevehicule !== '' && $this->marquevehicule !== null) {
                $voyage->idmarquev = $this->marquevehicule;
            } else {
                $voyage->idmarquev = 1;
            }

            if ($this->typevehicule !== '' && $this->typevehicule !== null) {
                $voyage->idtypev = $this->typevehicule;
            } else {
                $voyage->idtypev = 1;
            }

            if (!$voyage->save()) {
                $this->addError('depart', "Impossible d'enregistrer le voyaeg");
                $transaction->rollBack();
                return null;
            }

            $transaction->commit();
            return $voyage;
        } catch (\Throwable $e) {
            $transaction->rollBack();
            $this->addError('depart', 'Erreur lors de la création du voyagr' . $e->getMessage());
            return null;
        }
    }
}
