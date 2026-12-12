<?php

namespace app\models;

use Yii;
use yii\base\Model;

class SigninForm extends Model
{
    public $pseudo;
    public $pass;
    public $passConf;
    public $nom;
    public $prenom;
    public $mail;
    public $photo; //https://img.icons8.com/user
    public $permis = null;
    private Internaute|null $internaute = null;

    public function rules()
    {
        return [
            [['pseudo', 'pass', 'passConf', 'nom', 'prenom', 'mail',], 'required', 'message' => 'Ce champ est obligatoire'],
            ['pseudo', 'unique', 'targetClass' => Internaute::class, 'targetAttribute' => 'pseudo', 'message' => 'Ce pseudo est déjà pris.'],
            ['mail', 'unique', 'targetClass' => Internaute::class, 'targetAttribute' => 'mail', 'message' => 'Cette Email est déjà utilisé.'],
            ['passConf', 'compare', 'compareAttribute' => 'pass', 'message' => 'Les mots de passe ne correspondent pas.'],
            ['pseudo', 'trim'],
            [['pseudo', 'nom', 'prenom'], 'string', 'min' => 3, 'max' => 50, 'tooSmall' => 'Minimum 3 characters', 'tooBig' => 'Maximum 150 characters'],
            ['mail', 'trim'],
            ['mail', 'email', 'message' => 'Format de mail non conforme'],

        ];
    }

    public function createAccount(): bool
    {
        if ($this->validate()) {
            $internaute = new Internaute();
            $internaute->pseudo = $this->pseudo;
            $internaute->nom = $this->nom;
            $internaute->prenom = $this->prenom;
            $internaute->mail = $this->mail;
            $internaute->pass = $this->pass;
            $internaute->permis = $this->permis;
            $internaute->photo = $this->photo;
            $internaute->encryptePassword();
            if ($internaute->save()) {
                Yii::$app->user->login($internaute);
                return true;
            }
        }
        return false;
    }
}
