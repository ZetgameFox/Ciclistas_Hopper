# Persona 1 · Base de la aplicación (rama `feature/base-admin`)

Archivos de la base de la aplicación: configuración, modelos, administrador sin tabla,
layout, selector de equipo, portada, login, módulo de gestión y CRUD de `lleva`.

**Identidad visual aplicada:** la app se llama **spokr** (fondo negro, acento lima). Ver el apartado
«Identidad visual (spokr)» al final.

## Qué hay en cada archivo

| Archivo | Para qué sirve |
|---|---|
| `config/db.php` | Conexión a la base `ciclistas` de Wamp |
| `config/web.php` | URL limpias, español, usuario = `Usuario`, módulo `admin`, paginación con Bootstrap |
| `config/params.php` | Nombre de la app, los 5 administradores (usuario y **hash** de la contraseña de cada uno), la contraseña común de los directores, equipos y dorsales excluidos (PDM y 1000) |
| `models/Ciclista.php`, `Equipo.php`, `Etapa.php`, `Puerto.php`, `Maillot.php`, `Lleva.php` | Modelos de las 6 tablas con reglas y relaciones |
| `models/Usuario.php` | Quien inicia sesión (implementa `IdentityInterface`): administradores de `params.php` y directores de la tabla `equipo` (Active Record) |
| `models/LoginForm.php` | Formulario de acceso |
| `models/SeleccionEquipoForm.php` | Valida el equipo elegido antes de guardarlo en sesión |
| `assets/AppAsset.php` | CSS y JS que carga el layout (sin el `color-mode.js` de la plantilla) |
| `web/css/site.css` | Estilos propios de spokr: fuentes, paleta y ajustes de Bootstrap en modo oscuro |
| `web/.htaccess` | Necesario para las URL limpias |
| `views/layouts/main.php` | Plantilla común: barra de navegación con menús desplegables, acceso admin, avisos, migas y pie |
| `widgets/SelectorEquipo.php` + `widgets/views/selector.php` | Desplegable de equipos para la página Equipos (la consulta va en la clase, la vista solo pinta) |
| `controllers/SiteController.php` | Portada, `actionSeleccionar`, login, logout y error |
| `views/site/index.php`, `login.php`, `error.php` | Portada, acceso del admin y página de error propia |
| `modules/admin/Module.php` | Módulo de gestión; su `AccessControl` solo deja entrar al admin |
| `modules/admin/controllers/DefaultController.php` + `views/default/index.php` | Portada de la gestión (`/admin`) |
| `modules/admin/controllers/LlevaController.php` + `models/LlevaSearch.php` + `views/lleva/` | CRUD de maillots por etapa (clave compuesta) |

## Cómo meterlo en el proyecto

1. Abre Git Bash en la carpeta del proyecto y crea tu rama:
   ```bash
   git checkout main
   git pull
   git checkout -b feature/base-admin
   ```
2. **Borra estos archivos de la plantilla** (si no, quedan «restos de la plantilla original», que el enunciado penaliza):
   - `models/User.php`, `models/ContactForm.php`
   - `views/site/about.php`, `views/site/contact.php`
   - `views/layouts/_head.php`, `views/layouts/_header.php`, `views/layouts/_footer.php` (si existen)
   - `web/js/color-mode.js` y las imágenes `web/images/yii*.svg`
   - Las pruebas de la plantilla que usan esos archivos: `tests/unit/models/` y `tests/functional/`
3. Copia el contenido del zip encima del proyecto (respetando las carpetas). Si pregunta, **reemplaza**.
4. Revisa `config/db.php`: nombre de la base, usuario y contraseña de tu MySQL.
5. Activa las URL limpias en Wamp: clic izquierdo en el icono verde → **Apache** → **Módulos de Apache** →
   marca **rewrite_module** (Wamp se reinicia solo).
