<?php

declare(strict_types=1);

/** @var yii\web\View $this */

use yii\bootstrap5\Nav;
use yii\bootstrap5\NavBar;
use yii\helpers\Html;

$items = [
    [
        'label' => 'Home',
        'url' => ['/site/index'],
    ],
//    [
//        'label' => 'About',
//        'url' => ['/site/about'],
//    ],
//    [
//        'label' => 'Contact',
//        'url' => ['/site/contact'],
//    ],
//    [
//        'label' => 'MaPage',
//        'url' => ['/site/mapage'],
//    ],
//    [
//        'label' => 'css',
//        'url' => ['/site/css'],
//    ],
    [
        'label' => 'recherche',
        'url' => ['/site/research'],
    ],
    [
        'label' => 'Proposer voyage',
        'url' => ['/site/proposer-voyage'],
        'visible' => !Yii::$app->user->isGuest && Yii::$app->user->identity?->permis,
    ],
    [
        'label' => 'Login',
        'url' => ['/site/login'],
        'visible' => Yii::$app->user->isGuest,
    ],
    [
        'label' => 'Signin',
        'url' => ['/site/signin'],
        'visible' => Yii::$app->user->isGuest,
    ],
    [
        'label' => 'Profile',
        'url' => ['/site/profile'],
        'visible' => !Yii::$app->user->isGuest,
    ],
    [
        'label' => 'Logout (' . Html::encode(Yii::$app->user->identity?->pseudo ?? '') . ')',
        'url' => ['/site/logout'],
        'linkOptions' => [
            'data-method' => 'post',
            'class' => 'nav-link logout',
        ],
        'visible' => !Yii::$app->user->isGuest,
    ],
];

?>
<header id="header">
    <?php NavBar::begin(
        [
            //'brandLabel' => Yii::$app->name,
            'brandLabel' => Html::img('@web/images/CeriCarLogoWhite.svg', ['alt' => 'CeriCar', 'class' => 'align-text-bottom header-logo-light', 'height' => '28',],),
            'brandUrl' => Yii::$app->homeUrl,
            'options' => ['class' => 'navbar-expand-md navbar-dark bg-bleu-fonce fixed-top']
        ],
    ) ?>
    <?= Nav::widget(
        [
            'options' => ['class' => 'navbar-nav me-auto'],
            'encodeLabels' => false,
            'items' => $items,
        ],
    ) ?>
    <?php NavBar::end() ?>
</header>
