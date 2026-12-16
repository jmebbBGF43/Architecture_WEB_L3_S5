<?php

declare(strict_types=1);

use yii\bootstrap5\ActiveForm;
use yii\helpers\Html;

?>

<h1 class="text-bleu-fonce fw-bold mb-4">Rechercher un voyage</h1>

<?php $form = ActiveForm::begin(['method' => 'post', 'id' => 'form-research']); ?>
<div class="row align-items-end border border-3 rounded-1 border-bleu-clair text-bleu-principal fw-bold bg-bleu-tres-clair">
    <div class='col-md-4'><?= $form->field($recherche, 'depart')->textInput(['placeholder' => 'Ville de départ']) ?></div>
    <div class='col-md-4'><?= $form->field($recherche, 'arrivee')->textInput(['placeholder' => "Ville d'arrivée"]) ?></div>
    <div class='col-md-2'><?= $form->field($recherche, 'nbPlace')->input('number', ['min' => 1, 'max' => 10, 'step' => 1, 'value' => (isset($recherche->nbPlace)) ? (int) $recherche->nbPlace : 1]) ?></div>
    <div class='col-md-2 mb-3'><?= Html::submitButton('Rechercher', ['class' => 'btn login-btn text-white w-100']) ?></div>
    <div class='col-12 mb-2'>
        <?= $form->field($recherche, 'correspondance')->checkbox([
            'class' => 'form-check-input',
        ])->label('Autoriser la recherche par correspondance', ['class' => 'form-check-label fw-bold text-bleu-fonce']) ?>
    </div>
</div>
<?php ActiveForm::end(); ?>

<div id="zone-result">
    <?= $this->render('result', [
        'recherche' => $recherche,
        'voyagesLibre' => $voyagesLibre ?? [],
        'vogaesTropPassager' => $vogaesTropPassager ?? [],
        'voyagesComplet' => $voyagesComplet ?? [],
        'correspondances' => $correspondances ?? [],
    ]) ?>
</div>
