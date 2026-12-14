<?php

use app\widgets\Barras;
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

/** Ruta a la ficha pública del ciclista. */
$rutaCiclista = fn(array $fila) => ['/ciclista/view', 'id' => $fila['dorsal']];

/** Director que ha iniciado sesión (null si no es un director). */
$director = Yii::$app->user->identity?->esDirector() ? Yii::$app->user->identity : null;
?>
<div class="equipo-panel">

    <?= $this->render('//layouts/_cabecera', [
        'etiqueta' => 'Tu equipo',
        'titulo' => 'Equipos',
        'entradilla' => 'Elige un equipo y mira de un vistazo su plantilla y quién ha sumado victorias, puertos y maillots.',
        // Selector de equipo: al elegir, vuelve a esta misma página
        'acciones' => SelectorEquipo::widget(),
    ]) ?>

    <?php if ($equipo === null): ?>
        <p class="vacio">Elige tu equipo en el desplegable de arriba para ver su plantilla, victorias, puertos y maillots.</p>
    <?php else: ?>

    <div class="equipo-elegido">
        <div>
            <h2 class="nombre"><?= Html::encode($equipo) ?></h2>
            <?php if ($director !== null && $director->equipo === $equipo): ?>
                <span class="chapa chapa-acento mt-2">TU EQUIPO · DIRECTOR <?= Html::encode(mb_strtoupper($director->nombre)) ?></span>
            <?php elseif ($director !== null): ?>
                <?= Html::a('← Volver a mi equipo (' . Html::encode($director->equipo) . ')', ['equipo/seleccionar', 'nombre' => $director->equipo], ['class' => 'chapa mt-2 text-decoration-none']) ?>
            <?php endif; ?>
        </div>
        <?= Html::a('Comparar con otro equipo →', ['comparador/index', 'ComparadorForm[equipoA]' => $equipo], ['class' => 'btn btn-outline-secondary btn-sm']) ?>
    </div>

    <section aria-label="Resumen de la plantilla" class="fila-cifras" data-aparece>
        <div class="destacada"><small>Ciclistas</small><strong><?= Html::encode($resumen['ciclistas']) ?></strong></div>
        <div><small>Edad media</small><strong><?= Html::encode($resumen['edad_media']) ?><span class="unidad">años</span></strong></div>
        <div><small>Más joven</small><strong><?= Html::encode($resumen['edad_min']) ?><span class="unidad">años</span></strong></div>
        <div><small>Más veterano</small><strong><?= Html::encode($resumen['edad_max']) ?><span class="unidad">años</span></strong></div>
    </section>

    <div class="row g-3 bloque">
        <section class="col-lg-6" aria-labelledby="titulo-victorias">
            <div class="panel-caja">
                <h2 id="titulo-victorias">Victorias de etapa</h2>
                <?= Barras::widget([
                    'filas' => $victorias,
                    'valor' => 'victorias',
                    'url' => $rutaCiclista,
                    'vacio' => 'Ningún ciclista de este equipo ha ganado una etapa.',
                ]) ?>
            </div>
        </section>
        <section class="col-lg-6" aria-labelledby="titulo-puertos">
            <div class="panel-caja">
                <h2 id="titulo-puertos">Puertos ganados</h2>
                <?= Barras::widget([
                    'filas' => $puertos,
                    'valor' => 'puertos',
                    'url' => $rutaCiclista,
                    'color' => 'lila',
                    'vacio' => 'Ningún ciclista de este equipo ha ganado un puerto.',
                ]) ?>
            </div>
        </section>
    </div>

    <section class="bloque" aria-labelledby="titulo-maillots">
        <div class="bloque-titulo">
            <h2 id="titulo-maillots">Días con maillot</h2>
            <p>La barra son los días distintos; debajo, cuántos maillots ha llevado en total.</p>
        </div>
        <div class="panel-caja">
            <?= Barras::widget([
                'filas' => $maillots,
                'valor' => 'dias',
                'unidad' => ' d',
                'url' => $rutaCiclista,
                'detalle' => fn($f) => $f['maillots'] . ($f['maillots'] == 1 ? ' maillot llevado' : ' maillots llevados'),
                'vacio' => 'Ningún ciclista de este equipo ha llevado un maillot.',
            ]) ?>
        </div>
    </section>

    <section class="bloque" aria-labelledby="titulo-sin-rendimiento">
        <div class="bloque-titulo">
            <h2 id="titulo-sin-rendimiento">Ciclistas sin rendimiento</h2>
            <p>Sin victorias de etapa, sin puertos y sin maillots.</p>
        </div>
        <?php if (empty($sinRendimiento)): ?>
            <p class="vacio">Todos los ciclistas del equipo han logrado algún resultado.</p>
        <?php else: ?>
            <ul class="chips">
                <?php foreach ($sinRendimiento as $fila): ?>
                    <li><?= Html::a(Html::encode($fila['nombre']) . ' <small>' . Html::encode($fila['edad']) . ' años</small>', $rutaCiclista($fila)) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </section>

    <?php endif; ?>

</div>
