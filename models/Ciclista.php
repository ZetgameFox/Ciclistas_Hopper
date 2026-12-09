<?php

namespace app\models;

use yii\db\ActiveRecord;

/**
 * Modelo de la tabla "ciclista" (generado con Gii y revisado).
 *
 * @property int $dorsal
 * @property string $nombre
 * @property int|null $edad
 * @property string $nomequipo
 *
 * @property Equipo $equipo
 * @property Etapa[] $etapas     Etapas que ha ganado
 * @property Puerto[] $puertos   Puertos que ha ganado
 * @property Lleva[] $llevas     Maillots que ha llevado (uno por etapa y maillot)
 */
class Ciclista extends ActiveRecord
{
    public static function tableName()
    {
        return 'ciclista';
    }

    public function rules()
    {
        return [
            [['dorsal', 'nombre', 'nomequipo'], 'required'],
            [['dorsal', 'edad'], 'integer'],
            [['dorsal'], 'integer', 'min' => 1],
            [['edad'], 'integer', 'min' => 16, 'max' => 60],
            [['nombre'], 'string', 'max' => 30],
            [['nomequipo'], 'string', 'max' => 25],
            [['dorsal'], 'unique'],
            [['nomequipo'], 'exist', 'skipOnError' => true, 'targetClass' => Equipo::class, 'targetAttribute' => ['nomequipo' => 'nomequipo']],
        ];
    }

    public function attributeLabels()
    {
        return [
            'dorsal' => 'Dorsal',
            'nombre' => 'Nombre',
            'edad' => 'Edad',
            'nomequipo' => 'Equipo',
        ];
    }

    /** Equipo al que pertenece. */
    public function getEquipo()
    {
        return $this->hasOne(Equipo::class, ['nomequipo' => 'nomequipo']);
    }

    /** Etapas ganadas (etapa.dorsal es el ganador). */
    public function getEtapas()
    {
        return $this->hasMany(Etapa::class, ['dorsal' => 'dorsal']);
    }

    /** Puertos ganados (puerto.dorsal es quien lo coronó primero). */
    public function getPuertos()
    {
        return $this->hasMany(Puerto::class, ['dorsal' => 'dorsal']);
    }

    /** Filas de "lleva": cada maillot que llevó en cada etapa. */
    public function getLlevas()
    {
        return $this->hasMany(Lleva::class, ['dorsal' => 'dorsal']);
    }
}
