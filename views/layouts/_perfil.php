<?php

/**
 * Perfil de la vuelta: línea de montaña con los km de cada etapa.
 * Se usa en la portada y en Etapas. Los datos llegan del controlador;
 * aquí solo se calculan las coordenadas del dibujo.
 *
 * @var array $perfil   [['numetapa', 'kms', 'salida', 'llegada'], ...]
 * @var bool  $enlaces  si cada punto lleva a la ficha de su etapa
 */

use yii\helpers\Html;
use yii\helpers\Url;

$enlaces = $enlaces ?? false;
$ancho = 1000; $alto = 190; $arriba = 34; $abajo = 150; $margen = 14;
$maxKm = $perfil ? (max(array_column($perfil, 'kms')) ?: 1) : 1;
$paso = count($perfil) > 1 ? ($ancho - 2 * $margen) / (count($perfil) - 1) : 0;
$puntos = [];
foreach ($perfil as $i => $e) {
    $puntos[] = [
        'x' => round($margen + $i * $paso, 1),
        'y' => round($abajo - ($e['kms'] / $maxKm) * ($abajo - $arriba), 1),
        'etapa' => $e,
    ];
}
$linea = implode(' ', array_map(fn($p) => $p['x'] . ',' . $p['y'], $puntos));
$area = $margen . ',' . $abajo . ' ' . $linea . ' ' . ($ancho - $margen) . ',' . $abajo;
?>
<figure class="perfil" data-aparece aria-labelledby="titulo-perfil">
    <figcaption class="d-flex justify-content-between align-items-baseline flex-wrap gap-2">
        <span id="titulo-perfil" class="etiqueta">Perfil de la vuelta · km por etapa</span>
        <span class="text-secondary small"><?= $enlaces ? 'Pulsa un punto para abrir la etapa' : 'Pasa el ratón por un punto para ver la etapa' ?></span>
    </figcaption>
    <svg viewBox="0 0 <?= $ancho ?> <?= $alto ?>" role="img" aria-label="Kilómetros de las <?= count($perfil) ?> etapas, de <?= $perfil ? min(array_column($perfil, 'kms')) : 0 ?> a <?= $maxKm ?> km">
        <polygon class="perfil-area" points="<?= $area ?>"/>
        <polyline class="perfil-linea" points="<?= $linea ?>" pathLength="1"/>
        <?php foreach ($puntos as $i => $p): ?>
            <?php $e = $p['etapa']; ?>
            <?php if ($enlaces): ?><a href="<?= Url::to(['/etapa/view', 'id' => $e['numetapa']]) ?>"><?php endif ?>
            <g class="perfil-punto<?= $e['kms'] == $maxKm ? ' max' : '' ?>" style="--i: <?= $i ?>"<?= $enlaces ? '' : ' tabindex="0"' ?>>
                <title>Etapa <?= $e['numetapa'] ?>: <?= Html::encode($e['salida']) ?> → <?= Html::encode($e['llegada']) ?> · <?= $e['kms'] ?> km</title>
                <circle cx="<?= $p['x'] ?>" cy="<?= $p['y'] ?>" r="5"/>
                <text x="<?= $p['x'] ?>" y="<?= $p['y'] - 14 ?>" class="perfil-km"><?= $e['kms'] ?></text>
                <text x="<?= $p['x'] ?>" y="<?= $alto - 8 ?>" class="perfil-num"><?= $e['numetapa'] ?></text>
            </g>
            <?php if ($enlaces): ?></a><?php endif ?>
        <?php endforeach ?>
    </svg>
</figure>
