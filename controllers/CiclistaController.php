<?php

namespace app\controllers;

use app\models\Ciclista;
use app\models\Equipo;
use app\models\Etapa;
use app\models\FichajeForm;
use app\models\FiltroCiclistaForm;
use app\models\Lleva;
use app\models\Puerto;
use Yii;
use yii\data\ActiveDataProvider;
use yii\helpers\ArrayHelper;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

class CiclistaController extends Controller
{
    public function actionIndex()
    {
        $filtros = new FiltroCiclistaForm();
        $filtros->load(Yii::$app->request->queryParams);

        $consulta = Ciclista::find()
            ->alias('c')
            ->joinWith('equipo')
            ->where(['not in', 'c.dorsal', Yii::$app->params['dorsalesExcluidos']]);

        if ($filtros->validate()) {
            $consulta
                ->andFilterWhere(['like', 'c.nombre', $filtros->nombre])
                ->andFilterWhere(['c.nomequipo' => $filtros->equipo])
                ->andFilterWhere(['>=', 'c.edad', $filtros->edadMin])
                ->andFilterWhere(['<=', 'c.edad', $filtros->edadMax]);

            if ($filtros->soloGanadores === '1') {
                $consulta->andWhere(['or',
                    ['in', 'c.dorsal', Etapa::find()->select('dorsal')],
                    ['in', 'c.dorsal', Puerto::find()->select('dorsal')],
                ]);
            }
        } else {
            // Un filtro inválido no debe mostrar resultados sin filtrar.
            $consulta->andWhere('1 = 0');
        }

        $dataProvider = new ActiveDataProvider([
            'query' => $consulta,
            'pagination' => ['pageSize' => 20],
            'sort' => [
                'defaultOrder' => ['nombre' => SORT_ASC],
                'attributes' => [
                    'nombre' => ['asc' => ['c.nombre' => SORT_ASC], 'desc' => ['c.nombre' => SORT_DESC]],
                    'edad' => ['asc' => ['c.edad' => SORT_ASC], 'desc' => ['c.edad' => SORT_DESC]],
                    'nomequipo' => ['asc' => ['c.nomequipo' => SORT_ASC], 'desc' => ['c.nomequipo' => SORT_DESC]],
                    'dorsal' => ['asc' => ['c.dorsal' => SORT_ASC], 'desc' => ['c.dorsal' => SORT_DESC]],
                ],
            ],
        ]);

        return $this->render('index', [
            'filtros' => $filtros,
            'dataProvider' => $dataProvider,
            'equipos' => $this->listaEquipos(true),
        ]);
    }

    public function actionView($id)
    {
        if (!ctype_digit((string) $id)) {
            throw new NotFoundHttpException('Ese ciclista no existe.');
        }

        $ciclista = Ciclista::find()
            ->where(['dorsal' => (int) $id])
            ->with([
                'equipo',
                'etapas' => static fn($q) => $q->orderBy(['numetapa' => SORT_ASC]),
                'puertos' => static fn($q) => $q->orderBy(['numetapa' => SORT_ASC, 'altura' => SORT_DESC]),
                'llevas' => static fn($q) => $q->with('maillot')->orderBy(['numetapa' => SORT_ASC, 'código' => SORT_ASC]),
            ])
            ->one();

        if ($ciclista === null) {
            throw new NotFoundHttpException('Ese ciclista no existe.');
        }

        return $this->render('view', ['ciclista' => $ciclista]);
    }

    public function actionFichaje()
    {
        $form = new FichajeForm();
        $resultado = null;

        if ($form->load(Yii::$app->request->post()) && $form->validate()) {
            $ciclista = Ciclista::findOne(['dorsal' => $form->dorsal]);
            if ($ciclista === null) {
                throw new NotFoundHttpException('Ese ciclista ya no existe.');
            }
            $origen = $ciclista->nomequipo;
            $destino = $form->equipoDestino;
            $nombres = [$origen, $destino];
            $antes = [];
            $despues = [];
            $transaccion = Yii::$app->db->beginTransaction();

            try {
                foreach ($nombres as $nombre) {
                    $antes[$nombre] = $this->metricasEquipo($nombre);
                }

                $ciclista->nomequipo = $destino;
                if (!$ciclista->save(false, ['nomequipo'])) {
                    throw new \RuntimeException('No se pudo calcular el fichaje.');
                }

                foreach ($nombres as $nombre) {
                    $despues[$nombre] = $this->metricasEquipo($nombre);
                }
            } finally {
                if ($transaccion->getIsActive()) {
                    $transaccion->rollBack();
                }
            }

            $resultado = [
                'ciclista' => $ciclista->nombre,
                'origen' => $origen,
                'destino' => $destino,
                'antes' => $antes,
                'despues' => $despues,
            ];
        }

        $ciclistas = Ciclista::find()
            ->where(['not in', 'dorsal', Yii::$app->params['dorsalesExcluidos']])
            ->orderBy(['nombre' => SORT_ASC])
            ->all();

        return $this->render('fichaje', [
            'form' => $form,
            'resultado' => $resultado,
            'ciclistas' => ArrayHelper::map(
                $ciclistas,
                'dorsal',
                static fn (Ciclista $c): string => $c->nombre . ' · ' . $c->nomequipo . ' (#' . $c->dorsal . ')'
            ),
            'equipos' => $this->listaEquipos(),
        ]);
    }

    /** Cifras equivalentes a las del ranking, calculadas con Active Record. */
    private function metricasEquipo(string $nombre): array
    {
        $excluidos = Yii::$app->params['dorsalesExcluidos'];
        $plantilla = Ciclista::find()
            ->where(['nomequipo' => $nombre])
            ->andWhere(['not in', 'dorsal', $excluidos]);

        $resultados = static function (string $clase) use ($nombre, $excluidos): int {
            return (int) $clase::find()
                ->joinWith('ciclista c', false)
                ->where(['c.nomequipo' => $nombre])
                ->andWhere(['not in', 'c.dorsal', $excluidos])
                ->count();
        };

        $media = (clone $plantilla)->select('AVG(edad)')->scalar();

        return [
            'ciclistas' => (int) (clone $plantilla)->count(),
            'edad_media' => $media === null ? null : round((float) $media, 1),
            'victorias' => $resultados(Etapa::class),
            'puertos' => $resultados(Puerto::class),
            'maillots' => $resultados(Lleva::class),
        ];
    }

    private function listaEquipos(bool $incluirExcluidos = false): array
    {
        $query = Equipo::find();
        if (!$incluirExcluidos) {
            $query->where(['not in', 'nomequipo', Yii::$app->params['equiposExcluidos']]);
        }
        $equipos = $query->orderBy(['nomequipo' => SORT_ASC])->all();

        return ArrayHelper::map($equipos, 'nomequipo', 'nomequipo');
    }
}
