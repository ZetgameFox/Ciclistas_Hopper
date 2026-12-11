<?php

namespace app\modules\admin\controllers;

use app\models\Ciclista;
use app\models\Etapa;
use Yii;
use yii\data\ActiveDataProvider;
use yii\filters\VerbFilter;
use yii\helpers\ArrayHelper;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

class EtapaController extends Controller
{
    public function behaviors()
    {
        return [
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'delete' => ['POST'],
                ],
            ],
        ];
    }

    public function actionIndex()
    {
        $dataProvider = new ActiveDataProvider([
            'query' => Etapa::find()
                ->with(['ciclista'])
                ->orderBy(['numetapa' => SORT_ASC]),
            'pagination' => ['pageSize' => 15],
        ]);

        return $this->render('index', [
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionCreate()
    {
        $model = new Etapa();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Etapa creada.');
            return $this->redirect(['index']);
        }

        return $this->render('create', [
            'model' => $model,
            'ciclistas' => $this->listaCiclistas(),
        ]);
    }

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post())) {
            // numetapa es la clave primaria; no cambiarla al editar.
            $model->numetapa = $id;

            if ($model->save()) {
                Yii::$app->session->setFlash('success', 'Etapa actualizada.');
                return $this->redirect(['index']);
            }
        }

        return $this->render('update', [
            'model' => $model,
            'ciclistas' => $this->listaCiclistas(),
        ]);
    }

    public function actionDelete($id)
    {
        $model = $this->findModel($id);

        if ($model->getPuertos()->exists() || $model->getLlevas()->exists()) {
            Yii::$app->session->setFlash(
                'error',
                'No se puede borrar la etapa porque tiene puertos o maillots asociados.'
            );
            return $this->redirect(['index']);
        }

        $model->delete();
        Yii::$app->session->setFlash('success', 'Etapa borrada.');

        return $this->redirect(['index']);
    }

    private function listaCiclistas(): array
    {
        $ciclistas = Ciclista::find()
            ->where(['not in', 'dorsal', Yii::$app->params['dorsalesExcluidos']])
            ->orderBy(['nombre' => SORT_ASC])
            ->all();

        return ArrayHelper::map(
            $ciclistas,
            'dorsal',
            static fn (Ciclista $ciclista): string =>
                $ciclista->nombre . ' (#' . $ciclista->dorsal . ')'
        );
    }

    private function findModel($id): Etapa
    {
        $model = Etapa::findOne(['numetapa' => $id]);

        if ($model === null) {
            throw new NotFoundHttpException('La etapa no existe.');
        }

        return $model;
    }
}