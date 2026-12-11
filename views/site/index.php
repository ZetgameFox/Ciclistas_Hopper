<?php

/** @var yii\web\View $this */
/** @var array $indicadores */
/** @var array|null $miEquipo */
/** @var array $perfil  [['numetapa', 'kms', 'salida', 'llegada'], ...] */

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Inicio';
$this->params['sinContenedor'] = true;   // la portada usa todo el ancho
$f = Yii::$app->formatter;

// Accesos a las funcionalidades: [título, descripción, ruta]
$accesos = [
    ['Equipos', 'Elige tu equipo y mira su plantilla, victorias, puertos y maillots.', 'equipo/panel'],
    ['Ranking de equipos', 'Todos los equipos ordenados por victorias, puertos, maillots o edad.', 'equipo/ranking'],
    ['Comparador', 'Tu equipo contra un rival, cara a cara.', 'comparador/index'],
    ['Maillots', 'Quién llevó cada maillot y cuánto vale en premios.', 'maillot/index'],
    ['Ciclistas', 'Buscador con filtros y la ficha de cada corredor.', 'ciclista/index'],
    ['Simulador de fichajes', 'Cómo cambiarían dos equipos con un fichaje.', 'ciclista/fichaje'],
    ['Etapas', 'La carrera etapa a etapa: ganador, puertos y maillots.', 'etapa/index'],
    ['Puertos', 'Puertos por categoría, altura y pendiente.', 'puerto/index'],
];
$cifras = [
    [$indicadores['etapas'], 'etapas'],
    [$indicadores['kms'], 'kilómetros'],
    [$indicadores['puertos'], 'puertos'],
    [$indicadores['equipos'], 'equipos con ciclistas'],
    [$indicadores['ciclistas'], 'ciclistas'],
];
?>
<section class="portada-hero">
    <div class="container py-5">
        <div class="row g-5 align-items-center py-lg-4">
            <div class="col-lg-7">
                <span class="etiqueta-caja" data-aparece>Panel del director</span>
                <h1 data-aparece><span class="linea">Dirige con datos.</span><br><span class="linea acento">Gana con cabeza.</span></h1>
                <p class="entradilla mb-4" data-aparece>Elige tu equipo y estudia la carrera: etapas, puertos, maillots y rivales. Y antes de fichar, simúlalo.</p>
                <div class="d-flex flex-wrap gap-2" data-aparece>
                    <?= Html::a('Ver mi equipo <span class="flecha" aria-hidden="true">→</span>', ['/equipo/panel'], ['class' => 'btn btn-dark btn-lg']) ?>
                    <?= Html::a('Comparar rivales', ['/comparador/index'], ['class' => 'btn btn-outline-secondary btn-lg']) ?>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="tarjeta-equipo" data-aparece>
                    <div class="cabeza">
                        <span><span class="cuadro" aria-hidden="true"></span>Tu equipo</span>
                        <?php if ($miEquipo !== null): ?>
                            <span class="chapa"><?= $miEquipo['etapas'] ?>/<?= $indicadores['etapas'] ?> etapas</span>
                        <?php endif ?>
                    </div>
                    <?php if ($miEquipo !== null): ?>
                        <div class="cuerpo">
                            <div class="etiqueta mb-2">Director: <?= Html::encode($miEquipo['director'] ?? '—') ?></div>
                            <div class="nombre"><?= Html::encode($miEquipo['nombre']) ?></div>
                        </div>
                        <div class="datos">
                            <div><small>Ciclistas</small><strong data-contar><?= $miEquipo['ciclistas'] ?></strong></div>
                            <div><small>Puertos ganados</small><strong data-contar><?= $miEquipo['puertos'] ?></strong></div>
                            <div><small>Maillots llevados</small><strong data-contar><?= $miEquipo['maillots'] ?></strong></div>
                        </div>
                        <div class="cuerpo pt-0 pb-4">
                            <?= Html::a('Ver el panel completo', ['/equipo/panel'], ['class' => 'btn btn-outline-secondary btn-sm']) ?>
                        </div>
                        <?php if ($miEquipo['etapas'] > 0): ?>
                            <div class="pegatina"><?= $miEquipo['etapas'] ?> etapa<?= $miEquipo['etapas'] > 1 ? 's' : '' ?><br><b>ganada<?= $miEquipo['etapas'] > 1 ? 's' : '' ?></b></div>
                        <?php endif ?>
                    <?php else: ?>
                        <div class="cuerpo">
                            <div class="nombre mb-3">Sin elegir</div>
                            <p class="text-secondary mb-4">Elige tu equipo en la página Equipos y aquí verás su resumen: ciclistas, etapas, puertos y maillots.</p>
                            <?= Html::a('Elegir equipo', ['/equipo/panel'], ['class' => 'btn btn-dark']) ?>
                        </div>
                    <?php endif ?>
                </div>
            </div>
        </div>

        <?= $this->render('//layouts/_perfil', ['perfil' => $perfil]) ?>
    </div>
</section>

<section class="banda-papel" aria-label="La carrera en cifras">
    <div class="container py-5">
        <div class="row g-4 align-items-center">
            <div class="col-lg-3">
                <div class="etiqueta" data-aparece>La carrera en cifras</div>
                <h2 class="mt-2 mb-0" data-aparece>Tres semanas.<br>Un solo panel.</h2>
            </div>
            <div class="col-lg-9">
                <div class="cifras" data-aparece>
                    <?php foreach ($cifras as [$valor, $nombre]): ?>
                        <div>
                            <div class="valor" data-contar><?= $f->asInteger($valor) ?></div>
                            <div class="nombre"><?= Html::encode($nombre) ?></div>
                        </div>
                    <?php endforeach ?>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="container py-5" aria-labelledby="titulo-accesos">
    <div class="etiqueta" data-aparece>Qué quieres consultar</div>
    <h2 id="titulo-accesos" class="mt-2 mb-4" data-aparece>Todo lo que necesita un director.</h2>
    <nav class="accesos" aria-label="Accesos a las pantallas" data-aparece-hijos>
        <?php foreach ($accesos as $i => [$titulo, $texto, $destino]): ?>
            <a href="<?= Url::to(['/' . $destino]) ?>">
                <span class="num"><?= sprintf('%02d', $i + 1) ?></span>
                <div>
                    <h3><?= Html::encode($titulo) ?></h3>
                    <p><?= Html::encode($texto) ?></p>
                </div>
                <span class="flecha" aria-hidden="true">→</span>
            </a>
        <?php endforeach ?>
    </nav>
</section>
