<?php

namespace app\controllers;

use app\models\Etapa;
use yii\data\ActiveDataProvider;
use yii\web\Controller;

class EtapaController extends Controller
{
    public function actionIndex()
    {
        $consulta = Etapa::find()
            ->with(['ciclista'])
            ->orderBy(['numetapa' => SORT_ASC]);

        $dataProvider = new ActiveDataProvider([
            'query' => $consulta,
            'pagination' => ['pageSize' => 15],
        ]);

        // Perfil de la vuelta (todas las etapas, no solo las de la página).
        $perfil = Etapa::find()
            ->select(['numetapa', 'kms', 'salida', 'llegada'])
            ->orderBy(['numetapa' => SORT_ASC])
            ->asArray()
            ->all();

        return $this->render('index', [
            'dataProvider' => $dataProvider,
            'perfil' => $perfil,
        ]);
    }

    public function actionView($id)
    {
        $etapa = Etapa::find()
            ->with([
                'ciclista',
                'puertos.ciclista',
                'llevas.ciclista',
                'llevas.maillot',
            ])
            ->where(['numetapa' => $id])
            ->one();
            
        if ($etapa == null) {
            throw new \yii\web\NotFoundHttpException('Etapa no encontrada.');
            
        }

        // Etapas de al lado, para poder pasar de una a otra.
        $anterior = Etapa::find()->where(['<', 'numetapa', $etapa->numetapa])->max('numetapa');
        $siguiente = Etapa::find()->where(['>', 'numetapa', $etapa->numetapa])->min('numetapa');

        return $this->render('view', [
            'etapa' => $etapa,
            'anterior' => $anterior,
            'siguiente' => $siguiente,
        ]);
    }

}
