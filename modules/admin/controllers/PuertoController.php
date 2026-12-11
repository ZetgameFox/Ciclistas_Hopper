<?php

namespace app\modules\admin\controllers;

use app\models\Ciclista;
use app\models\Etapa;
use app\models\Puerto;
use Yii;
use yii\data\ActiveDataProvider;
use yii\filters\VerbFilter;
use yii\helpers\ArrayHelper;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

class PuertoController extends Controller
{
    public function behaviors()
    {
        return [
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => ['delete' => ['POST']],
            ],
        ];
    }

    public function actionIndex()
    {
        $dataProvider = new ActiveDataProvider([
            'query' => Puerto::find()
                ->with(['etapa', 'ciclista'])
                ->orderBy(['numetapa' => SORT_ASC, 'altura' => SORT_DESC]),
            'pagination' => ['pageSize' => 15],
        ]);

        return $this->render('index', [
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionCreate()
    {
        $model = new Puerto();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Puerto creado.');
            return $this->redirect(['index']);
        }

        return $this->render('create', [
            'model' => $model,
            'listas' => $this->listas(),
        ]);
    }

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post())) {
            // Si nompuerto es la clave identificadora, no se cambia al editar.
            $model->nompuerto = $id;

            if ($model->save()) {
                Yii::$app->session->setFlash('success', 'Puerto actualizado.');
                return $this->redirect(['index']);
            }
        }

        return $this->render('update', [
            'model' => $model,
            'listas' => $this->listas(),
        ]);
    }

    public function actionDelete($id)
    {
        $this->findModel($id)->delete();
        Yii::$app->session->setFlash('success', 'Puerto borrado.');

        return $this->redirect(['index']);
    }

    private function listas(): array
    {
        $ciclistas = Ciclista::find()
            ->where(['not in', 'dorsal', Yii::$app->params['dorsalesExcluidos']])
            ->orderBy(['nombre' => SORT_ASC])
            ->all();

        $etapas = Etapa::find()
            ->orderBy(['numetapa' => SORT_ASC])
            ->all();

        return [
            'ciclistas' => ArrayHelper::map(
                $ciclistas,
                'dorsal',
                static fn (Ciclista $ciclista): string =>
                    $ciclista->nombre . ' (#' . $ciclista->dorsal . ')'
            ),
            'etapas' => ArrayHelper::map(
                $etapas,
                'numetapa',
                static fn (Etapa $etapa): string =>
                    'Etapa ' . $etapa->numetapa . ': ' . $etapa->salida . ' - ' . $etapa->llegada
            ),
        ];
    }

    private function findModel($id): Puerto
    {
        $model = Puerto::findOne(['nompuerto' => $id]);

        if ($model === null) {
            throw new NotFoundHttpException('El puerto no existe.');
        }

        return $model;
    }
}