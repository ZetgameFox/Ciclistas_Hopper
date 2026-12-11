<?php

/** @var yii\web\View $this */
/** @var app\models\Etapa $etapa */
/** @var int|null $anterior  número de la etapa anterior, si la hay */
/** @var int|null $siguiente número de la etapa siguiente, si la hay */

use yii\helpers\Html;

$this->title = 'Etapa ' . $etapa->numetapa;
$this->params['breadcrumbs'][] = [
    'label' => 'Etapas',
    'url' => ['index'],
];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="etapa-view">

    <?= $this->render('//layouts/_cabecera', [
        'etiqueta' => 'Etapa ' . str_pad((string) $etapa->numetapa, 2, '0', STR_PAD_LEFT),
        'titulo' => $etapa->salida . ' → ' . $etapa->llegada,
        'entradilla' => $etapa->kms . ' km · ' . count($etapa->puertos) . ' ' . (count($etapa->puertos) === 1 ? 'puerto' : 'puertos') . ' · ' . count($etapa->llevas) . ' maillots en juego al final del día',
    ]) ?>

    <div class="ficha-etapa" data-aparece>
        <section class="ganador-etapa" aria-labelledby="titulo-ganador">
            <span class="numero-fondo" aria-hidden="true"><?= str_pad((string) $etapa->numetapa, 2, '0', STR_PAD_LEFT) ?></span>
            <span class="etiqueta" id="titulo-ganador">Ganador de la etapa</span>
            <?php if ($etapa->ciclista !== null): ?>
                <div>
                    <div class="nombre">
                        <?= Html::a(
                            Html::encode($etapa->ciclista->nombre),
                            ['/ciclista/view', 'id' => $etapa->ciclista->dorsal],
                        ) ?>
                    </div>
                    <div class="equipo"><?= Html::encode($etapa->ciclista->nomequipo) ?> · dorsal <?= Html::encode($etapa->ciclista->dorsal) ?></div>
                </div>
            <?php else: ?>
                <div class="nombre">Sin ganador asignado.</div>
            <?php endif; ?>
        </section>

        <section class="panel-caja" aria-labelledby="titulo-maillots-etapa">
            <h2 id="titulo-maillots-etapa">Maillots al final de la etapa</h2>
            <?php if ($etapa->llevas === []): ?>
                <p class="text-secondary mb-0">No hay maillots asignados en esta etapa.</p>
            <?php else: ?>
                <ul class="lista-filas">
                    <?php foreach ($etapa->llevas as $lleva): ?>
                        <li>
                            <span class="punto-maillot muestra-<?= Html::encode($lleva->código) ?>" aria-hidden="true"></span>
                            <span class="principal">
                                <?php if ($lleva->ciclista !== null): ?>
                                    <b><?= Html::a(
                                        Html::encode($lleva->ciclista->nombre),
                                        ['/ciclista/view', 'id' => $lleva->ciclista->dorsal],
                                    ) ?></b>
                                <?php else: ?>
                                    <b>Ciclista no disponible</b>
                                <?php endif; ?>
                                <span><?= Html::encode($lleva->maillot?->tipo ?? $lleva->código) ?></span>
                            </span>
                            <span class="chapa"><?= Html::encode($lleva->código) ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </section>
    </div>

    <section class="bloque" aria-labelledby="titulo-puertos-etapa">
        <div class="bloque-titulo">
            <h2 id="titulo-puertos-etapa">Puertos</h2>
            <p><?= Html::a('Ver todos los puertos →', ['/puerto/index']) ?></p>
        </div>
        <?php if ($etapa->puertos === []): ?>
            <p class="vacio">No hay puertos registrados en esta etapa.</p>
        <?php else: ?>
            <div class="panel-caja">
                <ul class="lista-filas">
                    <?php foreach ($etapa->puertos as $puerto): ?>
                        <li>
                            <span class="chapa chapa-<?= Html::encode($puerto->categoria) ?>" title="Categoría"><?= $puerto->categoria === 'E' ? 'ESP' : Html::encode($puerto->categoria) . '.ª' ?></span>
                            <span class="principal">
                                <b><?= Html::encode($puerto->nompuerto) ?></b>
                                <span>
                                    <?= Html::encode($puerto->altura) ?> m · <?= Html::encode($puerto->pendiente) ?> %
                                    <?php if ($puerto->ciclista !== null): ?>
                                        · ganado por
                                        <?= Html::a(
                                            Html::encode($puerto->ciclista->nombre),
                                            ['/ciclista/view', 'id' => $puerto->ciclista->dorsal],
                                        ) ?>
                                    <?php endif; ?>
                                </span>
                            </span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
    </section>

    <nav class="navegar-etapas" aria-label="Otras etapas">
        <?= $anterior !== null ? Html::a('← Etapa ' . $anterior, ['view', 'id' => $anterior], ['class' => 'btn btn-outline-secondary']) : '<span></span>' ?>
        <?= Html::a('Todas las etapas', ['index'], ['class' => 'btn btn-outline-secondary']) ?>
        <?= $siguiente !== null ? Html::a('Etapa ' . $siguiente . ' →', ['view', 'id' => $siguiente], ['class' => 'btn btn-outline-secondary']) : '<span></span>' ?>
    </nav>
</div>
