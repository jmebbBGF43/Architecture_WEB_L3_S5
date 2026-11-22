<?php
use yii\helpers\Html;
?>

    <h1>Informations de l'internaute</h1>
    <ul>
        <li>Pseudo : <?= Html::encode($internaute->pseudo) ?></li>
        <li>Nom : <?= Html::encode($internaute->nom) ?></li>
        <li>Prénom : <?= Html::encode($internaute->prenom) ?></li>
        <li>Email : <?= Html::encode($internaute->mail) ?></li>
    </ul>

    <hr>

<?php
if (!empty($internaute->permis)) {
    echo "<h3>Voyage proposé par ce conducteur :</h3>";
    $voyages = $internaute->voyagesObj;

    if (empty($voyages)) {
        echo "<p>Ce conducteur n'a proposé aucun voyage pour le moment</p>";
    } else {
        echo "<ul>";
        foreach ($voyages as $voyage) {
            $villeDepart = $voyage->trajetObj->depart;
            $villeArrivee = $voyage->trajetObj->arrivee;
            $marque = $voyage->marqueVehiculeObj->marquev;

            echo "<li>";
            echo "Départ : " . Html::encode($villeDepart) . " | ";
            echo "Arrivée : " . Html::encode($villeArrivee) . " | ";
            echo "Véhicule : " . Html::encode($marque) . " | ";
            echo "Tarif : " . Html::encode($voyage->tarif) . " €";
            echo "</li>";

        }
        echo "</ul>";
    }
}
?>

    <hr>

<?php
echo "<h3>Réservations effectués :</h3>";

$reservations = $internaute->reservationsObj;

if (empty($reservations)) {
    echo "<p>Cet internaute n'a aucune réservation</p>";
} else {
    echo "<ul>";
    foreach ($reservations as $reservation) {

        $leVoyage = $reservation->voyageObj;
        $leTrajet = $leVoyage->trajetObj;
        $leConducteur = $leVoyage->internauteObj;

        echo "<li>";
        echo "Trajet : de " . Html::encode($leTrajet->depart) . " vers " . Html::encode($leTrajet->arrivee) . " | ";
        echo "Place réservée : " . Html::encode($reservation->nbplaceresa) . " | ";
        echo "Conducteur : " . Html::encode($leConducteur->pseudo);
        echo "</li>";
    }
    echo "</ul>";
}
?>

<br><br>

<h1>Informations de voyage</h1>
<?php
if (empty($voyagelist)) {
echo "<p>Aucun voyage associer pour le moment</p>";
} else {
echo "<ul>";
    foreach ($voyagelist as $voyage) {
    $villeDepart = $voyage->trajetObj->depart;
    $villeArrivee = $voyage->trajetObj->arrivee;
    $marque = $voyage->marqueVehiculeObj->marquev;
    $internaute = $voyage->internauteObj;
    echo "<li>";
        echo "Départ : " . Html::encode($villeDepart) . " | ";
        echo "Arrivée : " . Html::encode($villeArrivee) . " | ";
        echo "Véhicule : " . Html::encode($marque) . " | ";
        echo "Tarif : " . Html::encode($voyage->tarif) . " €";
        echo "</li>";
        echo "</ul>";
        echo "<b> Voyage proposé par ce conducteur :</b>";
        echo "<ul>";
        echo "<li>Pseudo : " . Html::encode($internaute->pseudo) . "</li>";
        echo " <li>Nom : " . Html::encode($internaute->nom) ."</li>";
        echo "<li>Prénom : ". Html::encode($internaute->prenom) . "</li>";
        echo "<li>Email : " . Html::encode($internaute->mail) . "</li>";
    }
    echo "</ul>";
}
?>

    <br><br>

    <h1>Informations de Reservation</h1>
<?php
if (empty($reservationlist)) {
    echo "<p>Aucune réservation associer pour le moment</p>";
} else {
    echo "<ul>";
    foreach ($reservationlist as $reservation) {

        $leVoyage = $reservation->voyageObj;
        $leTrajet = $leVoyage->trajetObj;
        $leConducteur = $leVoyage->internauteObj;

        echo "<li>";
        echo "Trajet : de " . Html::encode($leTrajet->depart) . " vers " . Html::encode($leTrajet->arrivee) . " | ";
        echo "Place réservée : " . Html::encode($reservation->nbplaceresa) . " | ";
        echo "Conducteur : " . Html::encode($leConducteur->pseudo);
        echo "</li>";
    }
    echo "</ul>";
}
?>

    <br><br>

    <h1>Informations de Trajet</h1>
<?php
//if (empty($trajet)) {
//    echo "<p>Auncun trajet je correspond à départ = ". $trajet->depart . ", arrivee = ". $trajet->arrivee . "</p>";
//} else {
    echo "Trajet " . $trajet->id ." : de " . Html::encode($trajet->depart) . " vers " . Html::encode($trajet->arrivee) . " distance " . $trajet->distance;
//}
