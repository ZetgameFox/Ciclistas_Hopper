<?php

namespace app\models;

use yii\db\ActiveRecord;

/**
 * Modelo de la tabla "puerto" (generado con Gii y revisado).
 *
 * @property string $nompuerto
 * @property int $altura
 * @property string $categoria   E (especial), 1, 2 o 3
 * @property float|null $pendiente
 * @property int $numetapa
 * @property int|null $dorsal    Ciclista que lo ganó
 *
 * @property Etapa $etapa
 * @property Ciclista $ciclista
 */
class Puerto extends ActiveRecord
{
    public static function tableName()
    {
        return 'puerto';
    }

    public function rules()
    {
        return [
            [['nompuerto', 'altura', 'categoria', 'numetapa'], 'required'],
            [['altura', 'numetapa', 'dorsal'], 'integer'],
            [['altura'], 'integer', 'min' => 1],
            [['pendiente'], 'number', 'min' => 0],
            [['nompuerto'], 'string', 'max' => 35],
            [['categoria'], 'in', 'range' => ['E', '1', '2', '3']],
            [['nompuerto'], 'unique'],
            [['numetapa'], 'exist', 'skipOnError' => true, 'targetClass' => Etapa::class, 'targetAttribute' => ['numetapa' => 'numetapa']],
            [['dorsal'], 'exist', 'skipOnError' => true, 'targetClass' => Ciclista::class, 'targetAttribute' => ['dorsal' => 'dorsal']],
        ];
    }

    public function attributeLabels()
    {
        return [
            'nompuerto' => 'Puerto',
            'altura' => 'Altura (m)',
            'categoria' => 'Categoría',
            'pendiente' => 'Pendiente (%)',
            'numetapa' => 'Etapa',
            'dorsal' => 'Ganador',
        ];
    }

    /** Etapa en la que está el puerto. */
    public function getEtapa()
    {
        return $this->hasOne(Etapa::class, ['numetapa' => 'numetapa']);
    }

    /** Ciclista que ganó el puerto. */
    public function getCiclista()
    {
        return $this->hasOne(Ciclista::class, ['dorsal' => 'dorsal']);
    }
}
