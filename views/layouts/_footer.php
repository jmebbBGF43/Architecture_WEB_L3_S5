<?php

declare(strict_types=1);

/** @var yii\web\View $this */

use yii\helpers\Html;

?>
<footer id="footer" class="mt-auto py-3 bg-bleu-tres-clair">
    <div class="container">
        <div class="row text-body-secondary">
            <div class="col-md-6 text-center text-md-start">© <?= Html::encode(Yii::$app->name) ?> <?= date('Y') ?></div>
            <div class="col-md-6 text-center text-md-end">
                <a href="https://www.youtube.com/watch?v=oHg5SJYRHA0" rel="external" class="text-body-secondary text-decoration-none">
                    <?= Html::img(
                        '@web/images/CeriCarLogo.svg',
                        [
                            'alt' => 'Yii Framework',
                            'class' => 'align-text-bottom footer-logo-light',
                            'height' => '28',
                        ],
                    ) ?>
                </a>
            </div>
        </div>
    </div>
</footer>
