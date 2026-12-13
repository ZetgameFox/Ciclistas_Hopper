<?php

/** @var yii\web\View $this */
/** @var app\models\Ciclista $ciclista */

use yii\helpers\Html;

$this->title = $ciclista->nombre;
$this->params['breadcrumbs'][] = ['label' => 'Ciclistas', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
$formato = Yii::$app->formatter;

// Maillots agrupados por tipo (solo se ordena lo que ya trae el controlador).
$porMaillot = [];
foreach ($ciclista->llevas as $lleva) {
    $codigo = $lleva->código;
    if (!isset($porMaillot[$codigo])) {
        $porMaillot[$codigo] = ['tipo' => $lleva->maillot?->tipo ?? $codigo, 'etapas' => [], 'premio' => 0];
    }
    $porMaillot[$codigo]['etapas'][] = $lleva->numetapa;
    $porMaillot[$codigo]['premio'] += (int) ($lleva->maillot?->premio ?? 0);
}
uasort($porMaillot, fn($a, $b) => count($b['etapas']) <=> count($a['etapas']));
$premioTotal = array_sum(array_column($porMaillot, 'premio'));
?>

<div class="ciclista-view">
    <?= $this->render('//layouts/_cabecera', [
        'etiqueta' => 'Dorsal ' . $ciclista->dorsal,
        'titulo' => $ciclista->nombre,
        'entradilla' => 'Trayectoria en la carrera: etapas, puertos y maillots.',
        'acciones' => Html::a('← Volver al buscador', ['index'], ['class' => 'btn btn-outline-secondary btn-sm']),
    ]) ?>

    <section class="fila-cifras" aria-label="Resumen del ciclista" data-aparece>
        <div class="destacada"><small>Equipo</small><strong class="fs-4"><?= Html::encode($ciclista->equipo?->nomequipo ?? $ciclista->nomequipo) ?></strong></div>
        <div><small>Edad</small><strong><?= $ciclista->edad === null ? '—' : Html::encode($ciclista->edad) ?></strong></div>
        <div><small>Etapas ganadas</small><strong><?= count($ciclista->etapas) ?></strong></div>
        <div><small>Puertos ganados</small><strong><?= count($ciclista->puertos) ?></strong></div>
    </section>

    <div class="row g-3 bloque">
        <section class="col-lg-6" aria-labelledby="titulo-etapas-ciclista">
            <div class="panel-caja">
                <h2 id="titulo-etapas-ciclista">Etapas ganadas</h2>
                <?php if ($ciclista->etapas === []): ?>
                    <p class="text-secondary mb-0">Todavía no ha ganado ninguna etapa.</p>
                <?php else: ?>
                    <ul class="lista-filas">
                        <?php foreach ($ciclista->etapas as $etapa): ?>
                            <li>
                                <span class="chapa">Etapa <?= Html::encode($etapa->numetapa) ?></span>
                                <span class="principal">
                                    <b><?= Html::a(Html::encode($etapa->salida . ' → ' . $etapa->llegada), ['/etapa/view', 'id' => $etapa->numetapa]) ?></b>
                                    <span><?= $formato->asInteger($etapa->kms) ?> km</span>
                                </span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </section>

        <section class="col-lg-6" aria-labelledby="titulo-puertos-ciclista">
            <div class="panel-caja">
                <h2 id="titulo-puertos-ciclista">Puertos ganados</h2>
                <?php if ($ciclista->puertos === []): ?>
                    <p class="text-secondary mb-0">Todavía no ha ganado ningún puerto.</p>
                <?php else: ?>
                    <ul class="lista-filas">
                        <?php foreach ($ciclista->puertos as $puerto): ?>
                            <li>
                                <span class="chapa chapa-<?= Html::encode($puerto->categoria) ?>"><?= $puerto->categoria === 'E' ? 'ESP' : Html::encode($puerto->categoria) . '.ª' ?></span>
                                <span class="principal">
                                    <b><?= Html::a(Html::encode($puerto->nompuerto), ['/etapa/view', 'id' => $puerto->numetapa]) ?></b>
                                    <span><?= $formato->asInteger($puerto->altura) ?> m · etapa <?= Html::encode($puerto->numetapa) ?></span>
                                </span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </section>
    </div>

    <section class="bloque" aria-labelledby="titulo-maillots-ciclista">
        <div class="bloque-titulo">
            <h2 id="titulo-maillots-ciclista">Maillots llevados</h2>
            <?php if ($porMaillot !== []): ?>
                <p><?= count($ciclista->llevas) ?> veces · <?= $formato->asInteger($premioTotal) ?> en premios</p>
            <?php endif; ?>
        </div>
        <?php if ($porMaillot === []): ?>
            <p class="vacio">No ha llevado ningún maillot en esta carrera.</p>
        <?php else: ?>
            <div class="panel-caja">
                <ul class="lista-filas">
                    <?php foreach ($porMaillot as $codigo => $grupo): ?>
                        <li class="align-items-start">
                            <span class="punto-maillot muestra-<?= Html::encode($codigo) ?> mt-1" aria-hidden="true"></span>
                            <span class="principal">
                                <b><?= Html::encode($grupo['tipo']) ?></b>
                                <span><?= count($grupo['etapas']) ?> <?= count($grupo['etapas']) === 1 ? 'etapa' : 'etapas' ?> · <?= $formato->asInteger($grupo['premio']) ?> en premios</span>
                                <span class="etapas-chapas">
                                    <?php foreach ($grupo['etapas'] as $numero): ?>
                                        <?= Html::a(Html::encode($numero), ['/etapa/view', 'id' => $numero], ['class' => 'chapa', 'title' => 'Etapa ' . $numero]) ?>
                                    <?php endforeach; ?>
                                </span>
                            </span>
                            <span class="chapa"><?= Html::encode($codigo) ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
    </section>
</div>
