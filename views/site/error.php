<?php

/** @var yii\web\View $this */
/** @var string $name */
/** @var string $message */
/** @var Exception $exception */

use yii\helpers\Html;

$codigo = $exception instanceof \yii\web\HttpException ? $exception->statusCode : 500;
$titulos = [
    403 => 'No tienes permiso para ver esta página',
    404 => 'Esta página no existe',
    500 => 'Algo ha fallado',
];
$this->title = $titulos[$codigo] ?? 'Algo ha fallado';
?>
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card text-center">
            <div class="card-body py-5">
                <p class="text-uppercase small text-secondary mb-1">Error <?= $codigo ?></p>
                <h1 class="h3"><?= Html::encode($this->title) ?></h1>
                <?php if ($codigo !== 500 && $message !== ''): ?>
                    <p class="text-secondary"><?= nl2br(Html::encode($message)) ?></p>
                <?php else: ?>
                    <p class="text-secondary">Puede que el enlace esté mal o que la página se haya movido.</p>
                <?php endif ?>
                <div class="d-flex justify-content-center gap-2 mt-3">
                    <?= Html::a('Ir al inicio', ['/site/index'], ['class' => 'btn btn-dark']) ?>
                    <?= Html::a('Volver atrás', 'javascript:history.back()', ['class' => 'btn btn-outline-secondary']) ?>
                </div>
            </div>
        </div>
    </div>
</div>
