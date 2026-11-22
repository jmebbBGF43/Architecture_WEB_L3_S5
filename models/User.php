<?php

declare(strict_types=1);

namespace app\models;

use yii\base\BaseObject;
use yii\web\IdentityInterface;
use app\models\MyUsers;

class User extends BaseObject implements IdentityInterface
{
    public int|string $id = '';
    public string $username = '';
    public string $passwordHash = '';
    public string $authKey = '';
    public string $accessToken = '';
//    private static array $_users = [
//        '100' => [
//            'id' => '100',
//            'username' => 'admin',
//            // password: admin
//            'passwordHash' => '$2y$13$gYAywKSkhfZDq9FLNdm7buKnvlRxDexf5xipSMAxQPDUxpaptmZJu',
//            'authKey' => 'test100key',
//            'accessToken' => '100-token',
//        ],
//        '101' => [
//            'id' => '101',
//            'username' => 'demo',
//            // password: demo
//            'passwordHash' => '$2y$13$alRLq1PGVMlGYwS/Y3iy3ewQns1Z8ol8Iq6Zb5k7ZwEhblA1aL29y',
//            'authKey' => 'test101key',
//            'accessToken' => '101-token',
//        ],
//    ];
    /**
     * {@inheritdoc}
     */
    public static function findIdentity($id)
    {
        $userDB = MyUsers::findOne($id);

        // Syntaxe classique lisible : si on a trouvé un utilisateur
        if ($userDB !== null) {
            $user = new static();
            // On mappe manuellement les colonnes de la BDD vers les propriétés de la classe
            $user->id = $userDB->id;
            $user->username = $userDB->identifiant;
            $user->passwordHash = $userDB->motpasse;

            return $user;
        } else {
            return null;
        }
    }
    /**
     * {@inheritdoc}
     */
    public static function findIdentityByAccessToken($token, $type = null): static|null
    {
        foreach (self::$_users as $user) {
            if ($user['accessToken'] === $token) {
                return new static($user);
            }
        }

        return null;
    }

    /**
     * Finds user by username
     *
     * @param string $username
     * @return static|null
     */
    public static function findByUsername($username)
    {
        // On cherche dans la colonne 'identifiant' et non 'username'
        $userDB = MyUsers::find()->where(['identifiant' => $username])->one();

        if ($userDB !== null) {
            $user = new static();
            $user->id = $userDB->id;
            $user->username = $userDB->identifiant;
            $user->passwordHash = $userDB->motpasse;

            return $user;
        } else {
            return null;
        }
    }

    /**
     * {@inheritdoc}
     */
    public function getId(): int|string
    {
        return $this->id;
    }

    /**
     * {@inheritdoc}
     */
    public function getAuthKey(): string|null
    {
        return $this->authKey;
    }

    /**
     * {@inheritdoc}
     */
    public function validateAuthKey($authKey): bool
    {
        return $this->authKey === $authKey;
    }
    public function validatePassword($password)
    {
        // On compare le mot de passe tapé (haché en sha1) avec le hash de la BDD
        return $this->passwordHash === sha1($password);
    }
}
