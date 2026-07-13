    const MonedasModulo = (() => {
        'use strict';
              /** @type {Object} Estado local del módulo */
                const state = {
                    tabla: null,
                    filtroActual: "1" // Default: Activos (1)
                };
            /**
             * Obtiene un elemento del DOM.
             * @param {string} s - Selector CSS
             * @returns {HTMLElement|null}
             */
            const _el = (s) => document.querySelector(s);

            /**
             * Obtiene el valor de un input.
             * @param {string} s - Selector CSS
             * @returns {string}
             */
            const _val = (s) => _el(s)?.value || "";

            /**
             * Establece el valor de un input.
             * @param {string} s - Selector CSS
             * @param {string} v - Valor a establecer
             */
            const _setVal = (s, v) => { const el = _el(s); if(el) el.value = v; };

            /**
             * Inyecta HTML en un elemento.
             * @param {string} s - Selector CSS
             * @param {string} v - HTML a inyectar
             */
            const _html = (s, v) => { const el = _el(s); if(el) el.innerHTML = v; };

            /**
             * Defensivo contra la posible ausencia de truncarTexto global
             * @param {string} str - Cadena original
             * @param {number} limit - Límite de caracteres
             * @returns {string} Cadena truncada
             */
            const truncText = (str, limit) => {
                if (typeof truncarTexto === 'function') {
                    return truncarTexto(str, limit);
                }
                return str.length > limit ? str.substring(0, limit) + '...' : str;
            };
        
            /**
             * Inicializa DataTables con configuración regional y de ordenamiento.
             * @param {string} selector - Selector CSS de la tabla
             * @returns {Object} Instancia de DataTables
             */
            const initDataTable = (selector) => {
                return $(selector).DataTable({
                    destroy: true,
                    responsive: true,
                    pageLength: 25,
                    language: typeof getSpanishLanguageSettings === 'function' ? getSpanishLanguageSettings() : {},
                    columnDefs: [{ targets: "no-sort", orderable: false }],
                    order: [[0, "desc"]]
                });
            };

          /**
          * Carga la tabla de bancos usando ApiClient.
          * @param {string} estadoFiltro Estado opcional a filtrar (1=Activo, 0=Inactivo, ""=Todos). Default: "1".
          */
          const cargaMonedas = async (estadoFiltro = "1") => {
                    // ID del DOM original respetado, deshabilitamos autoWidth para respetar los anchos del HTML
                state.tabla = initDataTable("#tablaDetalle", { autoWidth: false });
                
                try {
                    const respuesta = await ApiClient.get("monedas");
                    console.log(respuesta);
                    if (!respuesta || !respuesta.detalle) return;
                    console.log(respuesta);
                    state.tabla.clear();
                    
                    Object.values(respuesta.detalle).forEach(item => {
                        // Determinar estado con badge (Componente Centralizado)
                        const statusBadge = UI.StatusBadge(item.estado);

                        // Botones de acción declarativos (Controlados por permisos)
                        let btnAcciones = "";
                        btnAcciones += UI.ActionButton({ 
                            id: item.id, action: "view", onClick: "btnVerBancos", label: "VER",
                            showIf: (typeof auxDspLeer !== 'undefined' && auxDspLeer == "1") || (typeof auxPermLeer !== 'undefined' && auxPermLeer == 1)
                        });
                        btnAcciones += UI.ActionButton({ 
                            id: item.id, action: "edit", onClick: "btnActBancos", label: "EDITAR",
                            showIf: (typeof auxDspActualizar !== 'undefined' && auxDspActualizar == "1") || (typeof auxPermActualizar !== 'undefined' && auxPermActualizar == 1)
                        });

                        state.tabla.row.add([
                            item.id,
                            item.nombre,
                            statusBadge,
                            item.fecha || "",
                            btnAcciones
                        ]);
                    });
                    
                    state.tabla.columns.adjust().draw(false);
                    feather.replace();
                } catch (error) {
                    logger.error("Error cargando paises", error);
                }
            };
          
         const actualizarBotonesFiltro = (estado) => {
            $(".btn-group .btn").removeClass("active");
            if (estado === "1") {
                $("#btnFiltroActivos").addClass("active");
            } else if (estado === "0") {
                $("#btnFiltroInactivos").addClass("active");
            } else {
                $("#btnFiltroTodos").addClass("active");
            }
         };
        
         const filtrarPorEstado = (estado) => {
            cargaMonedas(estado);
         };
         
         const init = () => {
                logger.info("Módulo Monedas V2 inicializado.");
            };

            document.addEventListener("DOMContentLoaded", init);

            /**
             * Exposición de la API Pública (Patrón Bridge)
             */
            return {
                cargaMonedas,
                filtrarPorEstado
               // grabarNuevoBancos,
               // btnNuevoBancos,
               // btnActBancos,
               // btnVerBancos,
               // cargaBancosUpd,
               // grabarActBancos,
               // btnEliBancos
    };
    })();

/**
 * Vinculación global de las funciones expuestas por el módulo.
 */
Object.keys(MonedasModulo).forEach(fn => {
    window[fn] = MonedasModulo[fn];
});
