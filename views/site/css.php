<?php
use yii\helpers\Html;
use yii\bootstrap5\ActiveForm;
?>

<h1>Palette</h1>
<br>
<div class="row">
    <div class="col-2 bg-bleu-tres-clair">
        bg-bleu-tres-clair
    </div>
    <div class="col-2 bg-bleu-clair">
        bg-bleu-clair
    </div>
    <div class="col-2 bg-bleu-moyen">
        bg-bleu-moyen
    </div>
    <div class="col-2 bg-bleu-principal">
        bg-bleu-principal
    </div>
    <div class="col-2 bg-bleu-fonce text-bleu-tres-clair">
        bg-bleu-fonce
    </div>
</div>
<!--
Un conteneur avec un fond bleu très clair et un texte bleu foncé
    <div class="row align-items-end border border-2 rounded-1 bg-bleu-tres-clair text-bleu-fonce p-3">
    test
</div>
<?php
// Un texte stylisé
echo Html::tag('span', 'Nouveau Voyage', ['class' => 'text-bleu-principal fw-bold']);

// Un bouton personnalisé sans passer par btn-primary
echo Html::a('Retour', ['index'], ['class' => 'btn bg-bleu-fonce text-white']);
?>
<d!-- Exemple pour colorer une ligne de table manuellement --d>
<tr class="bg-bleu-clair border-bleu-fonce">
    <td>Voyage n° 13 </td>
</tr>

-->

