<?php
use yii\bootstrap5\ActiveForm;
use yii\helpers\Html;

$this->title = 'Proposer un voyage';
$this->params['breadcrumbs'][] = ['label' => 'Mon profil', 'url' => ['site/profile']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="site-proposer-voyage py-3">
    <h1 class="text-bleu-fonce fw-bold mb-4"><?= Html::encode($this->title) ?></h1>

    <div class="p-4 rounded-3 border border-2 border-bleu-clair bg-bleu-tres-clair text-bleu-fonce">
        <?php $form = ActiveForm::begin([
            'id' => 'proposer-voyage-form',
            'method' => 'post',
            'enableClientScript' => true,
        ]); ?>

        <div class="row g-3">
            <div class="col-md-6">
                <?= $form->field($model, 'depart', ['enableError' => false])->textInput([
                    'placeholder' => 'Ville de départ',
                    'class' => 'form-control',
                    'autofocus' => true,
                ])->label('Départ', ['class' => 'form-label fw-bold text-bleu-fonce']) ?>
            </div>

            <div class="col-md-6">
                <?= $form->field($model, 'arrivee', ['enableError' => false])->textInput([
                    'placeholder' => "Ville d'arrivée",
                    'class' => 'form-control',
                ])->label('Arrivée', ['class' => 'form-label fw-bold text-bleu-fonce']) ?>
            </div>

            <div class="col-md-4">
                <?= $form->field($model, 'heuredepart', ['enableError' => false])->input('number', [
                    'min' => 0,
                    'max' => 23,
                    'step' => 1,
                    'class' => 'form-control',
                ])->label('Heure de départ (0-23)', ['class' => 'form-label fw-bold text-bleu-fonce']) ?>
            </div>

            <div class="col-md-4">
                <?= $form->field($model, 'nbplacedispo', ['enableError' => false])->input('number', [
                    'min' => 1,
                    'max' => 10,
                    'step' => 1,
                    'class' => 'form-control',
                ])->label('Places disponibles', ['class' => 'form-label fw-bold text-bleu-fonce']) ?>
            </div>

            <div class="col-md-4">
                <?= $form->field($model, 'tarif', ['enableError' => false])->input('number', [
                    'min' => 0.01,
                    'step' => '0.01',
                    'class' => 'form-control',
                ])->label('Tarif (€ / km)', ['class' => 'form-label fw-bold text-bleu-fonce']) ?>
            </div>

            <div class="col-md-4">
                <?= $form->field($model, 'marquevehicule', ['enableError' => false])->dropDownList($marques, [
                    'prompt' => 'Choisir une marque',
                    'class' => 'form-select',
                ])->label('Marque du véhicule', ['class' => 'form-label fw-bold text-bleu-fonce']) ?>
            </div>

            <div class="col-md-4">
                <?= $form->field($model, 'typevehicule', ['enableError' => false])->dropDownList($types, [
                    'prompt' => 'Choisir un type',
                    'class' => 'form-select',
                ])->label('Type de véhicule', ['class' => 'form-label fw-bold text-bleu-fonce']) ?>
            </div>
        </div>
        <div class="col">
            <?= $form->field($model, 'contraintes', ['enableError' => false])->textInput([
                'placeholder' => "Indiquer contraintes",
                'class' => 'form-control',
            ])->label('Contraintes', ['class' => 'form-label fw-bold text-bleu-fonce']) ?>
        </div>

        <div class="mt-4 d-flex flex-wrap gap-2">
            <?= Html::submitButton('Publier le voyage', [
                'class' => 'btn login-btn text-white fw-bold px-4',
                'name' => 'proposer-voyage-button',
            ]) ?>
            <?= Html::a('Annuler', ['site/profile'], [
                'class' => 'btn btn-secondary px-4',
            ]) ?>
        </div>

        <?php ActiveForm::end(); ?>
    </div>
</div>
