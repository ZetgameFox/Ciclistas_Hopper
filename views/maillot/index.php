<?php

use app\widgets\Barras;
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var array $porEquipo */
/** @var array $porMaillot */
/** @var int $totalEquipos */
/** @var int $totalMaillots */

$this->title = 'Maillots y premios';
$this->params['breadcrumbs'][] = $this->title;

$formato = Yii::$app->formatter;

// Solo cálculos de presentación sobre lo que ya trae el controlador.
$conPremio = array_values(array_filter($porEquipo, fn($f) => $f['premio_total'] > 0));
$sinPremio = array_column(array_filter($porEquipo, fn($f) => $f['premio_total'] == 0), 'nomequipo');
$vecesTotal = array_sum(array_column($porMaillot, 'veces'));
$millones = fn($n) => $formato->asDecimal($n / 1000000, $n % 1000000 === 0 ? 0 : 1) . ' M';
?>

<div class="maillots">

    <?= $this->render('//layouts/_cabecera', [
        'etiqueta' => 'Premios',
        'titulo' => $this->title,
        'entradilla' => 'Un maillot llevado es un maillot vestido en una etapa: un ciclista puede llevar varios en la misma etapa, así que un equipo puede tener más maillots llevados que etapas disputadas.',
        'acciones' => Html::a('Comparar dos equipos →', ['/comparador/index'], ['class' => 'btn btn-outline-secondary btn-sm']),
    ]) ?>

    <section class="fila-cifras" aria-label="Resumen de premios" data-aparece>
        <div class="destacada"><small>Premio total repartido</small><strong><?= $formato->asInteger($totalMaillots) ?></strong></div>
        <div><small>Maillots en juego</small><strong><?= count($porMaillot) ?></strong></div>
        <div><small>Veces llevados</small><strong><?= $formato->asInteger($vecesTotal) ?></strong></div>
        <div><small>Equipos con premio</small><strong><?= count($conPremio) ?><span class="unidad">de <?= count($porEquipo) ?></span></strong></div>
    </section>
    <?php if ($totalEquipos !== $totalMaillots): ?>
        <div class="alert alert-danger mt-3" role="alert">
            Aviso: las dos cuentas no cuadran (<?= $formato->asInteger($totalEquipos) ?> por equipos).
        </div>
    <?php endif; ?>

    <section class="bloque" aria-labelledby="titulo-por-maillot">
        <div class="bloque-titulo">
            <h2 id="titulo-por-maillot">Por maillot</h2>
            <p>Ordenados por premio repartido, de mayor a menor.</p>
        </div>
        <?php if (empty($porMaillot)): ?>
            <div class="vacio">No hay maillots registrados.</div>
        <?php else: ?>
            <div class="maillots-rejilla" data-aparece-hijos>
                <?php foreach ($porMaillot as $fila): ?>
                    <article class="tarjeta-maillot">
                        <div class="muestra muestra-<?= Html::encode($fila['codigo']) ?>">
                            <span class="chapa"><?= Html::encode($fila['codigo']) ?></span>
                        </div>
                        <div class="cuerpo">
                            <div>
                                <h3><?= Html::encode($fila['tipo']) ?></h3>
                                <span class="color"><?= Html::encode(ucfirst($fila['color'])) ?> · <?= $formato->asInteger($fila['premio']) ?> por etapa</span>
                            </div>
                            <dl>
                                <div><dt>Veces</dt><dd><?= $formato->asInteger($fila['veces']) ?></dd></div>
                                <div><dt>Ciclistas</dt><dd><?= $formato->asInteger($fila['ciclistas']) ?></dd></div>
                                <div><dt>Repartido</dt><dd title="<?= $formato->asInteger($fila['premio_repartido']) ?>"><?= $millones((int) $fila['premio_repartido']) ?></dd></div>
                            </dl>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>

    <section class="bloque" aria-labelledby="titulo-por-equipo">
        <div class="bloque-titulo">
            <h2 id="titulo-por-equipo">Por equipo</h2>
            <p>Pulsa un equipo para llevarlo al comparador.</p>
        </div>
        <?php if (empty($porEquipo)): ?>
            <div class="vacio">No hay equipos registrados.</div>
        <?php else: ?>
            <div class="panel-caja">
                <?= Barras::widget([
                    'filas' => $conPremio,
                    'etiqueta' => 'nomequipo',
                    'valor' => 'premio_total',
                    'formato' => fn($n) => $millones((int) $n),
                    'url' => fn($f) => ['/comparador/index', 'ComparadorForm' => ['equipoA' => $f['nomequipo']]],
                    'detalle' => fn($f) => $f['maillots'] . ($f['maillots'] == 1 ? ' maillot · ' : ' maillots · ') . $f['etapas_distintas'] . ($f['etapas_distintas'] == 1 ? ' etapa' : ' etapas'),
                    'vacio' => 'Ningún equipo ha ganado premios.',
                ]) ?>
                <?php if ($sinPremio !== []): ?>
                    <p class="text-secondary small mt-3 mb-0">
                        <b class="text-body">Sin premios:</b> <?= Html::encode(implode(', ', $sinPremio)) ?>.
                    </p>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </section>

</div>
