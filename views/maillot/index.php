<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var array $porEquipo */
/** @var array $porMaillot */
/** @var int $totalEquipos */
/** @var int $totalMaillots */

$this->title = 'Maillots y premios';
$this->params['breadcrumbs'][] = $this->title;

$formato = Yii::$app->formatter;
?>

<div class="maillots">

    <h1><?= Html::encode($this->title) ?></h1>
    <p>
        Reparto de los premios de la carrera, visto por equipo y por maillot.
        Un <strong>maillot llevado</strong> es un maillot vestido en una etapa:
        un ciclista puede llevar varios en la misma etapa, asi que un equipo
        puede tener mas maillots llevados que etapas disputadas.
    </p>

    <div class="card mb-4">
        <div class="card-body text-center">
            <div class="indicador-valor"><?= $formato->asInteger($totalMaillots) ?></div>
            <div class="text-secondary">premio total repartido en la carrera</div>
            <?php if ($totalEquipos !== $totalMaillots): ?>
                <p class="text-danger mt-2 mb-0">
                    Aviso: las dos tablas no cuadran
                    (<?= $formato->asInteger($totalEquipos) ?> por equipos).
                </p>
            <?php endif; ?>
            <p class="mt-3 mb-0">
                <?= Html::a('Comparar dos equipos cara a cara', ['/comparador/index'],
                        ['class' => 'btn btn-outline-dark btn-sm']) ?>
            </p>
        </div>
    </div>

    <h2 class="h4">Por equipo</h2>
    <p class="text-secondary">
        Pulsa el nombre de un equipo para llevarlo al comparador.
    </p>

    <?php if (empty($porEquipo)): ?>
        <div class="vacio">No hay equipos registrados.</div>
    <?php else: ?>
    <div class="table-responsive mb-4">
        <table class="table table-striped table-hover align-middle">
            <caption>Equipos ordenados por premio acumulado, de mayor a menor.</caption>
            <thead>
                <tr>
                    <th scope="col">Equipo</th>
                    <th scope="col" class="text-end">Maillots llevados</th>
                    <th scope="col" class="text-end">Etapas distintas</th>
                    <th scope="col" class="text-end">Premio acumulado</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($porEquipo as $fila): ?>
                <tr<?= $fila['premio_total'] == 0 ? ' class="text-secondary"' : '' ?>>
                    <th scope="row">
                        <?= Html::a(
                            Html::encode($fila['nomequipo']),
                            ['/comparador/index', 'ComparadorForm' => ['equipoA' => $fila['nomequipo']]],
                            ['title' => 'Comparar ' . $fila['nomequipo'] . ' con otro equipo']
                        ) ?>
                    </th>
                    <td class="text-end"><?= $formato->asInteger($fila['maillots']) ?></td>
                    <td class="text-end"><?= $formato->asInteger($fila['etapas_distintas']) ?></td>
                    <td class="text-end">
                        <?php if ($fila['premio_total'] == 0): ?>
                            sin premios
                        <?php else: ?>
                            <?= $formato->asInteger($fila['premio_total']) ?>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>

    <h2 class="h4">Por maillot</h2>

    <?php if (empty($porMaillot)): ?>
        <div class="vacio">No hay maillots registrados.</div>
    <?php else: ?>
    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle">
            <caption>Maillots ordenados por premio repartido, de mayor a menor.</caption>
            <thead>
                <tr>
                    <th scope="col">Maillot</th>
                    <th scope="col">Color</th>
                    <th scope="col" class="text-end">Premio por etapa</th>
                    <th scope="col" class="text-end">Veces llevado</th>
                    <th scope="col" class="text-end">Ciclistas distintos</th>
                    <th scope="col" class="text-end">Premio repartido</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($porMaillot as $fila): ?>
                <tr<?= $fila['veces'] == 0 ? ' class="text-secondary"' : '' ?>>
                    <th scope="row">
                        <?= Html::encode($fila['tipo']) ?>
                        <small class="text-secondary">(<?= Html::encode($fila['codigo']) ?>)</small>
                    </th>
                    <td><?= Html::encode($fila['color']) ?></td>
                    <td class="text-end"><?= $formato->asInteger($fila['premio']) ?></td>
                    <td class="text-end"><?= $formato->asInteger($fila['veces']) ?></td>
                    <td class="text-end"><?= $formato->asInteger($fila['ciclistas']) ?></td>
                    <td class="text-end"><?= $formato->asInteger($fila['premio_repartido']) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>

</div>
