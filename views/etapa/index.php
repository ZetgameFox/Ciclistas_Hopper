<?php

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */
/** @var array $perfil  todas las etapas: numetapa, kms, salida, llegada */

use yii\bootstrap5\LinkPager;
use yii\helpers\Html;

$this->title = 'Etapas';
$this->params['breadcrumbs'][] = $this->title;

$formato = Yii::$app->formatter;
$kms = array_column($perfil, 'kms');
$etapas = $dataProvider->getModels();   // también deja lista la paginación
?>

<div class="etapa-index">

    <?= $this->render('//layouts/_cabecera', [
        'etiqueta' => 'La carrera',
        'titulo' => $this->title,
        'entradilla' => 'Todas las etapas de la vuelta, de la salida a la llegada. Pulsa una para ver su ganador, sus puertos y los maillots.',
    ]) ?>

    <?php if ($perfil !== []): ?>
        <section class="fila-cifras mb-4" aria-label="Resumen de la carrera" data-aparece>
            <div><small>Etapas</small><strong><?= count($perfil) ?></strong></div>
            <div class="destacada"><small>Kilómetros</small><strong><?= $formato->asInteger(array_sum($kms)) ?><span class="unidad">km</span></strong></div>
            <div><small>Más larga</small><strong><?= max($kms) ?><span class="unidad">km</span></strong></div>
            <div><small>Media por etapa</small><strong><?= round(array_sum($kms) / count($kms)) ?><span class="unidad">km</span></strong></div>
        </section>

        <?= $this->render('//layouts/_perfil', ['perfil' => $perfil, 'enlaces' => true]) ?>
    <?php endif; ?>

    <section class="bloque" aria-labelledby="titulo-lista-etapas">
        <div class="bloque-titulo">
            <h2 id="titulo-lista-etapas">Etapa a etapa</h2>
            <p><?= $dataProvider->getTotalCount() ?> etapas<?= $dataProvider->pagination->pageCount > 1 ? ' · página ' . ($dataProvider->pagination->page + 1) . ' de ' . $dataProvider->pagination->pageCount : '' ?></p>
        </div>

        <?php if ($dataProvider->getCount() === 0): ?>
            <p class="vacio">No hay etapas registradas.</p>
        <?php else: ?>
            <div class="etapas-rejilla" data-aparece-hijos>
                <?php foreach ($etapas as $etapa): ?>
                    <a class="tarjeta-etapa" href="<?= \yii\helpers\Url::to(['view', 'id' => $etapa->numetapa]) ?>">
                        <div class="arriba">
                            <span class="num">ETAPA <?= str_pad((string) $etapa->numetapa, 2, '0', STR_PAD_LEFT) ?></span>
                            <span class="chapa"><?= Html::encode($etapa->kms) ?> km</span>
                        </div>
                        <div class="ruta"><?= Html::encode($etapa->salida) ?> <span>→</span> <?= Html::encode($etapa->llegada) ?></div>
                        <div class="ganador">
                            Ganador
                            <b><?= Html::encode($etapa->ciclista?->nombre ?? 'Sin ganador asignado') ?></b>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>

            <div class="mt-4">
                <?= LinkPager::widget(['pagination' => $dataProvider->pagination]) ?>
            </div>
        <?php endif; ?>
    </section>
</div>
