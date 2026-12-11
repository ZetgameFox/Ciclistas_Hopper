<?php

namespace app\assets;

use yii\bootstrap5\BootstrapAsset;
use yii\bootstrap5\BootstrapPluginAsset;
use yii\web\AssetBundle;
use yii\web\YiiAsset;

/**
 * Archivos CSS y JS que carga el layout en todas las páginas.
 *
 * Se ha quitado js/color-mode.js de la plantilla: activaba el modo oscuro
 * de Bootstrap si el sistema estaba en oscuro y rompía nuestra paleta.
 * Las fuentes (Plus Jakarta Sans y JetBrains Mono) están en web/fonts y se cargan desde site.css.
 */
class AppAsset extends AssetBundle
{
    public $basePath = '@webroot';
    public $baseUrl = '@web';
    public $css = [
        'css/site.css',
    ];
    // Animaciones e interacción propias (JavaScript sin librerías)
    public $js = [
        'js/spokr.js',
    ];
    public $depends = [
        YiiAsset::class,
        BootstrapAsset::class,
        BootstrapPluginAsset::class,   // JS de Bootstrap: menú plegable en móvil, avisos que se cierran
    ];
}
