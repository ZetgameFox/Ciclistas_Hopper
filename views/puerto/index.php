<?php

/** @var yii\web\View $this */
/** @var app\models\FiltroPuertoForm $filtros */
/** @var yii\data\ActiveDataProvider $dataProvider */

use yii\bootstrap5\ActiveForm;
use yii\grid\GridView;
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Puertos';
$this->params['breadcrumbs'][] = $this->title;

$categorias = ['E' => 'Especial', '1' => '1.ª', '2' => '2.ª', '3' => '3.ª'];
$chapaCategoria = fn($c) => '<span class="chapa chapa-' . Html::encode($c) . '">' . ($c === 'E' ? 'ESP' : Html::encode($c) . '.ª') . '</span>';

// Gráfico de alturas con los puertos de esta página (los mismos que la tabla).
$puertos = $dataProvider->getModels();
$alturaMax = $puertos ? max(array_map(fn($p) => (int) $p->altura, $puertos)) : 0;
?>

<div class="puerto-index">

    <?= $this->render('//layouts/_cabecera', [
        'etiqueta' => 'Montaña',
        'titulo' => $this->title,
        'entradilla' => 'Los puertos de la vuelta por altura. Filtra por categoría o por metros y pulsa una columna para ir a su etapa.',
    ]) ?>

    <div class="caja-filtros">
        <?php $form = ActiveForm::begin(['method' => 'get']) ?>

        <?= $form->field($filtros, 'categoria')->dropDownList(
            $categorias,
            ['prompt' => 'Todas las categorías'],
        ) ?>

        <?= $form->field($filtros, 'alturaMin')->input('number', ['min' => 1]) ?>
        <?= $form->field($filtros, 'alturaMax')->input('number', ['min' => 1]) ?>

        <div class="botones-filtro">
            <?= Html::submitButton('Filtrar', ['class' => 'btn btn-primary']) ?>
            <?= Html::a('Limpiar', ['index'], ['class' => 'btn btn-secondary']) ?>
        </div>

        <?php ActiveForm::end() ?>
    </div>

    <?php if ($puertos !== []): ?>
        <figure class="alturas panel-caja" data-aparece>
            <figcaption class="d-flex justify-content-between flex-wrap gap-2 mb-3">
                <span class="etiqueta">Altura de cada puerto (m)</span>
                <span class="text-secondary small"><?= count($puertos) ?> <?= count($puertos) === 1 ? 'puerto' : 'puertos' ?> · el más alto, <?= Yii::$app->formatter->asInteger($alturaMax) ?> m</span>
            </figcaption>
            <ol class="alturas-columnas" style="--n: <?= count($puertos) ?>">
                <?php foreach ($puertos as $i => $puerto): ?>
                    <li style="--alto: <?= $alturaMax > 0 ? round($puerto->altura / $alturaMax * 100, 1) : 0 ?>; --retardo: <?= $i * 35 ?>ms">
                        <a href="<?= Url::to(['/etapa/view', 'id' => $puerto->numetapa]) ?>" title="<?= Html::encode($puerto->nompuerto) ?> · <?= Html::encode($puerto->altura) ?> m · etapa <?= Html::encode($puerto->numetapa) ?>">
                            <span class="metros"><?= Html::encode($puerto->altura) ?></span>
                            <span class="columna categoria-<?= Html::encode($puerto->categoria) ?>"></span>
                            <span class="nombre"><?= Html::encode($puerto->nompuerto) ?></span>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ol>
            <p class="leyenda">
                <span><i class="categoria-E"></i>Especial</span>
                <span><i class="categoria-1"></i>1.ª</span>
                <span><i class="categoria-2"></i>2.ª</span>
                <span><i class="categoria-3"></i>3.ª</span>
            </p>
        </figure>
    <?php endif; ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'emptyText' => 'No hay puertos con esos filtros.',
        'columns' => [
            'nompuerto',
            [
                'attribute' => 'categoria',
                'format' => 'raw',
                'value' => static fn($puerto) => $chapaCategoria($puerto->categoria),
            ],
            [
                'attribute' => 'altura',
                'label' => 'Altura (m)',
            ],
            [
                'attribute' => 'pendiente',
                'label' => 'Pendiente (%)',
            ],
            [
                'attribute' => 'numetapa',
                'format' => 'raw',
                'value' => static fn($puerto) => Html::a('Etapa ' . Html::encode($puerto->numetapa), ['/etapa/view', 'id' => $puerto->numetapa]),
            ],
            [
                'label' => 'Ganador',
                'format' => 'raw',
                'value' => static function ($puerto) {
                    if ($puerto->ciclista === null) {
                        return 'Sin ganador asignado';
                    }

                    return Html::a(
                        Html::encode($puerto->ciclista->nombre),
                        ['/ciclista/view', 'id' => $puerto->ciclista->dorsal],
                    );
                },
            ],
        ],
    ]) ?>
</div>
