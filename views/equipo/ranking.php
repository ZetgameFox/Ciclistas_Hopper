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

/** Podio: los tres primeros del orden actual, solo si se ordena por una cifra de mayor a menor. */
$podio = ($orden !== 'equipo' && $dir === 'desc') ? array_slice($equipos, 0, 3) : [];
?>
<div class="equipo-ranking">

    <?= $this->render('//layouts/_cabecera', [
        'etiqueta' => 'Rivales',
        'titulo' => $this->title,
        'entradilla' => 'Pulsa una cabecera para ordenar la tabla. Pulsa un equipo para ver su panel.',
    ]) ?>

    <nav class="ordenar-por" aria-label="Ordenar el ranking">
        <span class="etiqueta">Ordenar por</span>
        <?php foreach ($columnas as $clave => $columna): ?>
            <?= Html::a(Html::encode($columna['titulo']), ['equipo/ranking', 'orden' => $clave, 'dir' => $clave === 'equipo' ? 'asc' : 'desc'], [
                'class' => 'chapa' . ($clave === $orden ? ' chapa-acento' : ''),
                'aria-current' => $clave === $orden ? 'true' : null,
            ]) ?>
        <?php endforeach; ?>
    </nav>

    <?php if (empty($equipos)): ?>
        <p class="vacio">No hay equipos con ciclistas que mostrar.</p>
    <?php else: ?>

        <?php if ($podio !== []): ?>
            <section aria-label="Podio: los tres primeros por <?= Html::encode(mb_strtolower($columnas[$orden]['titulo'])) ?>">
                <div class="podio" data-aparece>
                    <?php foreach ([1, 0, 2] as $i): ?>
                        <?php if (!isset($podio[$i])) continue; $fila = $podio[$i]; ?>
                        <?= Html::a(
                            '<div class="quien"><b>' . Html::encode($fila['equipo']) . '</b><span>' . Html::encode($fila['ciclistas']) . ' ciclistas · ' . Html::encode($fila['edad_media']) . ' años de media</span></div>'
                            . '<div class="peana"><span class="pos">' . ($i + 1) . '</span><span class="cifra">' . Html::encode($fila[$orden]) . '<small>' . Html::encode(mb_strtolower($columnas[$orden]['titulo'])) . '</small></span></div>',
                            ['equipo/seleccionar', 'nombre' => $fila['equipo']],
                            ['class' => 'podio-puesto p' . ($i + 1)]
                        ) ?>
                    <?php endforeach; ?>
                </div>
                <div class="podio-base"></div>
            </section>
        <?php endif; ?>

        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle">
                <caption class="visually-hidden">Ranking de equipos por victorias, puertos, maillots y edad media</caption>
                <thead>
                    <tr>
                        <th scope="col" class="col-pos">#</th>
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
                    <?php foreach ($equipos as $pos => $fila): ?>
                        <tr>
                            <td class="col-pos"><?= $pos + 1 ?></td>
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
