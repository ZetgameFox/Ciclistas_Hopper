<?php

namespace app\models;

use Yii;
use yii\base\Model;

/**
 * Valida el equipo que elige el director en el selector del layout
 * antes de guardarlo en sesión.
 */
class SeleccionEquipoForm extends Model
{
    public $equipo;

    public function rules()
    {
        return [
            [['equipo'], 'required', 'message' => 'Elige un equipo.'],
            [['equipo'], 'string', 'max' => 25],
            [['equipo'], 'exist', 'targetClass' => Equipo::class, 'targetAttribute' => 'nomequipo',
                'message' => 'Ese equipo no existe.'],
            [['equipo'], 'in', 'not' => true, 'range' => Yii::$app->params['equiposExcluidos'],
                'message' => 'Ese equipo no tiene ciclistas.'],
        ];
    }

    public function attributeLabels()
    {
        return ['equipo' => 'Equipo'];
    }
}
