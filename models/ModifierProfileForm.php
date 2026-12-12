<?php

namespace app\models;

use Yii;
use yii\base\Model;

class ModifierProfileForm extends Model
{

    public $pseudo;
    public $pass;
    public $passConf;
    public $nom;
    public $prenom;
    public $mail;
    public $photo; //https://img.icons8.com/user
    public $permis;
    private Internaute|null $internaute = null;

    public function rules()
    {
        $userId = Yii::$app->user->id;

        return [
            [['pseudo', 'photo', 'nom', 'prenom', 'mail'], 'required', 'message' => 'Ce champ est obligatoire'],
            ['pseudo', 'unique', 'targetClass' => Internaute::class, 'targetAttribute' => 'pseudo', 'filter' => ['!=', 'id', $userId], 'message' => 'Ce pseudo est déjà pris.',],
            ['mail', 'unique', 'targetClass' => Internaute::class, 'targetAttribute' => 'mail', 'filter' => ['!=', 'id', $userId], 'message' => 'Cette Email est déjà utilisé.',],
            ['passConf', 'compare', 'compareAttribute' => 'pass', 'message' => 'Les mots de passe ne correspondent pas.'],
            ['pseudo', 'trim'],
            [['pseudo', 'nom', 'prenom'], 'string', 'min' => 3, 'max' => 50, 'tooSmall' => 'Minimum 3 characters', 'tooBig' => 'Maximum 50 characters'],
            ['mail', 'trim'],
            ['mail', 'email', 'message' => 'Format de mail non conforme'],
            [['permis', 'pass', 'passConf'], 'safe'],
        ];
    }

    public function modifInternaute(): bool
    {
        if ($this->validate()) {
            $internaute = Yii::$app->user->identity;
            if ($internaute === null) {
                return false;
            }
            $internaute->pseudo = $this->pseudo;
            $internaute->nom = $this->nom;
            $internaute->prenom = $this->prenom;
            $internaute->mail = $this->mail;
            $internaute->permis = $this->permis;
            $internaute->photo = $this->photo;

            if (!empty($this->pass)) {
                $internaute->pass = $this->pass;
                $internaute->encryptePassword();
            }
            return $internaute->save();
        }
        return false;
    }
}
