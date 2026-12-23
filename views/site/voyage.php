<?php

//declare(strict_types=1);

use yii\bootstrap5\ActiveForm;
use yii\helpers\Html;

$depart = $trajet->depart ?? 'Départ inconnu';
$arrivee = $trajet->arrivee ?? 'Arrivée inconnue';
$distance = $trajet->distance ?? 0;
$pseudoConducteur = $conducteur->pseudo ?? 'Conducteur';
$nomConducteur = $conducteur->nom ?? '';
$prenomConducteur = $conducteur->prenom ?? '';
$marqueVehicule = $vehicule->marquev ?? ($vehicule->marque ?? 'Véhicule');
$libelleTypeVehicule = $typeVehicule->typev ?? '';
$contraintes = $voyage->contraintes ?? '';

$this->title = 'Voyage ' . Html::encode($depart) . ' -> ' . Html::encode($arrivee);
$this->params['breadcrumbs'][] = ['label' => 'Recherche', 'url' => ['site/research']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="site-voyage py-3">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <h1 class="text-bleu-fonce fw-bold mb-0"><?= Html::encode($depart) ?> → <?= Html::encode($arrivee) ?></h1>
        <?php if ($placesRestantes > 0): ?>
            <span class="badge bg-bleu-clair text-bleu-fonce fs-6 px-3 py-2">
                <?= Html::encode((string) $placesRestantes) ?> place disponible
            </span>
        <?php else: ?>
            <span class="badge bg-bleu-fonce text-white fs-6 px-3 py-2">
                Complet
            </span>
        <?php endif; ?>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-lg-7">
            <div class="p-4 rounded-3 border border-2 border-bleu-clair bg-bleu-tres-clair text-bleu-fonce h-100">
                <h2 class="h5 fw-bold text-bleu-fonce mb-3">Détails du voyage</h2>

                <div class="row g-3">
                    <div class="col-sm-6">
                        <div class="p-3 rounded-2 bg-white border border-bleu-moyen">
                            <span class="d-block small">Heure de départ</span>
                            <span class="fw-bold text-bleu-fonce"><?= Html::encode((string) $voyage->heuredepart) ?>H</span>
                        </div>
                    </div>

                    <div class="col-sm-6">
                        <div class="p-3 rounded-2 bg-white border border-bleu-moyen">
                            <span class="d-block small">Distance</span>
                            <span class="fw-bold text-bleu-fonce"><?= Html::encode((string) $distance) ?> km</span>
                        </div>
                    </div>

                    <div class="col-sm-6">
                        <div class="p-3 rounded-2 bg-white border border-bleu-moyen">
                            <span class="d-block small">Tarif par place</span>
                            <span class="fw-bold text-bleu-fonce"><?= Html::encode($coutUnitaire) ?> €</span>
                            <small class="fw-normal text-muted">(<?= Html::encode($voyage->tarif) ?>€ / Km)</small>

                        </div>
                    </div>

                    <div class="col-sm-6">
                        <div class="p-3 rounded-2 bg-white border border-bleu-moyen">
                            <span class="d-block small">Places restantes</span>
                            <span class="fw-bold text-bleu-fonce"><?= Html::encode((string) $placesRestantes) ?> / <?= Html::encode((string) $voyage->nbplacedispo) ?></span>
                        </div>
                    </div>

                    <div class="col-sm-6">
                        <div class="p-3 rounded-2 bg-white border border-bleu-moyen">
                            <span class="d-block small">Conducteur</span>
                            <span class="fw-bold text-bleu-fonce">
                                <?= Html::encode($pseudoConducteur) ?>
                                <?php if ($prenomConducteur !== '' || $nomConducteur !== ''): ?>
                                    <small class="fw-normal text-muted">(<?= Html::encode(trim($prenomConducteur . ' ' . $nomConducteur)) ?>)</small>
                                <?php endif; ?>
                            </span>
                        </div>
                    </div>

                    <div class="col-sm-6">
                        <div class="p-3 rounded-2 bg-white border border-bleu-moyen">
                            <span class="d-block small">Véhicule</span>
                            <span class="fw-bold text-bleu-fonce">
                                <?= Html::encode($marqueVehicule) ?>
                                <?php if ($libelleTypeVehicule !== ''): ?>
                                    <small class="fw-normal text-muted">(<?= Html::encode($libelleTypeVehicule) ?>)</small>
                                <?php endif; ?>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="col pt-3">
                    <div class="p-3 rounded-2 bg-white border border-bleu-moyen">
                        <span class="d-block small">Contraintes</span>
                        <span class="fw-bold text-bleu-fonce">
                                <?= Html::encode(empty($contraintes) ? "Aucune contraintes" : $contraintes) ?>
                            </span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <?php if ($estConducteur): ?>
                <div class="p-4 rounded-3 border border-2 border-bleu-moyen bg-white text-bleu-fonce h-100 d-flex flex-column">
                    <h2 class="h5 fw-bold text-bleu-fonce mb-3">Gestion de votre voyage proposé</h2>
                    <p class="text-muted mb-3">
                        Vous êtes le conducteur de ce trajet. Voici les réservations associées à ce voyage :
                    </p>

                    <?php if (empty($reservations)): ?>
                        <div class="p-3 rounded-2 bg-bleu-tres-clair text-bleu-fonce">
                            Aucune réservation enregistrée pour le moment.
                        </div>
                    <?php else: ?>
                        <ul class="list-group">
                            <?php foreach ($reservations as $reservation): ?>
                                <?php $voyageur = $reservation->internauteObj ?? null; ?>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <span><?= Html::encode($voyageur->pseudo ?? 'Passager') ?></span>
                                    <span class="badge bg-bleu-clair text-bleu-fonce">
                                        <?= Html::encode((string) $reservation->nbplaceresa) ?> place(s)
                                    </span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                    <div class="mt-auto">
                        <?= Html::button('Supprimer le voyage', [
                            'id' => 'btn-supprimer-action',
                            'class' => 'btn btn-danger w-100 fw-bold',
                            'data-mode' => 'voyage',
                            'data-url' => \yii\helpers\Url::to(['site/supprimer-voyage', 'id' => $voyage->id]),
                        ]) ?>
                        <div id="zone-confirmation-suppression"></div>
                    </div>
                </div>
            <?php elseif (!Yii::$app->user->isGuest): ?>
                <div class="p-4 rounded-3 border border-2 border-bleu-clair bg-bleu-tres-clair text-bleu-fonce h-100 d-flex flex-column">
                    <h2 class="h5 fw-bold text-bleu-fonce mb-3">Réserver ce voyage</h2>

                    <?php if ($placesRestantes <= 0): ?>
                        <div class="p-3 rounded-2 bg-white border border-bleu-moyen text-bleu-fonce">
                            Ce voyage est complet, aucune réservation n'est disponible.
                        </div>
                    <?php else: ?>
                        <?php $form = ActiveForm::begin(['id' => 'reservation-form','method' => 'post',]); ?>
                        <div class="mb-3">
                            <?= $form->field($reservationForm, 'nbPlaces')->input('number', ['min' => 1, 'max' => $placesRestantes, 'step' => 1, 'class' => 'form-control',])->label('Nombre de places à réserver', ['class' => 'form-label fw-bold text-bleu-fonce']) ?>
                        </div>

                        <div class="d-grid">
                            <?= Html::submitButton('Réserver', ['class' => 'btn login-btn btn-lg text-white fw-bold', 'name' => 'reservation-button',]) ?>
                        </div>

                        <?php ActiveForm::end(); ?>
                    <?php endif; ?>
                    <?php if ($reservationUtilisateur !== null): ?>
                        <div class="mt-auto">
                            <div class="fw-bold text-bleu-fonce mb-1">Votre réservation active</div>
                            <div class="small text-muted mb-3">
                                <?= Html::encode($reservationUtilisateur->nbplaceresa) ?> place réservée
                            </div>
                            <?= Html::button('Annuler ma réservation', [
                                'id' => 'btn-supprimer-action',
                                'class' => 'btn btn-danger w-100 fw-bold',
                                'data-mode' => 'reservation',
                                'data-url' => \yii\helpers\Url::to(['site/annuler-reservation', 'id' => $reservationUtilisateur->id]),
                            ]) ?>
                            <div id="zone-confirmation-suppression"></div>
                        </div>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <div class="p-4 rounded-3 border border-2 border-bleu-clair bg-bleu-tres-clair text-bleu-fonce h-100 shadow-sm d-flex flex-column justify-content-between">
                    <div>
                        <h2 class="h5 fw-bold text-bleu-fonce mb-3">Réserver ce voyage</h2>
                        <p class="text-bleu-fonce mb-4">
                            Vous devez être connecté pour réserver des places sur ce voyage.
                        </p>
                    </div>
                    <div class="d-grid">
                        <?= Html::a('Se connecter pour réserver', ['site/login'], ['class' => 'btn login-btn btn-lg text-white fw-bold',]) ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div>
        <?= Html::a('← Retour à la recherche', ['site/research'], ['class' => 'btn bg-bleu-fonce text-white',]) ?>
    </div>
</div>
