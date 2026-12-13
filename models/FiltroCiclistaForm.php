<?php

namespace app\models;

use yii\base\Model;

/** Filtros públicos del buscador de ciclistas. */
class FiltroCiclistaForm extends Model
{
    public $nombre;
    public $equipo;
    public $edadMin;
    public $edadMax;
    public $soloGanadores = '0';

    public function rules()
    {
        return [
            [['nombre'], 'string', 'max' => 30],
            [['equipo'], 'string', 'max' => 25],
            [['equipo'], 'exist', 'targetClass' => Equipo::class, 'targetAttribute' => ['equipo' => 'nomequipo']],
            [['edadMin', 'edadMax'], 'integer', 'min' => 16, 'max' => 60],
            [['soloGanadores'], 'in', 'range' => ['0', '1']],
            [['edadMax'], 'validarEdades'],
        ];
    }

    public function validarEdades($attribute)
    {
        if (
            $this->edadMin !== null && $this->edadMin !== ''
            && $this->edadMax !== null && $this->edadMax !== ''
            && (int) $this->edadMin > (int) $this->edadMax
        ) {
            $this->addError($attribute, 'La edad máxima debe ser igual o mayor que la mínima.');
        }
    }

    public function attributeLabels()
    {
        return [
            'nombre' => 'Nombre',
            'equipo' => 'Equipo',
            'edadMin' => 'Edad mínima',
            'edadMax' => 'Edad máxima',
            'soloGanadores' => 'Solo con victorias de etapa o puerto',
        ];
    }
}