6. Abre `http://localhost/<carpeta-del-proyecto>/web/` y prueba:
   - La portada muestra 21 equipos, 100 ciclistas, 21 etapas, 3.520 km y 14 puertos.
   - Elegir un equipo en la página Equipos: sale el aviso verde y su resumen en la portada.
   - `Acceso admin` → usuario **marcelo** (o persona2…persona5), contraseña **Hopper2026** → aparece el menú desplegable «Gestión».
   - Gestión → Maillots por etapa: listar, filtrar, asignar, editar y borrar.
   - Una URL inventada muestra la página de error propia.
7. Sube la rama y abre el *pull request* a `main`:
   ```bash
   git add -A
   git commit -m "Base de la aplicación: configuración, modelos, layout, login y CRUD de lleva"
   git push -u origin feature/base-admin
   ```

Los enlaces del menú a las pantallas de los demás (Mi equipo, Ranking...) darán «Esta página no existe»
hasta que cada uno suba su parte. Es normal.

**Dos tipos de usuario, un solo login:**

| Quién | Usuario | Contraseña | Qué puede hacer |
|---|---|---|---|
| Director de equipo | Su nombre tal como está en la tabla `equipo` (p. ej. `Miguel Echevarria`) | `Director2026` (común, en `params.php`) | Entra con su equipo ya elegido. **No** ve Gestión (si escribe `/admin` le sale error 403) |
| Administrador | `Marcelo`, `Pablo`, `Pedro`, `Marcos`, `Esteban` | `Hopper2026` (cada uno la suya) | Todo, incluida Gestión |

El director de PDM no puede entrar porque PDM está en `equiposExcluidos` (no tiene ciclistas).

**Contraseñas de los administradores:** hay uno por integrante; cada uno cambia la suya antes de entregar. Genera el hash nuevo con
`php -r "echo password_hash('NuevaClave', PASSWORD_DEFAULT);"` y pégalo en el `hash` de tu usuario, dentro de `administradores` en `config/params.php`.

## Lo que tiene que saber el resto del equipo

- **Nombres de las relaciones** (no son los que pone Gii por defecto, para que se lean mejor):
  - `Ciclista`: `equipo`, `etapas` (ganadas), `puertos` (ganados), `llevas`
  - `Equipo`: `ciclistas`
  - `Etapa`: `ciclista` (el ganador), `puertos`, `llevas`
  - `Puerto`: `etapa`, `ciclista` (el ganador)
  - `Maillot`: `llevas` · `Lleva`: `ciclista`, `etapa`, `maillot`
- **La columna `código` lleva tilde.** Las reglas `unique` y `exist` de Gii y `joinWith('maillot')` fallan con ella.
  Para hacer JOIN con maillot: `->innerJoin('maillot m', 'm.código = l.código')`. `with('maillot')` sí funciona.
  En DAO se puede escribir `código` tal cual en el SQL.
- **Los modelos no se tocan.** Si alguien necesita un cambio, que lo pida a la persona 1.
- **Equipo elegido por el director:** `Yii::$app->session->get('equipo')` (null si no ha elegido).
- **Página Equipos (`equipo/panel`, persona 2):** el menú se llama «Equipos» y el selector de equipo ya no está en la barra:
  va dentro de esta página con `<?= \app\widgets\SelectorEquipo::widget() ?>`. Si no hay equipo en sesión,
  la página no redirige: muestra el selector y un aviso de «elige tu equipo».
- **Excluir datos de prueba:** `Yii::$app->params['dorsalesExcluidos']` (1000) y `Yii::$app->params['equiposExcluidos']` (PDM).
- **Rutas que espera el menú:** `equipo/panel`, `equipo/ranking`, `comparador/index`, `maillot/index`,
  `ciclista/index`, `ciclista/fichaje`, `ciclista/view`, `etapa/index`, `etapa/view`, `puerto/index`,
  y en gestión `admin/ciclista`, `admin/equipo`, `admin/etapa`, `admin/puerto`.
