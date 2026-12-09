<?php

namespace app\models;

use Yii;
use yii\base\Model;

/**
 * Formulario del comparador de equipos (F03).
 *
 * Es un Model normal y no un ActiveRecord: no representa ninguna tabla,
 * solo recoge y valida los dos equipos que elige el usuario.
 */
class ComparadorForm extends Model
{
    public $equipoA;
    public $equipoB;

    public function rules()
    {
        return [
            // 1. los dos son obligatorios
            [['equipoA', 'equipoB'], 'required'],

            // 2. longitud coherente con la columna equipo.nomequipo
            [['equipoA', 'equipoB'], 'string', 'max' => 25],

            // 3. que existan de verdad en la tabla equipo
            [['equipoA', 'equipoB'], 'exist',
                'targetClass'     => Equipo::class,
                'targetAttribute' => 'nomequipo',
                'message'         => 'Ese equipo no existe en la base de datos.'],

            // 4. que no sean el mismo
            ['equipoB', 'compare',
                'compareAttribute' => 'equipoA',
                'operator'         => '!=',
                'message'          => 'Elige dos equipos distintos para poder compararlos.'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'equipoA' => 'Primer equipo',
            'equipoB' => 'Segundo equipo',
        ];
    }

    /**
     * Lista de equipos para los dos desplegables.
     *
     * Se incluyen los 22 equipos, PDM incluido: el enunciado pide contemplar
     * los resultados vacios y PDM es el unico equipo sin ciclistas, asi que
     * es el caso que demuestra que los LEFT JOIN estan bien hechos.
     * Por eso NO se aplica aqui Yii::$app->params['equiposExcluidos'].
     */
    public static function listaEquipos(): array
    {
        $nombres = Yii::$app->db
            ->createCommand('SELECT nomequipo FROM equipo ORDER BY nomequipo')
            ->queryColumn();

        return array_combine($nombres, $nombres);
    }
}
