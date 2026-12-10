<?php

declare(strict_types=1);

namespace app\models;

use Yii;
use yii\base\Model;
use yii\base\Security;

/**
 * LoginForm is the model behind the login form.
 *
 * @property-read Internaute|null $internaute
 */
class LoginForm extends Model
{
    public string $pseudo = '';
    public string $password = '';
    public bool $rememberMe = true;
    private Internaute|null $internaute = null;
    private bool $internauteLoaded = false;
    public function __construct(private readonly Security $security, $config = [])
    {
        parent::__construct($config);
    }

    /**
     * @return array the validation rules.
     */
    public function rules(): array
    {
        return [
            // username and password are both required
            [['pseudo', 'password'], 'required', 'message' => 'Ce champ est requis'],
            // rememberMe must be a boolean value
            ['rememberMe', 'boolean'],
            // password is validated by validatePassword()
            ['password', 'validatePassword'],
        ];
    }

    /**
     * Validates the password.
     * This method serves as the inline validation for password.
     *
     * @param string $attribute the attribute currently being validated
     * @param array $params the additional name-value pairs given in the rule
     */
    public function validatePassword(string $attribute, array|null $params): void
    {
        if (!$this->hasErrors()) {
            $internaute = $this->getInternaute();

            if (!$internaute || !$internaute->validatePassword($this->password)) {
                $this->addError($attribute, 'Incorrect username or password.');
            }
        }
    }

    /**
     * Logs in a user using the provided username and password.
     * @return bool whether the user is logged in successfully
     */
    public function login(): bool
    {
        if ($this->validate()) {
            return Yii::$app->user->login($this->getInternaute(), $this->rememberMe ? 3600 * 24 * 30 : 0);
        }

        return false;
    }

    /**
     * Finds user by [[pseudo]]
     *
     * @return Internaute|null
     */
    public function getInternaute(): Internaute|null
    {
        if (!$this->internauteLoaded) {
            $this->internaute = Internaute::getUserByIdentifiant($this->pseudo);
            $this->internauteLoaded = true;
        }

        return $this->internaute;
    }
}
