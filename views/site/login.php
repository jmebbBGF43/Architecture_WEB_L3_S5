<?php

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */

/** @var app\models\LoginForm $model */

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

$this->title = 'Connectez vous à votre compte';
$this->params['breadcrumbs'][] = $this->title;
$this->params['meta_description'] = 'Log in to access your Yii2 application account.';
$this->params['meta_keywords'] = 'yii, yii2, login, sign in, authentication';
$htmlIcon = <<<HTML
{label}<div class="input-group"><span class="input-group-text" aria-hidden="true">%s</span>{input}</div>{error}{hint}
HTML;
$labelOptions = ['class' => 'form-label fw-semibold small'];
?>
<div class="site-login d-flex align-items-center justify-content-center py-5">
    <div class="card border-0 overflow-hidden login-split-card">
        <div class="row g-0">

            <!-- Brand panel -->
            <div class="col-md-5 d-none d-md-flex login-brand-panel text-white">
                <div class="d-flex flex-column justify-content-between p-4 p-lg-5 w-100">
                    <div>
                        <?= Html::img('@web/images/CeriCarLogoWhite.svg', ['alt' => 'CeriCar', 'class' => 'align-text-bottom footer-logo-light', 'height' => '50',],) ?>
                    </div>
                    <div>
                        <h2 class="fw-bold mb-3 login-brand-title">
                            ReBonjour
                        </h2>
                        <p class="opacity-75 mb-0 login-brand-text">
                            Connectez vous à votre compte CeriCar pouér manadger votre compte
                        </p>
                    </div>
                </div>
            </div>

            <!-- Form panel -->
            <div class="col-md-7 border border-1 rounded-end border-bleu-clair">
                <div class="p-4 p-lg-5">
                    <div class="text-center mb-4">
                        <!-- Mobile-only logo -->
                        <h1 class="h3 fw-bold mb-1"><?= Html::encode($this->title) ?></h1>
                        <p class="text-body-secondary small">Entrez vos informations pour continuer</p>
                    </div>

                    <?php $form = ActiveForm::begin(['method' => 'post', 'id' => 'login-form']); ?>

                    <div class="mb-3">
                        <?= $form->field($model, 'pseudo', [
                            'options' => ['class' => 'mb-0'],
                            'template' => sprintf($htmlIcon, '&#128100;'),
                            'inputOptions' => [
                                'class' => 'form-control',
                                'placeholder' => 'nom d\'utilisatuer',
                                'autofocus' => true,
                            ],
                        ])->textInput()->label('Nom d\'utilisateur', $labelOptions) ?>
                    </div>

                    <div class="mb-3">
                        <?= $form->field($model, 'password', [
                            'options' => ['class' => 'mb-0'],
                            'template' => sprintf($htmlIcon, '&#128274;'),
                            'inputOptions' => [
                                'class' => 'form-control',
                                'placeholder' => 'Mot de passe',
                            ],
                        ])->passwordInput()->label('Votre mot de passe', $labelOptions) ?>
                    </div>

<!--                    <div class="mb-4">-->
<!--                        --><?php //= $form->field($model, 'rememberMe',)->checkbox() ?>
<!--                    </div>-->

                    <div class="mt-4 d-grid">
                        <?= Html::submitButton(
                            'Connexion',
                            [
                                'class' => 'btn login-btn btn-lg rounded-3 text-white',
                                'name' => 'login-button',
                            ],
                        ) ?>
                    </div>

                    <?php ActiveForm::end(); ?>

<!--                    <div class="text-body-secondary text-center mt-3 small">-->
<!--                        You may login with <strong>admin/admin</strong> or <strong>demo/demo</strong>.<br>-->
<!--                        To modify the username/password, check <code>app\models\User::$users</code>.-->
<!--                    </div>-->

                </div>
            </div>

        </div>
    </div>
</div>
