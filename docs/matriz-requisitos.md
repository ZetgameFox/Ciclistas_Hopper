# 2.1 Matriz de requisitos funcionales

La aplicación usa la base de datos `ciclistas` sin modificar su esquema. DAO indica SQL escrito con `createCommand()`; AR indica consultas mediante Active Record. Las vistas presentan resultados y no ejecutan consultas.

| Requisito | Funcionalidad | Mecanismo | Operaciones sobre datos | Controlador y acción | Vista | Modelos |
| --- | --- | --- | --- | --- | --- | --- |
| F01 | Panel del equipo: plantilla, edad y rendimiento | DAO | Selección, reunión, `COUNT`, `AVG`, `MIN`, `MAX`, agrupación y `NOT EXISTS` | `EquipoController::actionPanel()` | `views/equipo/panel.php` | `Equipo`, `Ciclista`, `Etapa`, `Puerto`, `Lleva` |
| F02 | Ranking de equipos | DAO | Reunión de subconsultas agrupadas, `COUNT`, `AVG`, `SUM` y ordenación con lista blanca | `EquipoController::actionRanking()` | `views/equipo/ranking.php` | `Equipo`, `Ciclista`, `Etapa`, `Puerto`, `Lleva` |
| F03 | Comparador de dos equipos | DAO | Selección parametrizada, reuniones agregadas, `COUNT`, `AVG` y `SUM` | `ComparadorController::actionIndex()` | `views/comparador/index.php` | `ComparadorForm`, `Equipo` |
| F04 | Maillots y premios por equipo y por maillot | DAO | Reunión, `COUNT`, `COUNT DISTINCT`, `SUM` y agrupación | `MaillotController::actionIndex()` | `views/maillot/index.php` | `Maillot`, `Lleva`, `Ciclista`, `Equipo` |
| F05 | Buscador de ciclistas por nombre, equipo, edad y victorias | AR | Selección, reunión con equipo, subconsultas, filtros, ordenación y paginación | `CiclistaController::actionIndex()` | `views/ciclista/index.php` | `FiltroCiclistaForm`, `Ciclista`, `Equipo`, `Etapa`, `Puerto` |
| F06 | Ficha del ciclista con etapas, puertos y maillots | AR | Selección por dorsal y carga anticipada de relaciones con `with()` | `CiclistaController::actionView()` | `views/ciclista/view.php` | `Ciclista`, `Equipo`, `Etapa`, `Puerto`, `Lleva`, `Maillot` |
| F07 | Recorrido y detalle de etapa | AR | Selección, ordenación, paginación y carga anticipada de ganador, puertos y maillots | `EtapaController::actionIndex()` y `actionView()` | `views/etapa/index.php` y `view.php` | `Etapa`, `Ciclista`, `Puerto`, `Lleva`, `Maillot` |
| F08 | Puertos por categoría, altura y pendiente | AR | Selección con filtros validados, ordenación, paginación y carga anticipada de ganador | `PuertoController::actionIndex()` | `views/puerto/index.php` | `FiltroPuertoForm`, `Puerto`, `Ciclista` |

## Funciones adicionales

| Función | Mecanismo | Controlador y acción | Vista | Comportamiento |
| --- | --- | --- | --- | --- |
| Simulador de fichajes | AR | `CiclistaController::actionFichaje()` | `views/ciclista/fichaje.php` | Calcula las cifras de origen y destino antes y después de cambiar temporalmente el equipo del ciclista. La transacción se revierte siempre. |
| Gestión de ciclistas | AR | `admin/CiclistaController::actionIndex/Create/Update/Delete()` | `modules/admin/views/ciclista/` | Valida dorsal único, nombre, edad y equipo. Bloquea el borrado si el ciclista tiene etapas, puertos o maillots asociados. |

## Criterios de comprobación para la entrega

- El buscador admite filtros individuales y combinados, y excluye el dorsal de prueba 1000.
- Cada resultado abre su ficha; una URL con dorsal inexistente devuelve 404.
- Los enlaces desde etapas, puertos y el panel del equipo llegan a la misma ficha.
- El simulador muestra cifras antes y después sin cambiar el equipo real del ciclista.
- Un administrador puede crear y editar ciclistas; el borrado de uno con datos asociados queda bloqueado.
