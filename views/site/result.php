<?php
use yii\helpers\Html;
use yii\bootstrap5\ActiveForm;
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
                        <td class="ps-3 fw-bold text-bleu-fonce"><?= Html::encode($voyage->trajetObj->depart) ?> &rarr; <?= Html::encode($voyage->trajetObj->arrivee) ?></td>
                        <td><?= Html::encode($voyage->heuredepart) ?>H</td>
                        <td><?= Html::encode($voyage->getPseudoConducteur()) ?></td>
                        <td><span class="badge bg-bleu-clair text-bleu-fonce"><?= Html::encode($voyage->getNbPlacesRestantes()) ?>  places libres</span></td>
                        <td><?= Html::encode($voyage->getCoutTotal($recherche->nbPlace)) ?>€</td>
                        <td class="text-end pe-3"><?= Html::a('Voir', ['site/voyage', 'id' => $voyage->id], ['class' => 'btn btn-sm btn-primary w-100']) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>

            <?php if (!empty($vogaesTropPassager)): ?>
                <?php foreach ($vogaesTropPassager as $voyage): ?>
                    <tr>
                        <td class="ps-3 fw-bold text-bleu-fonce"><?= Html::encode($voyage->trajetObj->depart) ?> &rarr; <?= Html::encode($voyage->trajetObj->arrivee) ?></td>
                        <td><?= Html::encode($voyage->heuredepart) ?>H</td>
                        <td><?= Html::encode($voyage->getPseudoConducteur()) ?></td>
                        <td><span class="badge bg-bleu-moyen text-white">seulement <?= Html::encode($voyage->getNbPlacesRestantes()) ?>  places libres</span></td>
                        <td><?= Html::encode($voyage->getCoutTotal($recherche->nbPlace)) ?>€</td>
                        <td class="text-end pe-3"><a href="<?= Html::a('Voir', ['site/voyage', 'id' => $voyage->id], ['class' => 'btn btn-sm btn-primary w-100']) ?>" class="btn btn-sm btn-primary w-100 ">Voir</a></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>


            <?php if (!empty($voyagesComplet)): ?>
                <?php foreach ($voyagesComplet as $voyage): ?>
                    <tr>
                        <td class="ps-3 fw-bold text-bleu-fonce"><?= Html::encode($voyage->trajetObj->depart) ?> &rarr; <?= Html::encode($voyage->trajetObj->arrivee) ?></td>
                        <td><?= Html::encode($voyage->heuredepart) ?>H</td>
                        <td><?= Html::encode($voyage->getPseudoConducteur()) ?></td>
                        <td><span class="badge bg-bleu-fonce text-white">Complet</span></td>
                        <td> /€</td>
                        <td class="text-end pe-3"><button class="btn btn-sm btn-secondary w-100 " disabled>Fermé</button></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
