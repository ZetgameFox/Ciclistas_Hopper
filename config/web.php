<?php

$params = require __DIR__ . '/params.php';
$db = require __DIR__ . '/db.php';

$config = [
    'id' => 'proyecto-ciclistas',
    'name' => 'spokr',
    'language' => 'es-ES',
    'sourceLanguage' => 'es-ES',
    'timeZone' => 'Europe/Madrid',
    'basePath' => dirname(__DIR__),
    'bootstrap' => ['log'],
    'aliases' => [
        '@bower' => '@vendor/bower-asset',
        '@npm'   => '@vendor/npm-asset',
    ],
    'container' => [
        'definitions' => [
            // Paginación con el estilo de Bootstrap 5 en todos los GridView y ListView
            \yii\widgets\LinkPager::class => \yii\bootstrap5\LinkPager::class,
        ],
    ],
    // Módulo de gestión (solo administrador). Cada persona añade aquí sus controladores CRUD.
    'modules' => [
        'admin' => [
            'class' => \app\modules\admin\Module::class,
        ],
    ],
    'components' => [
        'request' => [
            'cookieValidationKey' => 'bf93fd805dd5c980c621e6cdf8734407',
        ],
        'cache' => [
            'class' => \yii\caching\FileCache::class,
        ],
        'user' => [
            // El administrador no está en una tabla: lo busca la clase Administrador en params.php
            'identityClass' => \app\models\Administrador::class,
            'enableAutoLogin' => false,
            'loginUrl' => ['site/login'],
        ],
        'assetManager' => [
            // Añade ?v=fecha a los CSS/JS: al cambiar site.css el navegador descarga el nuevo
            'appendTimestamp' => true,
        ],
        'errorHandler' => [
            'errorAction' => 'site/error',
        ],
        'formatter' => [
            'thousandSeparator' => '.',
            'decimalSeparator' => ',',
            'nullDisplay' => '—',
        ],
        'log' => [
            'traceLevel' => YII_DEBUG ? 3 : 0,
            'targets' => [
                [
                    'class' => \yii\log\FileTarget::class,
                    'levels' => ['error', 'warning'],
                ],
            ],
        ],
        'db' => $db,
        'urlManager' => [
            // URL limpias: /ranking en vez de index.php?r=equipo/ranking
            'enablePrettyUrl' => true,
            'showScriptName' => false,
            'rules' => [
                '' => 'site/index',
                'login' => 'site/login',
                'logout' => 'site/logout',
                'panel' => 'equipo/panel',
                'ranking' => 'equipo/ranking',
                'ciclista/<id:\d+>' => 'ciclista/view',
                'etapa/<id:\d+>' => 'etapa/view',
            ],
        ],
    ],
    'params' => $params,
];

if (YII_ENV_DEV) {
    $config['bootstrap'][] = 'debug';
    $config['modules']['debug'] = [
        'class' => \yii\debug\Module::class,
    ];

    $config['bootstrap'][] = 'gii';
    $config['modules']['gii'] = [
        'class' => \yii\gii\Module::class,
    ];
}

return $config;
