<?php

use yii\helpers\Html;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var array $equipos */
/** @var string $orden Clave de la columna por la que se ordena */
/** @var string $dir 'asc' o 'desc' */

$this->title = 'Ranking de equipos';

/** Columnas de la tabla: clave de orden => título y alineación. */
$columnas = [
    'equipo' => ['titulo' => 'Equipo', 'clase' => ''],
    'ciclistas' => ['titulo' => 'Ciclistas', 'clase' => 'text-end'],
    'edad_media' => ['titulo' => 'Edad media', 'clase' => 'text-end'],
    'victorias' => ['titulo' => 'Victorias', 'clase' => 'text-end'],
    'puertos' => ['titulo' => 'Puertos', 'clase' => 'text-end'],
    'maillots' => ['titulo' => 'Maillots', 'clase' => 'text-end'],
];

/** URL de la cabecera: si ya se ordena por ella, invierte el sentido. */
$urlOrden = function (string $clave) use ($orden, $dir) {
    if ($clave === $orden) {
        $nuevoDir = $dir === 'asc' ? 'desc' : 'asc';
    } else {
        $nuevoDir = $clave === 'equipo' ? 'asc' : 'desc';
    }
    return Url::to(['equipo/ranking', 'orden' => $clave, 'dir' => $nuevoDir]);
};
?>
<div class="equipo-ranking">

    <h1 class="h2 mb-2"><?= Html::encode($this->title) ?></h1>
    <p class="text-body-secondary mb-4">Pulsa una cabecera para ordenar la tabla. Pulsa un equipo para ver su panel.</p>

    <?php if (empty($equipos)): ?>
        <div class="alert alert-info" role="status">No hay equipos con ciclistas que mostrar.</div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle">
                <caption class="visually-hidden">Ranking de equipos por victorias, puertos, maillots y edad media</caption>
                <thead>
                    <tr>
                        <?php foreach ($columnas as $clave => $columna): ?>
                            <?php
                            $activa = $clave === $orden;
                            $aria = $activa ? ($dir === 'asc' ? 'ascending' : 'descending') : 'none';
                            $flecha = $activa ? ($dir === 'asc' ? ' ▲' : ' ▼') : '';
                            ?>
                            <th scope="col" class="<?= $columna['clase'] ?>" aria-sort="<?= $aria ?>">
                                <?= Html::a(Html::encode($columna['titulo']) . $flecha, $urlOrden($clave), [
                                    'class' => 'link-body-emphasis text-decoration-none',
                                    'title' => 'Ordenar por ' . mb_strtolower($columna['titulo']),
                                ]) ?>
                            </th>
                        <?php endforeach; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($equipos as $fila): ?>
                        <tr>
                            <td><?= Html::a(Html::encode($fila['equipo']), ['equipo/seleccionar', 'nombre' => $fila['equipo']]) ?></td>
                            <td class="text-end"><?= Html::encode($fila['ciclistas']) ?></td>
                            <td class="text-end"><?= Html::encode($fila['edad_media']) ?></td>
                            <td class="text-end"><?= Html::encode($fila['victorias']) ?></td>
                            <td class="text-end"><?= Html::encode($fila['puertos']) ?></td>
                            <td class="text-end"><?= Html::encode($fila['maillots']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>

</div>
