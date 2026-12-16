<?php

declare(strict_types=1);

use yii\helpers\Html;

$correspondances = $correspondances ?? [];
$nbPlacesDemantees = (int) ($recherche->nbPlace ?? 1);
?>

<?php if (!empty($voyagesLibre) || !empty($vogaesTropPassager) || !empty($voyagesComplet)): ?>
    <hr>
    <div class="table-responsive shadow-sm rounded-3 mb-5">
        <table class="table table-hover align-middle mb-0">
            <thead class="bg-bleu-fonce text-white">
            <tr>
                <th class="py-3 ps-3 bg-bleu-fonce text-white">Trajet</th>
                <th class="py-3 bg-bleu-fonce text-white">Départ</th>
                <th class="py-3 bg-bleu-fonce text-white">Conducteur</th>
                <th class="py-3 bg-bleu-fonce text-white">Statut</th>
                <th class="py-3 bg-bleu-fonce text-white">Tarif</th>
                <th class="py-3 text-end pe-3 bg-bleu-fonce text-white"></th>
            </tr>
            </thead>
            <tbody>
            <?php if (!empty($voyagesLibre)): ?>
                <?php foreach ($voyagesLibre as $voyage): ?>
                    <tr>
                        <td class="ps-3 fw-bold text-bleu-fonce"><?= Html::encode($voyage->trajetObj->depart) ?> → <?= Html::encode($voyage->trajetObj->arrivee) ?></td>
                        <td><?= Html::encode( $voyage->heuredepart) ?>H</td>
                        <td><?= Html::encode($voyage->getPseudoConducteur()) ?></td>
                        <td><span class="badge bg-bleu-clair text-bleu-fonce"><?= Html::encode( $voyage->getNbPlacesRestantes()) ?> places libres</span></td>
                        <td><?= Html::encode( $voyage->getCoutTotal($nbPlacesDemantees)) ?> €</td>
                        <td class="text-end pe-3"><?= Html::a('Voir', ['site/voyage', 'id' => $voyage->id], ['class' => 'btn btn-sm btn-primary w-100']) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>

            <?php if (!empty($vogaesTropPassager)): ?>
                <?php foreach ($vogaesTropPassager as $voyage): ?>
                    <tr>
                        <td class="ps-3 fw-bold text-bleu-fonce"><?= Html::encode($voyage->trajetObj->depart) ?> → <?= Html::encode($voyage->trajetObj->arrivee) ?></td>
                        <td><?= Html::encode( $voyage->heuredepart) ?>H</td>
                        <td><?= Html::encode($voyage->getPseudoConducteur()) ?></td>
                        <td><span class="badge bg-bleu-moyen text-white">seulement <?= Html::encode( $voyage->getNbPlacesRestantes()) ?> places libres</span></td>
                        <td><?= Html::encode( $voyage->getCoutTotal($nbPlacesDemantees)) ?> €</td>
                        <td class="text-end pe-3"><?= Html::a('Voir', ['site/voyage', 'id' => $voyage->id], ['class' => 'btn btn-sm btn-primary w-100']) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>

            <?php if (!empty($voyagesComplet)): ?>
                <?php foreach ($voyagesComplet as $voyage): ?>
                    <tr>
                        <td class="ps-3 fw-bold text-bleu-fonce"><?= Html::encode($voyage->trajetObj->depart) ?> → <?= Html::encode($voyage->trajetObj->arrivee) ?></td>
                        <td><?= Html::encode( $voyage->heuredepart) ?>H</td>
                        <td><?= Html::encode($voyage->getPseudoConducteur()) ?></td>
                        <td><span class="badge bg-bleu-fonce text-white">Complet</span></td>
                        <td>/ €</td>
                        <td class="text-end pe-3"><button class="btn btn-sm btn-secondary w-100" disabled>Fermé</button></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php if (!empty($correspondances)): ?>
    <hr>
    <h2 class="h5 text-bleu-fonce fw-bold mb-3">Correspondances trouvées</h2>
    <?php foreach ($correspondances as $index => $etapes): ?>
        <?php $coutTotalChemin = 0; ?>
        <?php foreach ($etapes as $etapeVoyage): ?>
            <?php $coutTotalChemin += (float) $etapeVoyage->getCoutTotal($nbPlacesDemantees); ?>
        <?php endforeach; ?>

        <div class="p-3 mb-3 rounded-3 border border-2 border-bleu-clair bg-bleu-tres-clair text-bleu-fonce">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <span class="fw-bold">Itinéraire <?= Html::encode( ($index + 1)) ?> | <?= Html::encode( count($etapes)) ?> étape</span>
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <span class="badge bg-bleu-clair text-bleu-fonce">Total estimé : <?= Html::encode( $coutTotalChemin) ?> €</span>
                    <?php if (!Yii::$app->user->isGuest): ?>
                        <?= Html::beginForm(['site/reserver-itineraire'], 'post', ['class' => 'd-inline']) ?>
                        <?php foreach ($etapes as $etapeVoyage): ?>
                            <?= Html::hiddenInput('ids[]',  $etapeVoyage->id) ?>
                        <?php endforeach; ?>
                        <?= Html::hiddenInput('nbPlace',  $nbPlacesDemantees) ?>
                        <?= Html::submitButton('Tout réserver', ['class' => 'btn btn-sm login-btn text-white fw-bold']) ?>
                        <?= Html::endForm() ?>
                    <?php endif; ?>
                </div>
            </div>

            <div class="row g-2">
                <?php foreach ($etapes as $etapeVoyage): ?>
                    <div class="col-md-6">
                        <div class="p-2 rounded-2 bg-white border border-bleu-moyen d-flex justify-content-between align-items-center">
                            <div>
                                <div class="fw-bold">
                                    <?= Html::encode($etapeVoyage->trajetObj->depart) ?> → <?= Html::encode($etapeVoyage->trajetObj->arrivee) ?>
                                </div>
                                <div class="text-muted small">
                                    Départ <?= Html::encode( $etapeVoyage->heuredepart) ?>H | <?= Html::encode($etapeVoyage->getPseudoConducteur()) ?> | <?= Html::encode( $etapeVoyage->getNbPlacesRestantes()) ?> plaec libre
                                </div>
                            </div>
                            <div class="ms-2">
                                <?= Html::a('Voir', ['site/voyage', 'id' => $etapeVoyage->id], ['class' => 'btn btn-sm btn-primary']) ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>
