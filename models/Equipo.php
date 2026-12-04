<?php

namespace app\models;

use yii\db\ActiveRecord;

/**
 * Modelo de la tabla "equipo" (generado con Gii y revisado).
 *
 * @property string $nomequipo
 * @property string|null $director
 *
 * @property Ciclista[] $ciclistas
 */
class Equipo extends ActiveRecord
{
    public static function tableName()
    {
        return 'equipo';
    }

    public function rules()
    {
        return [
            [['nomequipo'], 'required'],
            [['nomequipo'], 'string', 'max' => 25],
            [['director'], 'string', 'max' => 30],
            [['nomequipo'], 'unique'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'nomequipo' => 'Equipo',
            'director' => 'Director',
        ];
    }

    /** Ciclistas del equipo. */
    public function getCiclistas()
    {
        return $this->hasMany(Ciclista::class, ['nomequipo' => 'nomequipo']);
    }
}
