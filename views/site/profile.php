<?php

declare(strict_types=1);

/** @var yii\web\View $this */

use yii\helpers\Html;
use yii\helpers\ArrayHelper;

$pseudo = (string) ($internaute->pseudo ?? '');
$nom = (string) ($internaute->nom ?? '');
$prenom = (string) ($internaute->prenom ?? '');
$mail = (string) ($internaute->mail ?? '');
$permis = (string) ($internaute->permis ?? '');
$photo = (string) ($internaute->photo ?? '');
?>

<div class="site-profile py-3">
    <h1 class="text-bleu-fonce fw-bold mb-4"><?= Html::encode('Mon profil') ?></h1>

    <div class="row g-4 align-items-stretch mb-4">
        <div class="col-md">
            <div class="h-100 p-4 rounded-3 border border-2 border-bleu-clair bg-bleu-tres-clair text-bleu-fonce shadow-sm d-flex flex-column">
                <h2 class="h5 fw-bold text-bleu-fonce mb-3">Informations personnelles</h2>

                <div class="row g-3 align-items-center">

                    <div class="col-auto">
                        <?= Html::img($photo, ['alt' => Html::encode($pseudo !== '' ? $pseudo : 'Photo de profil'), 'class' => 'rounded-circle object-fit-cover border border-2 border-bleu-moyen mb-3', 'style' => 'width: 80px; height: 80px;',]) ?>
                    </div>

                    <div class="col pb-4">
                        <div class="p-3 rounded-2 bg-white border border-bleu-moyen">
                            <span class="d-block">Permis</span>
                            <span class="fw-bold text-bleu-fonce"><?= Html::encode($permis) === '' ? "non renseigner" : Html::encode($permis) ?></span>
                        </div>
                    </div>
                </div>
                <div class="row g-3">
                    <div class="col-sm-6">
                        <div class="p-3 rounded-2 bg-white border border-bleu-moyen">
                            <span class="d-block">Pseudo</span>
                            <span class="fw-bold text-bleu-fonce"><?= Html::encode($pseudo) ?></span>
                        </div>
                    </div>

                    <div class="col-sm-6">
                        <div class="p-3 rounded-2 bg-white border border-bleu-moyen">
                            <span class="d-block">Adresse mail</span>
                            <span class="fw-bold text-bleu-fonce"><?= Html::encode($mail) ?></span>
                        </div>
                    </div>

                    <div class="col-sm-6">
                        <div class="p-3 rounded-2 bg-white border border-bleu-moyen">
                            <span class="d-block">Prénom</span>
                            <span class="fw-bold text-bleu-fonce"><?= Html::encode($prenom) ?></span>
                        </div>
                    </div>

                    <div class="col-sm-6">
                        <div class="p-3 rounded-2 bg-white border border-bleu-moyen">
                            <span class="d-block">Nom</span>
                            <span class="fw-bold text-bleu-fonce"><?= Html::encode($nom) ?></span>
                        </div>
                    </div>
                </div>

                <div class="mt-auto pt-4 d-flex flex-wrap gap-2">
                    <?= Html::a('Modifier les informations', ['modifier-profile'], [
                        'class' => 'btn login-btn text-white w-100 px-4',
                    ]) ?>
                </div>
            </div>
        </div>
    </div>
<!-- TODO : refaire cette merde en AJAX-->
    <?php if ($permis !== ''): ?>
        <h2 class="h5 fw-bold text-bleu-fonce mb-3"> Voyage que vous proposez :</h2>

        <?php if (empty($voyagelist)): ?>
            <p>Vous ne proposer pas de voyages pour le moment</p>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($voyagelist as $voyage): ?>
                    <div class="col-md-4 mb-4 border-bleu-moyen border-3 rounded-3">
                        <div class="card h-100 overflow-hidden">
                            <div class="card-header bg-bleu-moyen text-bleu-fonce fw-bold py-3 border-0">
                                <?= Html::encode($voyage->trajetObj->depart) ?> &rarr; <?= Html::encode($voyage->trajetObj->arrivee) ?>
                            </div>
                            <div class="card-body">
                                <h5 class="card-title text-bleu-fonce fw-bold"> <?= Html::encode($voyage->tarif) ?>
                                    <small class="text-muted fw-normal fs-6">€ / km</small></h5>
                                <p class="card-text text-muted">Départ à <?= Html::encode($voyage->heuredepart) ?>H.</p>
                                <p> <?= $voyage->nbplacedispo - $voyage->getNbPlacesRestantes() ?>
                                    places restantes dans une <?= Html::encode($voyage->marqueVehiculeObj->marquev) ?>.</p>
                            </div>
                            <div class="card-footer bg-white border-0 pb-3">
                                <a href="#" class="btn bg-bleu-principal text-white w-100">Voir la course</a>
<!--                            TODO : remplacer pour les liens de pages correspondante-->
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    <?php endif; ?>

    <h2 class="h5 fw-bold text-bleu-fonce mb-3"> Réservation à venir :</h2>
    <?php if (empty($reservationlist)): ?>
        <p>Vous n'avez pas de réservations pour le moment</p>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($reservationlist as $reservation): ?>
                <?php $voyage = $reservation->voyageObj; ?>
                <div class="col-md-4 mb-4 border-bleu-moyen border-3 rounded-3">
                    <div class="card h-100 overflow-hidden">
                        <div class="card-header bg-bleu-clair text-bleu-fonce fw-bold py-3 border-0">
                            <?= Html::encode($voyage->trajetObj->depart) ?> &rarr; <?= Html::encode($voyage->trajetObj->arrivee) ?>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title text-bleu-fonce fw-bold"> <?= Html::encode($voyage->tarif * $voyage->trajetObj->distance) ?> <small
                                    class="text-muted fw-normal fs-6">€</small></h5>
                            <p class="card-text text-muted">Départ à <?= Html::encode($voyage->heuredepart) ?>H.</p>
                            <p> <?= Html::encode($reservation->nbplaceresa) ?>
                                places reserver dans une <?= Html::encode($voyage->marqueVehiculeObj->marquev) ?>.</p>
                        </div>
                        <div class="card-footer bg-white border-0 pb-3">
                            <a href="#" class="btn bg-bleu-principal text-white w-100">Voire ma Réservation</a>
<!--                        TODO : remplacer pour les liens de pages correspondante-->
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
