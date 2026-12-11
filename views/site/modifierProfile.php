<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */

/** @var app\models\ModifierProfileForm $model */

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;
use yii\helpers\ArrayHelper;

$this->title = 'Modifier Vos Informations';
$this->params['breadcrumbs'][] = $this->title;
$this->params['meta_description'] = 'Crers ton compte de merde';
$this->params['meta_keywords'] = 'yii, yii2, login, sign in, authentication';
$htmlIcon = <<<HTML
{label}<div class="input-group"><span class="input-group-text" aria-hidden="true">%s</span>{input}</div>{error}{hint}
HTML;
$labelOptions = ['class' => 'form-label fw-semibold small'];

?>


<h1 class="text-bleu-fonce fw-bold mb-4"><?= Html::encode('Mon profil') ?></h1>

<div class="col border border-1 rounded-end border-bleu-clair">
    <div class="p-4 p-lg-5">
        <div class="text-center mb-4">
            <!-- Mobile-only logo -->
            <h1 class="h3 fw-bold mb-1"><?= Html::encode($this->title) ?></h1>
        </div>

        <?php $form = ActiveForm::begin(['method' => 'post', 'id' => 'modifier-profile-form']); ?>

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
            <?= $form->field($model, 'photo', [
                'options' => ['class' => 'mb-0'],
                'template' => sprintf($htmlIcon, '&#128247;'),
                'inputOptions' => [
                    'class' => 'form-control',
                    'placeholder' => 'URL photo de profile',
                ],
            ])->textInput()->label('Photo de profile', $labelOptions) ?>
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
                'Modifier les informations',
                [
                    'class' => 'btn login-btn btn-lg rounded-3 text-white',
                    'name' => 'modifierProfile-button',
                ],
            ) ?>
        </div>

        <?php ActiveForm::end(); ?>

    </div>
</div>
