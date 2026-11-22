<?php

/** @var yii\web\View $this */
/** @var string $message */
/** @var array $produits */

use yii\helpers\Html;
use yii\helpers\ArrayHelper;

$this->title = 'MaPage';
$this->params['breadcrumbs'][] = $this->title;
?>

<?= $message ?>
<!-- https://pedago.univ-avignon.fr/~uapv2500969/Architecture_WEB_L3_S5/web/index.php?r=site%2Fmapage&message=Salut -->


<?php
$liste = ArrayHelper::map($produits, 'id', 'produit');
echo Html::dropDownList('menu', null, $liste);
?>
