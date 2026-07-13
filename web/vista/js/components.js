/**
 * UI Components V2
 * Centraliza la creación de componentes visuales en Vanilla JS.
 * Aplica reglas de rendimiento de Vercel/React (sin data-feather en DataTables)
 * y centraliza la semántica de diseño y permisos.
 */
const UI = {
    /**
     * Diccionario centralizado de estilos según la acción semántica.
     * ESTÁNDAR GLOBAL DEL PROYECTO: Este esquema rige los colores de TODOS los botones en V2,
     * no solo para los generados por ActionButton.
     */
    _theme: {
        edit:   { color: 'blue' },
        delete: { color: 'danger' },
        view:   { color: 'info' },
        add:    { color: 'dark' },
        update: { color: 'success' },
        print:  { color: 'secondary' },
        default: { color: 'transparent-dark' }
    },

    /**
     * Genera un botón de acción semántico con validación de permisos.
     * 
     * @param {Object} props
     * @param {number|string} props.id - ID del registro que recibe la acción
     * @param {string} props.action - Acción semántica (edit, delete, view, etc.)
     * @param {string} props.onClick - Nombre de la función JS global a invocar
     * @param {string} props.label - Texto opcional para mostrar
     * @param {string} props.tooltip - Texto hover opcional
     * @param {boolean} props.showIf - Condición de permiso (si es false, retorna string vacío)
     * @param {string} props.customColor - (Opcional) Fuerza el color (danger, primary, success...)
     */
    ActionButton: ({ id, action, onClick, label = '', tooltip = '', showIf = true, customColor }) => {
        // [UX/Security] Renderizado condicional estilo React. Si no hay permiso, devolvemos NADA.
        if (!showIf) return ''; 

        // Auto-resolución de diseño (Centralización)
        const theme = UI._theme[action] || UI._theme.default;
        const color = customColor || theme.color;
        
        return `<button class="btn btn-${color} btn-xs ms-1" 
                        type="button" 
                        onclick="${onClick}(${id})" 
                        title="${tooltip}">${label}</button>`;
    },

    /**
     * Actualiza el estado activo de un grupo de botones de filtro.
     * 
     * @param {string} groupSelector - Selector del contenedor de botones (ej. ".btn-group").
     * @param {string|number} activeValue - El valor activo actual.
     * @param {Object} valueToSelectorMap - Mapa de valores a selectores de botones (ej. { "1": "#btnFiltroActivos", "0": "#btnFiltroInactivos", "": "#btnFiltroTodos" }).
     */
    UpdateFilterButtons: (groupSelector, activeValue, valueToSelectorMap) => {
        $(groupSelector).find(".btn").removeClass("active");
        const activeBtnSelector = valueToSelectorMap[String(activeValue)];
        if (activeBtnSelector) {
            $(activeBtnSelector).addClass("active");
        }
    },

    /**
     * Genera las etiquetas <option> para un <select>.
     * 
     * @param {Array} data - Arreglo de objetos.
     * @param {string} valueKey - Propiedad del objeto a usar como value (default: 'id').
     * @param {string} labelKey - Propiedad del objeto a usar como texto (default: 'nombre').
     * @param {string} defaultText - Texto de la opción por defecto (default: 'Seleccione').
     * @param {string} defaultValue - Valor de la opción por defecto (default: '0').
     */
    SelectOptions: (data = [], valueKey = 'id', labelKey = 'nombre', defaultText = 'Seleccione', defaultValue = '0') => {
        let html = `<option value="${defaultValue}">${defaultText}</option>`;
        if (Array.isArray(data)) {
            data.forEach(item => {
                html += `<option value="${item[valueKey]}">${item[labelKey]}</option>`;
            });
        }
        return html;
    },

    /**
     * Genera un Badge de estado normalizado.
     * @param {number|string} estado - 1 o 2 (Activo), otro (Inactivo)
     */
    StatusBadge: (estado) => {
        return (estado == "1" || estado == "2")
            ? `<span class="badge bg-success">Activo</span>`
            : `<span class="badge bg-danger">Inactivo</span>`;
    }
};

// Exponer globalmente
window.UI = UI;
