<?php

namespace app\models;

use yii\db\ActiveRecord;

/**
 * Modelo de la tabla "etapa" (generado con Gii y revisado).
 *
 * @property int $numetapa
 * @property int $kms
 * @property string $salida
 * @property string $llegada
 * @property int|null $dorsal   Ganador de la etapa
 *
 * @property Ciclista $ciclista  Ganador
 * @property Puerto[] $puertos
 * @property Lleva[] $llevas
 */
class Etapa extends ActiveRecord
{
    public static function tableName()
    {
        return 'etapa';
    }

    public function rules()
    {
        return [
            [['numetapa', 'kms', 'salida', 'llegada'], 'required'],
            [['numetapa', 'kms', 'dorsal'], 'integer'],
            [['numetapa', 'kms'], 'integer', 'min' => 1],
            [['salida', 'llegada'], 'string', 'max' => 35],
            [['numetapa'], 'unique'],
            [['dorsal'], 'exist', 'skipOnError' => true, 'targetClass' => Ciclista::class, 'targetAttribute' => ['dorsal' => 'dorsal']],
        ];
    }

    public function attributeLabels()
    {
        return [
            'numetapa' => 'Etapa',
            'kms' => 'Kilómetros',
            'salida' => 'Salida',
            'llegada' => 'Llegada',
            'dorsal' => 'Ganador',
        ];
    }

    /** Ciclista que ganó la etapa. */
    public function getCiclista()
    {
        return $this->hasOne(Ciclista::class, ['dorsal' => 'dorsal']);
    }

    /** Puertos de la etapa. */
    public function getPuertos()
    {
        return $this->hasMany(Puerto::class, ['numetapa' => 'numetapa']);
    }

    /** Quién lleva cada maillot al terminar la etapa. */
    public function getLlevas()
    {
        return $this->hasMany(Lleva::class, ['numetapa' => 'numetapa']);
    }
}
