<?php

namespace app\modules\admin\models;

use app\models\Lleva;
use yii\data\ActiveDataProvider;

/** Filtros del listado de maillots por etapa. */
class LlevaSearch extends Lleva
{
    public function rules()
    {
        return [
            [['dorsal', 'numetapa'], 'integer'],
            [['código'], 'string', 'max' => 3],
        ];
    }

    public function search($params)
    {
        // with(): carga ciclistas y maillots en 2 consultas, no una por fila
        $query = Lleva::find()->with(['ciclista', 'maillot']);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => ['defaultOrder' => ['numetapa' => SORT_ASC, 'código' => SORT_ASC]],
            'pagination' => ['pageSize' => 18],
        ]);

        $this->load($params);
        if (!$this->validate()) {
            return $dataProvider;
        }

        $query->andFilterWhere(['numetapa' => $this->numetapa, 'código' => $this->código, 'dorsal' => $this->dorsal]);

        return $dataProvider;
    }
}
