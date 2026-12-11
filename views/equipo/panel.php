<?php

use app\widgets\SelectorEquipo;
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var string|null $equipo  null si todavía no se ha elegido */
/** @var array $resumen */
/** @var array $victorias */
/** @var array $puertos */
/** @var array $maillots */
/** @var array $sinRendimiento */

$this->title = 'Equipos';

/** Enlace a la ficha del ciclista (ajustar la ruta a la del equipo). */
$fichaCiclista = function (array $fila) {
    return Html::a(Html::encode($fila['nombre']), ['ciclista/view', 'dorsal' => $fila['dorsal']]);
};
?>
<div class="equipo-panel">

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <h1 class="h2 mb-0"><?= Html::encode($this->title) ?></h1>
        <!-- Selector de equipo: al elegir, vuelve a esta misma página -->
        <?= SelectorEquipo::widget() ?>
    </div>

    <?php if ($equipo === null): ?>
        <p class="vacio">Elige tu equipo en el desplegable de arriba para ver su plantilla, victorias, puertos y maillots.</p>
    <?php else: ?>

    <h2 class="h3 mb-4"><?= Html::encode($equipo) ?></h2>

    <section aria-labelledby="titulo-resumen" class="mb-5">
        <h2 id="titulo-resumen" class="h4 mb-3">Resumen de la plantilla</h2>
        <div class="row g-3">
            <div class="col-6 col-md-3">
                <div class="card h-100">
                    <div class="card-body">
                        <p class="card-subtitle text-body-secondary mb-1">Ciclistas</p>
                        <p class="display-6 mb-0"><?= Html::encode($resumen['ciclistas']) ?></p>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card h-100">
                    <div class="card-body">
                        <p class="card-subtitle text-body-secondary mb-1">Edad media</p>
                        <p class="display-6 mb-0"><?= Html::encode($resumen['edad_media']) ?></p>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card h-100">
                    <div class="card-body">
                        <p class="card-subtitle text-body-secondary mb-1">Ciclista más joven</p>
                        <p class="display-6 mb-0"><?= Html::encode($resumen['edad_min']) ?> años</p>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card h-100">
                    <div class="card-body">
                        <p class="card-subtitle text-body-secondary mb-1">Ciclista de más edad</p>
                        <p class="display-6 mb-0"><?= Html::encode($resumen['edad_max']) ?> años</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section aria-labelledby="titulo-victorias" class="mb-5">
        <h2 id="titulo-victorias" class="h4 mb-3">Victorias de etapa</h2>
        <?php if (empty($victorias)): ?>
            <div class="alert alert-info" role="status">Ningún ciclista de este equipo ha ganado una etapa.</div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle">
                    <caption class="visually-hidden">Victorias de etapa por ciclista</caption>
                    <thead>
                        <tr>
                            <th scope="col">Ciclista</th>
                            <th scope="col" class="text-end">Victorias</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($victorias as $fila): ?>
                            <tr>
                                <td><?= $fichaCiclista($fila) ?></td>
                                <td class="text-end"><?= Html::encode($fila['victorias']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>

    <section aria-labelledby="titulo-puertos" class="mb-5">
        <h2 id="titulo-puertos" class="h4 mb-3">Puertos ganados</h2>
        <?php if (empty($puertos)): ?>
            <div class="alert alert-info" role="status">Ningún ciclista de este equipo ha ganado un puerto.</div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle">
                    <caption class="visually-hidden">Puertos ganados por ciclista</caption>
                    <thead>
                        <tr>
                            <th scope="col">Ciclista</th>
                            <th scope="col" class="text-end">Puertos</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($puertos as $fila): ?>
                            <tr>
                                <td><?= $fichaCiclista($fila) ?></td>
                                <td class="text-end"><?= Html::encode($fila['puertos']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>

    <section aria-labelledby="titulo-maillots" class="mb-5">
        <h2 id="titulo-maillots" class="h4 mb-3">Maillots</h2>
        <?php if (empty($maillots)): ?>
            <div class="alert alert-info" role="status">Ningún ciclista de este equipo ha llevado un maillot.</div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle">
                    <caption class="visually-hidden">Días con maillot por ciclista</caption>
                    <thead>
                        <tr>
                            <th scope="col">Ciclista</th>
                            <th scope="col" class="text-end">Días con maillot</th>
                            <th scope="col" class="text-end">Maillots llevados</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($maillots as $fila): ?>
                            <tr>
                                <td><?= $fichaCiclista($fila) ?></td>
                                <td class="text-end"><?= Html::encode($fila['dias']) ?></td>
                                <td class="text-end"><?= Html::encode($fila['maillots']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>

    <section aria-labelledby="titulo-sin-rendimiento" class="mb-4">
        <h2 id="titulo-sin-rendimiento" class="h4 mb-3">Ciclistas sin rendimiento</h2>
        <p class="text-body-secondary">Sin victorias de etapa, sin puertos y sin maillots.</p>
        <?php if (empty($sinRendimiento)): ?>
            <div class="alert alert-success" role="status">Todos los ciclistas del equipo han logrado algún resultado.</div>
        <?php else: ?>
            <ul class="list-group">
                <?php foreach ($sinRendimiento as $fila): ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <?= $fichaCiclista($fila) ?>
                        <span class="text-body-secondary"><?= Html::encode($fila['edad']) ?> años</span>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </section>

    <?php endif; ?>

</div>
