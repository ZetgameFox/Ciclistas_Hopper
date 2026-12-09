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

        return $this->render('index', ['dataProvider' => $dataProvider,]);
    }

}
