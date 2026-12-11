<?php

namespace app\widgets;

use app\models\Equipo;
use Yii;
use yii\base\Widget;
use yii\helpers\ArrayHelper;

/**
 * Desplegable para que el director elija su equipo. Se usa en la página Equipos
 * (views/equipo/panel.php): <?= \app\widgets\SelectorEquipo::widget() ?>
 *
 * La consulta a la base de datos se hace AQUÍ (en la clase del widget),
 * no en la vista: la vista widgets/views/selector.php solo pinta.
 */
class SelectorEquipo extends Widget
{
    public function run()
    {
        $equipos = Equipo::find()
            ->select(['nomequipo'])
            ->where(['not in', 'nomequipo', Yii::$app->params['equiposExcluidos']])
            ->orderBy('nomequipo')
            ->asArray()
            ->all();

        return $this->render('selector', [
            'equipos' => ArrayHelper::map($equipos, 'nomequipo', 'nomequipo'),
            'seleccionado' => Yii::$app->session->get('equipo'),
        ]);
    }
}