<div class="container py-4">

    <!-- =========================================================
         1. RAPPEL DE LA PALETTE (Nuancier)
    ========================================================= -->
    <h2 class="text-bleu-fonce fw-bold mb-3">1. Ma Palette</h2>
    <div class="row g-2 mb-5 text-center fw-bold">
        <div class="col"><div class="p-3 rounded bg-bleu-tres-clair text-bleu-fonce border">Très Clair<br>#E9F6FA</div></div>
        <div class="col"><div class="p-3 rounded bg-bleu-clair text-bleu-fonce">Clair<br>#BFDDE7</div></div>
        <div class="col"><div class="p-3 rounded bg-bleu-moyen text-white">Moyen<br>#7FB8C9</div></div>
        <div class="col"><div class="p-3 rounded bg-bleu-principal text-white">Principal<br>#3D8FA3</div></div>
        <div class="col"><div class="p-3 rounded bg-bleu-fonce text-white">Foncé<br>#22313F</div></div>
    </div>

    <!-- =========================================================
         2. BANNIÈRE HERO (Type Landing Page / Vitrine)
    ========================================================= -->
    <h2 class="text-bleu-fonce fw-bold mb-3">2. Bannière Hero (Accueil)</h2>
    <div class="p-5 mb-5 rounded-4 bg-bleu-fonce text-white shadow">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <span class="badge bg-bleu-principal text-white mb-2 px-3 py-2 rounded-pill">Nouveau projet 2026</span>
                <h1 class="display-5 fw-bold">Voyagez simplement, partout en France.</h1>
                <p class="lead text-bleu-clair mt-3">
                    Un exemple d'en-tête contrasté : fond bleu foncé, titre blanc pur, sous-titre en bleu clair et boutons qui ressortent immédiatement.
                </p>
                <div class="mt-4 d-flex gap-2 flex-wrap">
                    <a href="#" class="btn btn-primary btn-lg px-4">Trouver un trajet</a>
                    <a href="#" class="btn btn-outline-light btn-lg px-4">En savoir plus</a>
                </div>
            </div>
            <div class="col-lg-4 d-none d-lg-block text-center">
                <!-- Bloc décoratif -->
                <div class="p-4 rounded-4 bg-bleu-principal bg-opacity-25 border border-info">
                    <div class="display-4 fw-bold text-bleu-tres-clair">100%</div>
                    <div class="text-bleu-clair">Trajets vérifiés</div>
                </div>
            </div>
        </div>
    </div>

    <!-- =========================================================
         3. CARTES D'ANNONCES (Type Covoiturage / E-commerce)
    ========================================================= -->
    <h2 class="text-bleu-fonce fw-bold mb-3">3. Styles de Cartes (Annonces / Produits)</h2>
    <div class="row g-4 mb-5">

        <!-- Carte Style 1 : Sobre & Épurée -->
        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm rounded-3 overflow-hidden">
                <div class="card-header bg-bleu-clair text-bleu-fonce fw-bold py-3 border-0">
                    Avignon &rarr; Marseille
                </div>
                <div class="card-body">
                    <h5 class="card-title text-bleu-fonce fw-bold">12 € <small class="text-muted fw-normal fs-6">/ place</small></h5>
                    <p class="card-text text-muted">Départ à 08h30 devant la gare TGV. 3 places restantes dans une citadine climatisée.</p>
                </div>
                <div class="card-footer bg-white border-0 pb-3">
                    <a href="#" class="btn btn-primary w-100">Réserver</a>
                </div>
            </div>
        </div>

        <!-- Carte Style 2 : Mise en avant (Bleu très clair) -->
        <div class="col-md-4">
            <div class="card h-100 bg-bleu-tres-clair border-2 shadow-sm rounded-3" style="border-color: var(--bleu-principal);">
                <div class="card-body d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="badge bg-bleu-principal">Recommandé</span>
                        <span class="text-bleu-principal fw-bold">14h00</span>
                    </div>
                    <h5 class="card-title text-bleu-fonce fw-bold">Lyon &rarr; Nice</h5>
                    <p class="card-text text-bleu-fonce flex-grow-1">Carte teintée idéale pour mettre un élément en avant (offre spéciale, trajet direct).</p>
                    <a href="#" class="btn bg-bleu-fonce text-white w-100 mt-3">Voir les détails</a>
                </div>
            </div>
        </div>

        <!-- Carte Style 3 : Sombre / Premium -->
        <div class="col-md-4">
            <div class="card h-100 bg-bleu-fonce text-white border-0 shadow rounded-3">
                <div class="card-body d-flex flex-column">
                    <span class="badge bg-bleu-moyen text-bleu-fonce align-self-start mb-2">Premium</span>
                    <h5 class="card-title fw-bold">Abonnement Mensuel</h5>
                    <p class="card-text text-bleu-clair flex-grow-1">Idéal pour une grille tarifaire ou un bloc d'appel à l'action qui tranche avec le reste de la page.</p>
                    <a href="#" class="btn bg-bleu-clair text-bleu-fonce fw-bold w-100 mt-3">Choisir cette offre</a>
                </div>
            </div>
        </div>

    </div>

    <!-- =========================================================
         4. STATISTIQUES / KPI (Type Dashboard / Admin)
    ========================================================= -->
    <h2 class="text-bleu-fonce fw-bold mb-3">4. Blocs Statistiques (Dashboard)</h2>
    <div class="row g-3 mb-5">
        <div class="col-6 col-md-3">
            <div class="p-3 rounded-3 bg-bleu-tres-clair border-start border-4" style="border-color: var(--bleu-principal) !important;">
                <div class="text-muted small text-uppercase fw-bold">Voyages actifs</div>
                <div class="fs-2 fw-bold text-bleu-fonce">42</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="p-3 rounded-3 bg-bleu-tres-clair border-start border-4" style="border-color: var(--bleu-fonce) !important;">
                <div class="text-muted small text-uppercase fw-bold">Passagers</div>
                <div class="fs-2 fw-bold text-bleu-principal">128</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="p-3 rounded-3 bg-bleu-principal text-white shadow-sm">
                <div class="small text-uppercase text-bleu-tres-clair">Taux de remplissage</div>
                <div class="fs-2 fw-bold">87%</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="p-3 rounded-3 bg-bleu-fonce text-white shadow-sm">
                <div class="small text-uppercase text-bleu-clair">Note moyenne</div>
                <div class="fs-2 fw-bold">4.9 / 5</div>
            </div>
        </div>
    </div>

    <!-- =========================================================
         5. TABLEAU DE DONNÉES (Type Liste de réservations)
    ========================================================= -->
    <h2 class="text-bleu-fonce fw-bold mb-3">5. Tableau stylisé</h2>
    <div class="table-responsive shadow-sm rounded-3 mb-5">
        <table class="table table-hover align-middle mb-0">
            <thead class="bg-bleu-fonce text-white">
            <tr>
                <th class="py-3 ps-3 bg-bleu-fonce text-white">Trajet</th>
                <th class="py-3 bg-bleu-fonce text-white">Conducteur</th>
                <th class="py-3 bg-bleu-fonce text-white">Statut</th>
                <th class="py-3 text-end pe-3 bg-bleu-fonce text-white">Action</th>
            </tr>
            </thead>
            <tbody>
            <tr>
                <td class="ps-3 fw-bold text-bleu-fonce">Avignon &rarr; Montpellier</td>
                <td>Thomas S.</td>
                <td><span class="badge bg-bleu-clair text-bleu-fonce">3 places libres</span></td>
                <td class="text-end pe-3"><a href="#" class="btn btn-sm btn-primary">Voir</a></td>
            </tr>
            <tr class="bg-bleu-tres-clair">
                <td class="ps-3 fw-bold text-bleu-fonce">Marseille &rarr; Aix</td>
                <td>Samy K.</td>
                <td><span class="badge bg-bleu-moyen text-white">Presque complet</span></td>
                <td class="text-end pe-3"><a href="#" class="btn btn-sm btn-primary">Voir</a></td>
            </tr>
            <tr>
                <td class="ps-3 fw-bold text-bleu-fonce">Nîmes &rarr; Lyon</td>
                <td>Logan M.</td>
                <td><span class="badge bg-bleu-fonce text-white">Complet</span></td>
                <td class="text-end pe-3"><button class="btn btn-sm btn-secondary" disabled>Fermé</button></td>
            </tr>
            </tbody>
        </table>
    </div>

    <!-- =========================================================
         6. ALERTES & BOUTONS (Boîte à outils)
    ========================================================= -->
    <h2 class="text-bleu-fonce fw-bold mb-3">6. Alertes et Boutons</h2>
    <div class="row g-4 mb-4">
        <div class="col-md-6">
            <div class="p-3 rounded-3 bg-bleu-tres-clair text-bleu-fonce border mb-3" style="border-color: var(--bleu-moyen) !important;">
                <strong>Information :</strong> Votre recherche a retourné 5 voyages disponibles.
            </div>
            <div class="p-3 rounded-3 bg-bleu-clair text-bleu-fonce">
                <strong>Astuce :</strong> Réservez 24h à l'avance pour garantir votre place.
            </div>
        </div>
        <div class="col-md-6 d-flex flex-wrap gap-2 align-items-start">
            <button class="btn btn-primary">Bouton Principal</button>
            <button class="btn bg-bleu-fonce text-white">Bouton Foncé</button>
            <button class="btn bg-bleu-moyen text-white">Bouton Moyen</button>
            <button class="btn bg-bleu-clair text-bleu-fonce fw-semibold">Bouton Clair</button>
            <button class="btn bg-bleu-tres-clair text-bleu-fonce border">Bouton Subtil</button>
        </div>
    </div>

</div>
