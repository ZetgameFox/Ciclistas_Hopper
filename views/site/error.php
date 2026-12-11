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
<div class="pagina-error">
    <div class="codigo"><?= $codigo ?></div>
    <h1 class="mt-4"><?= Html::encode($this->title) ?></h1>
    <?php if ($codigo !== 500 && $message !== ''): ?>
        <p class="text-secondary fs-5"><?= nl2br(Html::encode($message)) ?></p>
    <?php else: ?>
        <p class="text-secondary fs-5">Puede que el enlace esté mal o que la página se haya movido.</p>
    <?php endif ?>
    <div class="d-flex flex-wrap gap-2 mt-4">
        <?= Html::a('Ir al inicio', ['/site/index'], ['class' => 'btn btn-dark']) ?>
        <?= Html::a('Volver atrás', 'javascript:history.back()', ['class' => 'btn btn-outline-secondary']) ?>
    </div>
</div>
