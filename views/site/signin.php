<?php

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */

/** @var app\models\SigninForm $model */

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

$this->title = 'Creez vous à votre compte';
$this->params['breadcrumbs'][] = $this->title;
$this->params['meta_description'] = 'Crers ton compte de merde';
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
                            Bonjour
                        </h2>
                        <p class="opacity-75 mb-0 login-brand-text">
                            Creez Votre compte pour commencer à utliser la platforme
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
                    </div>

                    <?php $form = ActiveForm::begin(['method' => 'post', 'id' => 'signin-form']); ?>

                    <div class="mb-1">
                        <?= $form->field($model, 'pseudo', [
                            'options' => ['class' => 'mb-0'],
                            'template' => sprintf($htmlIcon, '&#128081;'),
                            'inputOptions' => [
                                'class' => 'form-control',
                                'placeholder' => 'Choisiez votre Pseudonyme',
                                'autofocus' => true,
                            ],
                        ])->textInput()->label('Pseudonyme', $labelOptions) ?>
                    </div>

                    <div class="mb-1">
                        <?= $form->field($model, 'nom', [
                            'options' => ['class' => 'mb-0'],
                            'template' => sprintf($htmlIcon, '&#128100;'),
                            'inputOptions' => [
                                'class' => 'form-control',
                                'placeholder' => 'Entrez votre nom',
                            ],
                        ])->textInput()->label('Nom d\'utilisateur', $labelOptions) ?>
                    </div>

                    <div class="mb-1">
                        <?= $form->field($model, 'prenom', [
                            'options' => ['class' => 'mb-0'],
                            'template' => sprintf($htmlIcon, '&#128100;'),
                            'inputOptions' => [
                                'class' => 'form-control',
                                'placeholder' => 'Entrez votre prenom',
                            ],
                        ])->textInput()->label('Prenom d\'utilisateur', $labelOptions) ?>
                    </div>

                    <div class="mb-1">
                        <?= $form->field($model, 'mail', [
                            'options' => ['class' => 'mb-0'],
                            'template' => sprintf($htmlIcon, '&#128231;'),
                            'inputOptions' => [
                                'class' => 'form-control',
                                'placeholder' => 'Entrez votre EMail',
                            ],
                        ])->input('email', ['placeholder' => 'votre@mail.fr'])->label('Adress EMail', $labelOptions) ?>
                    </div>

                    <div class="mb-1">
                        <?= $form->field($model, 'permis', [
                            'options' => ['class' => 'mb-0'],
                            'template' => sprintf($htmlIcon, '&#128664;'),
                            'inputOptions' => [
                                'class' => 'form-control',
                                'placeholder' => 'Entrez votre permis',
                            ],
                        ])->textInput()->label('Permis de l\'utilisateur (optionelle)', $labelOptions) ?>
                    </div>

                    <div class="mb-1">
                        <?= $form->field($model, 'pass', [
                            'options' => ['class' => 'mb-0'],
                            'template' => sprintf($htmlIcon, '&#128274;'),
                            'inputOptions' => [
                                'class' => 'form-control',
                                'placeholder' => 'Mot de passe',
                            ],
                        ])->passwordInput()->label('Votre mot de passe', $labelOptions) ?>
                    </div>

                    <div class="">
                        <?= $form->field($model, 'passConf', [
                            'options' => ['class' => 'mb-0'],
                            'template' => sprintf($htmlIcon, '&#128274;'),
                            'inputOptions' => [
                                'class' => 'form-control',
                                'placeholder' => 'Confirmer votre mot de passe',
                            ],
                        ])->passwordInput()->label(false) ?>
                    </div>


                    <div class="mt-4 d-grid">
                        <?= Html::submitButton(
                            'Créer mon compte',
                            [
                                'class' => 'btn login-btn btn-lg rounded-3 text-white',
                                'name' => 'signin-button',
                            ],
                        ) ?>
                    </div>

                    <?php ActiveForm::end(); ?>

                </div>
            </div>

        </div>
    </div>
</div>
