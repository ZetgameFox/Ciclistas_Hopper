<?php

namespace app\controllers;

use app\models\FiltroPuertoForm;
use app\models\Puerto;
use Yii;
use yii\data\ActiveDataProvider;
use yii\web\Controller;

class PuertoController extends Controller
{
    public function actionIndex()
    {
        $filtros = new FiltroPuertoForm();
        $filtros->load(Yii::$app->request->queryParams);

        $consulta = Puerto::find()->with(['ciclista']);

        if ($filtros->validate()) {
            $consulta
                ->andFilterWhere(['categoria' => $filtros->categoria])
                ->andFilterWhere(['>=', 'altura', $filtros->alturaMin])
                ->andFilterWhere(['<=', 'altura', $filtros->alturaMax]);
        }

        $dataProvider = new ActiveDataProvider([
            'query' => $consulta,
            'pagination' => ['pageSize' => 15],
            'sort' => [
                'attributes' => ['altura', 'pendiente'],
                'defaultOrder' => ['altura' => SORT_ASC],
            ],
        ]);

        return $this->render('index', [
            'filtros' => $filtros,
            'dataProvider' => $dataProvider,
        ]);
    }
}