<?php

declare(strict_types=1);

use yii\bootstrap5\ActiveForm;
use yii\helpers\Html;

$this->title = 'Bienvenue sur CeriCar';
?>

<div class="site-index py-5">
    <div class="p-5 mb-4 rounded-4 text-bleu-fonce">
        <h1 class="display-4 fw-bold mb-3">Bienvenue sur CeriCar</h1>
        <p class="lead mb-0">
            Trouvez un covoiturage simple et rapide parmis nos trajets disponibles :)
        </p>
    </div>
    <?php $form = ActiveForm::begin(['action' => ['site/research'], 'method' => 'post', 'id' => 'home-research-form',]); ?>
        <div class="row align-items-end border border-3 rounded-1 border-bleu-clair text-bleu-principal fw-bold bg-bleu-tres-clair">
            <div class='col-md-4'><?= $form->field($recherche, 'depart')->textInput(['placeholder' => 'Ville de départ']) ?></div>
            <div class='col-md-4'><?= $form->field($recherche, 'arrivee')->textInput(['placeholder' => "Ville d'arrivée"]) ?></div>
            <div class='col-md-2'><?= $form->field($recherche, 'nbPlace')->input('number', ['min' => 1, 'max' => 10, 'step' => 1, 'value' => (isset($recherche->nbPlace)) ? (int) $recherche->nbPlace : 1]) ?></div>
            <div class='col-md-2 mb-3'><?= Html::submitButton('Rechercher', ['class' => 'btn login-btn text-white w-100']) ?></div>
        </div>
    <?php ActiveForm::end(); ?>
</div>