- **CRUD con Gii dentro del módulo:** *Controller Class* `app\modules\admin\controllers\EquipoController`
  y *View Path* `@app/modules/admin/views/equipo`. El acceso ya está protegido por el módulo.
- **Vistas con clases de Bootstrap** (`card`, `row`, `col`, `table table-striped table-hover`, `btn btn-dark`...).
  Así, cuando cambiemos la identidad en `site.css`, todas las pantallas cambian a la vez.
  Para «sin resultados» hay una clase propia: `vacio`.

## Identidad visual (spokr)

Ya está aplicada. Si hay que cambiar algo, solo se tocan estos archivos:

| Qué | Dónde |
|---|---|
| Nombre | `config/params.php` → `appNombre` (y `name` en `config/web.php`) |
| Logo | `views/layouts/_logo.php` (SVG dentro de la página para poder girar la rueda) y copias en `web/img/` |
| Favicon | `web/favicon.svg` y `web/favicon.ico` (los enlaza el layout) |
| Colores | Variables de `:root` al principio de `web/css/site.css` (lima `#E2FF3D` sobre negro `#0A0A0A`) |
| Fuentes | `web/fonts/` (Plus Jakarta Sans y JetBrains Mono, licencia OFL), declaradas con `@font-face` en `site.css` |
| Modo oscuro | `data-bs-theme="dark"` en `views/layouts/main.php`: Bootstrap ya pinta en oscuro |
| Animaciones | `web/js/spokr.js` (JavaScript propio, sin librerías) y la sección 7 de `site.css`. Respetan «reducir movimiento» |
| Páginas a todo el ancho | En la vista: `$this->params['sinContenedor'] = true;` (lo usan la portada y el login) |

**Animaciones automáticas:** los bloques de cada página aparecen al entrar en pantalla, los números enteros
de `.indicador-valor` y `.display-6` cuentan desde 0, y en las tablas del ranking, maillots y panel sale una
barra lima bajo la columna ordenada (o la última numérica). No hay que añadir nada en las vistas.

**Para el resto del equipo:** usad las clases normales de Bootstrap. `btn-dark` / `btn-primary` salen en lima
(acción principal), `btn-outline-secondary` sale con borde (acción secundaria), las tablas y tarjetas ya salen
oscuras. Sobre el lima el texto va siempre en negro.

## Kit de páginas (para que todas se parezcan)

Las pantallas ya no son solo tablas. Si haces una página nueva (por ejemplo, la de ciclistas), usa estas piezas:

| Pieza | Cómo se usa |
|---|---|
| Cabecera de página | `<?= $this->render('//layouts/_cabecera', ['etiqueta' => 'Ciclistas', 'titulo' => $this->title, 'entradilla' => 'Frase corta', 'acciones' => Html::a(...)]) ?>` |
| Fila de cifras | `<section class="fila-cifras"><div class="destacada"><small>Texto</small><strong>21</strong></div>...</section>` (los números cuentan solos al verse) |
| Barras | `Barras::widget(['filas' => $filas, 'etiqueta' => 'nombre', 'valor' => 'victorias', 'url' => fn($f) => [...]])` (`app\widgets\Barras`) |
| Perfil de la vuelta | `$this->render('//layouts/_perfil', ['perfil' => $perfil])` |
| Bloques | `.bloque` + `.bloque-titulo` para cada sección, `.panel-caja` para la caja oscura |
| Chapas | `<span class="chapa">200 km</span>`, `chapa-acento` (lima), `chapa-E`/`chapa-1` (categorías) |
| Filtros | el formulario dentro de `<div class="caja-filtros">` |

Ninguna pieza hace consultas: solo pintan lo que ya manda el controlador. Lo único que se ha tocado de controladores es `EtapaController` (una consulta AR más para el perfil y la etapa anterior/siguiente).

## Lo que queda de tu parte

- Identidad visual: hecha (spokr).
- Documentación: portada, índice, 1.1 (finalidad), 1.2 (público), 1.4 (identidad visual) y montar el PDF final.
