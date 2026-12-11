/* =====================================================================
   spokr · animaciones e interacción (JavaScript sin librerías)
   ---------------------------------------------------------------------
   1. Aparecer al entrar en pantalla  (elementos con data-aparece)
   2. Números que cuentan desde 0     (data-contar y .indicador-valor)
   3. Barras dentro de las tablas     (ranking, maillots, panel)
   4. Cabecera que cambia al bajar
   5. Rueda del logo que gira al cargar la portada
   Si el usuario tiene activado "reducir movimiento" en su sistema,
   no se anima nada: todo aparece directamente en su estado final.
   ===================================================================== */
(function () {
    'use strict';

    // Avisa al CSS de que el script ha arrancado (si no, el CSS lo muestra todo a los 2,5 s)
    document.documentElement.classList.add('anim-listo');

    var reducir = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var hayObservador = 'IntersectionObserver' in window;

    /* Ejecuta la función cuando el elemento entra en pantalla (una sola vez) */
    function alVerse(elementos, funcion, margen) {
        if (!elementos.length) { return; }
        if (reducir || !hayObservador) {
            elementos.forEach(funcion);
            return;
        }
        var observador = new IntersectionObserver(function (entradas) {
            entradas.forEach(function (entrada) {
                if (entrada.isIntersecting) {
                    observador.unobserve(entrada.target);
                    funcion(entrada.target);
                }
            });
        }, { rootMargin: margen || '0px 0px -8% 0px' });
        elementos.forEach(function (el) { observador.observe(el); });
    }

    /* ---------- 1. Aparecer al entrar en pantalla ---------- */
    function prepararApariciones() {
        // En las páginas de todo el equipo: cada bloque directo del contenido
        var bloques = document.querySelectorAll('.contenido > div > *:not(script)');
        bloques.forEach(function (el) {
            if (!el.hasAttribute('data-aparece')) { el.setAttribute('data-aparece', ''); }
        });
        // Hijos que aparecen uno detrás de otro (accesos de la portada, tarjetas)
        document.querySelectorAll('[data-aparece-hijos]').forEach(function (padre) {
            Array.prototype.forEach.call(padre.children, function (hijo, i) {
                hijo.setAttribute('data-aparece', '');
                hijo.style.setProperty('--retardo', (i * 60) + 'ms');
            });
        });
        // Lo que ya está en pantalla al cargar sale escalonado
        var todos = Array.prototype.slice.call(document.querySelectorAll('[data-aparece]'));
        var alto = window.innerHeight;
        var n = 0;
        todos.forEach(function (el) {
            if (!el.style.getPropertyValue('--retardo') && el.getBoundingClientRect().top < alto) {
                el.style.setProperty('--retardo', Math.min(n++ * 70, 560) + 'ms');
            }
        });
        alVerse(todos, function (el) { el.classList.add('visible'); });
    }

    /* ---------- 2. Números que cuentan ---------- */
    // Solo números enteros, con o sin puntos de miles: "21", "3.520", "344.000.000"
    var formatoEntero = /^\d{1,3}(\.\d{3})*$|^\d+$/;

    function contar(el) {
        // Si lleva la unidad en un <span> (por ejemplo "28 años"), solo se
        // anima el número, que es el primer trozo de texto.
        var nodo = el.firstElementChild ? el.firstChild : el;
        if (!nodo || nodo.nodeType === 1 && nodo !== el) { return; }
        var texto = nodo.textContent.trim();
        if (!formatoEntero.test(texto)) { return; }
        var final = parseInt(texto.replace(/\./g, ''), 10);
        if (reducir || final === 0) { return; }
        var duracion = Math.min(1400, 500 + final.toString().length * 120);
        var inicio = null;
        el.style.minWidth = el.offsetWidth + 'px';   // que no baile el ancho
        function paso(t) {
            if (inicio === null) { inicio = t; }
            var p = Math.min((t - inicio) / duracion, 1);
            var suave = 1 - Math.pow(1 - p, 3);       // frena al final
            nodo.textContent = Math.round(final * suave).toLocaleString('es-ES').replace(/\s/g, '.');
            if (p < 1) { requestAnimationFrame(paso); } else { nodo.textContent = texto; }
        }
        nodo.textContent = '0';
        requestAnimationFrame(paso);
    }

    function prepararContadores() {
        var numeros = document.querySelectorAll('[data-contar], .indicador-valor, .display-6, .fila-cifras strong, .podio .cifra, .duelo .valor, .veredicto .marcador span');
        alVerse(Array.prototype.slice.call(numeros), contar, '0px');
    }

    /* ---------- 3. Barras dentro de las tablas ---------- */
    // Pone una barra lima detrás de los números de UNA columna:
    // la columna por la que se ordena (ranking) o, si no, la última numérica.
    function numeroDe(celda) {
        var t = celda.textContent.trim();
        if (!/^\d[\d.]*$/.test(t)) { return null; }
        return parseInt(t.replace(/\./g, ''), 10);
    }

    function barrasEnTabla(tabla) {
        var filas = tabla.querySelectorAll('tbody tr');
        if (filas.length < 2) { return; }
        var cabeceras = tabla.querySelectorAll('thead th');
        var columna = -1;
        cabeceras.forEach(function (th, i) {
            var orden = th.getAttribute('aria-sort');
            if (orden === 'ascending' || orden === 'descending') { columna = i; }
        });
        if (columna === -1) {
            // última columna en la que todas las filas tienen número
            for (var c = cabeceras.length - 1; c > 0 && columna === -1; c--) {
                var todas = Array.prototype.every.call(filas, function (tr) {
                    var celda = tr.children[c];
                    return celda && (numeroDe(celda) !== null || /^sin /.test(celda.textContent.trim()));
                });
                if (todas) { columna = c; }
            }
        }
        if (columna < 1) { return; }
        var valores = Array.prototype.map.call(filas, function (tr) {
            var celda = tr.children[columna];
            return celda ? (numeroDe(celda) || 0) : 0;
        });
        var max = Math.max.apply(null, valores);
        if (!max) { return; }
        Array.prototype.forEach.call(filas, function (tr, i) {
            var celda = tr.children[columna];
            celda.classList.add('con-barra');
            celda.style.setProperty('--valor', (valores[i] / max * 100).toFixed(1) + '%');
            celda.style.setProperty('--retardo', (i * 30) + 'ms');
        });
        alVerse([tabla], function (t) { t.classList.add('barras-visibles'); });
    }

    function prepararBarras() {
        // Barras del kit (widget Barras): crecen al verse
        alVerse(Array.prototype.slice.call(document.querySelectorAll('.barras, .alturas')), function (el) {
            el.classList.add('visible');
        });
        document.querySelectorAll('.equipo-ranking table, .maillots table, .equipo-panel table')
            .forEach(barrasEnTabla);
    }

    /* ---------- 4. Cabecera que cambia al bajar ---------- */
    function prepararCabecera() {
        var cabecera = document.querySelector('.cabecera-fija');
        if (!cabecera) { return; }
        var actualizar = function () {
            cabecera.classList.toggle('bajada', window.scrollY > 8);
        };
        actualizar();
        window.addEventListener('scroll', actualizar, { passive: true });
    }

    /* ---------- 5. Rueda del logo al cargar la portada ---------- */
    function prepararRueda() {
        if (reducir || !document.body.classList.contains('es-portada')) { return; }
        var logo = document.querySelector('.cabecera .logo-spokr');
        if (logo) { logo.classList.add('arranca'); }
    }

    document.addEventListener('DOMContentLoaded', function () {
        prepararApariciones();
        prepararContadores();
        prepararBarras();
        prepararCabecera();
        prepararRueda();
    });
}());
