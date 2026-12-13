<?php

namespace app\models;

use Yii;
use yii\base\Model;

/** Selección para la simulación temporal de un cambio de equipo. */
class FichajeForm extends Model
{
    public $dorsal;
    public $equipoDestino;

    public function rules()
    {
        return [
            [['dorsal', 'equipoDestino'], 'required'],
            [['dorsal'], 'integer', 'min' => 1],
            [['equipoDestino'], 'string', 'max' => 25],
            [['dorsal'], 'validarCiclista', 'skipOnError' => true],
            [['equipoDestino'], 'exist', 'skipOnError' => true,
                'targetClass' => Equipo::class, 'targetAttribute' => ['equipoDestino' => 'nomequipo']],
            [['equipoDestino'], 'validarDestino', 'skipOnError' => true],
        ];
    }

    public function validarCiclista($attribute)
    {
        if (
            in_array((int) $this->dorsal, Yii::$app->params['dorsalesExcluidos'], true)
            || !Ciclista::find()->where(['dorsal' => $this->dorsal])->exists()
        ) {
            $this->addError($attribute, 'Elige un ciclista de la carrera.');
        }
    }

    public function validarDestino($attribute)
    {
        if (in_array($this->equipoDestino, Yii::$app->params['equiposExcluidos'], true)) {
            $this->addError($attribute, 'Ese equipo está excluido de las estadísticas.');
            return;
        }

        if (!$this->hasErrors('dorsal')) {
            $ciclista = Ciclista::findOne(['dorsal' => $this->dorsal]);
            if ($ciclista !== null && $ciclista->nomequipo === $this->equipoDestino) {
                $this->addError($attribute, 'El ciclista ya pertenece a ese equipo.');
            }
        }
    }

    public function attributeLabels()
    {
        return [
            'dorsal' => 'Ciclista',
            'equipoDestino' => 'Equipo de destino',
        ];
    }
}
