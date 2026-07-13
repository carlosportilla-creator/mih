# Análisis de Viabilidad: Prompt Maestro para API + Cliente

## Fecha
2025-10-11

## Objetivo
Evaluar si el Prompt Maestro v1.0 es adecuado para normalizar **ambos** proyectos:
- `prod-api-v1/` (Backend API)
- `prod-client1/` (Frontend Cliente)

---

## 🏗️ Arquitectura Actual

### Flujo de Comunicación

```
┌─────────────────────────────────────────────────────────────┐
│                      ARQUITECTURA                           │
└─────────────────────────────────────────────────────────────┘

prod-client1 (Frontend)                prod-api-v1 (Backend)
═══════════════════════════            ════════════════════════

┌──────────────────┐                   ┌──────────────────┐
│  Vista (HTML)    │                   │  Controlador     │
│  includes/       │                   │  controlador/    │
│  - bancos.php    │                   │  - Bancos.php    │
└──────┬───────────┘                   └──────┬───────────┘
       │                                      │
       ↓                                      ↓
┌──────────────────┐                   ┌──────────────────┐
│  AJAX Handler    │  ──── HTTP ────→  │  Modelo          │
│  app/ajax/       │   (Guzzle/Trait)  │  modelo/         │
│  - bancos.ajax   │                   │  - bancos.modelo │
└──────────────────┘                   └──────┬───────────┘
                                              │
                                              ↓
                                       ┌──────────────────┐
                                       │  Base de Datos   │
                                       │  (PostgreSQL)    │
                                       └──────────────────┘
```

### Tipos de Código PHP

| Proyecto         | Tipo de Código                    | Conexión BD     | Formato Respuesta |
| ---------------- | --------------------------------- | --------------- | ----------------- |
| **prod-api-v1**  | Backend (Modelos + Controladores) | ✅ Directa (PDO) | JSON              |
| **prod-client1** | Frontend (AJAX + Vistas)          | ❌ Vía API HTTP  | HTML/JSON         |

---

## 🎯 Aplicabilidad del Prompt Maestro

### ✅ prod-api-v1 (Backend API)

**Totalmente aplicable** - Es el caso de uso principal:

| Aspecto              | Aplicabilidad | Comentario                                       |
| -------------------- | ------------- | ------------------------------------------------ |
| Modelos PHP          | ✅ 100%        | Código PDO, SQL queries, fetchAll()              |
| Controladores        | ✅ 100%        | Lógica de negocio, JSON responses                |
| Errores críticos PDO | ✅ 100%        | `close()` → `closeCursor()`, código inalcanzable |
| Optimizaciones SQL   | ✅ 100%        | `lastInsertId()`, `fechamodificacion`            |
| Orden CRUD           | ✅ 100%        | Reordenamiento de métodos                        |
| DocBlocks PSR-5      | ✅ 100%        | Documentación de métodos públicos                |
| PSR-12               | ✅ 100%        | `public static`, espaciado                       |

**Ejemplo de Aplicación:**
```php
// ANTES (prod-api-v1/modelo/bancos.modelo.php)
static public function index($tabla){
    $stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla");
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_CLASS);
    $stmt->close();  // ❌ Código inalcanzable
}

// DESPUÉS (con Prompt Maestro)
/**
 * Lista todos los registros activos
 *
 * @param string $tabla Nombre de la tabla
 * @return array Array de objetos con los registros
 * @api
 */
public static function index($tabla){
    $stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla ORDER BY nombre ASC");
    $stmt->execute();
    $result = $stmt->fetchAll(PDO::FETCH_CLASS);
    $stmt->closeCursor();
    $stmt = null;
    return $result;
}
```

---

### ⚠️ prod-client1 (Frontend Cliente)

**Aplicabilidad parcial** - Requiere adaptaciones:

| Aspecto                   | Aplicabilidad | Comentario                              |
| ------------------------- | ------------- | --------------------------------------- |
| AJAX Handlers (app/ajax/) | ⚠️ 70%         | Código PHP pero SIN conexión BD directa |
| Vistas (includes/)        | ❌ 30%         | Mayormente HTML con PHP mínimo          |
| Errores críticos PDO      | ❌ 0%          | No usa PDO (consume API HTTP)           |
| Optimizaciones SQL        | ❌ 0%          | No escribe SQL (delega a API)           |
| Orden CRUD                | ✅ 80%         | Métodos AJAX siguen patrón similar      |
| DocBlocks PSR-5           | ✅ 100%        | Métodos públicos documentables          |
| PSR-12                    | ✅ 100%        | Formato aplicable                       |
| Validaciones HTTP         | ⚠️ 50%         | Valida antes de llamar API              |

**Ejemplo de Código Cliente (NO aplicable directamente):**
```php
// prod-client1/app/ajax/bancos.ajax.php
class AjaxBancos {
    use HttpRequestHandlerTrait;
    
    // ❌ NO usa PDO, solo llama API
    public function obtbancos(){
        echo $this->makeHttpRequest('GET', "bancos");
    }
    
    // ❌ NO escribe SQL, solo prepara parámetros
    public function nuevobancos(){
        $arreglo = array();
        $arreglo[0][0] = "nombre";
        $arreglo[0][1] = $_POST["nombre"];
        echo $this->makeHttpRequest('POST', "bancos", $arreglo);
    }
}
```

---

## 🔍 Análisis de Compatibilidad

### Restricciones Críticas del Prompt Maestro

| Restricción                        | prod-api-v1 | prod-client1     | Conflicto            |
| ---------------------------------- | ----------- | ---------------- | -------------------- |
| No cambiar valores de retorno      | ✅ Aplica    | ✅ Aplica         | ❌ No                 |
| Mantener estructura JSON           | ✅ Crítico   | ⚠️ Depende de API | ❌ No                 |
| No modificar `echo`, `json_encode` | ✅ Crítico   | ⚠️ Solo `echo`    | ❌ No                 |
| PDO `closeCursor()`                | ✅ Crítico   | ❌ N/A            | ⚠️ Regla no aplicable |
| SQL `lastInsertId()`               | ✅ Crítico   | ❌ N/A            | ⚠️ Regla no aplicable |

---

## 📝 Recomendación

### ✅ **SÍ** aplicar Prompt Maestro a:

1. **prod-api-v1/** (100% compatible)
   - `modelo/` (PRIORIDAD ALTA)
   - `controlador/` (PRIORIDAD ALTA)
   - Todas las reglas del Prompt Maestro aplican

2. **prod-client1/app/ajax/** (70% compatible - CON ADAPTACIONES)
   - ✅ DocBlocks PSR-5
   - ✅ Formato PSR-12
   - ✅ Orden CRUD en métodos AJAX
   - ✅ Validaciones de entrada
   - ❌ **EXCLUIR** reglas de PDO y SQL (no aplican)

### ❌ **NO** aplicar Prompt Maestro a:

1. **prod-client1/includes/** (30% compatible)
   - Archivos mayormente HTML
   - PHP mínimo (loops, condicionales)
   - Mejor aplicar linter HTML/CSS

2. **prod-client1/vista/** (vistas puras)
   - Templates HTML
   - No requieren refactorización PHP

---

## 🛠️ Estrategia Propuesta

### Fase 1: API Backend (AHORA)

```bash
# Aplicar Prompt Maestro v1.0 completo
python main_project.py examples/prod-api-v1 --single-report
```

**Resultado esperado:**
- Modelos normalizados (PDO, SQL, CRUD)
- Controladores documentados
- JSON responses preservadas
- Compatibilidad 100% con cliente

### Fase 2: Cliente AJAX (DESPUÉS)

Crear **Prompt Maestro v1.1 - Edición Cliente** con:
- ✅ DocBlocks PSR-5
- ✅ Formato PSR-12
- ✅ Orden CRUD adaptado
- ✅ Validaciones de entrada HTTP
- ❌ **EXCLUIR** reglas PDO/SQL

```python
# Configuración especial para cliente
EXCLUDE_RULES = [
    'rule_pdo_close',
    'rule_sql_optimize'
]
```

### Fase 3: Validación Integrada

Probar flujo completo:
```
Vista → AJAX → API → Modelo → BD
```

---

## ⚙️ Configuración de PHPMaestro

### Opción A: Dos Configuraciones Separadas

```python
# config_api.py
RULES = [
    'rule_pdo_close',       # ✅
    'rule_sql_optimize',    # ✅
    'rule_psr12_format',    # ✅
    'rule_crud_order',      # ✅
    'rule_docblocks',       # ✅
    'rule_code_formatter',  # ✅
]

# config_cliente.py
RULES = [
    'rule_psr12_format',    # ✅
    'rule_crud_order',      # ✅ (adaptado)
    'rule_docblocks',       # ✅
    'rule_code_formatter',  # ✅
    # NO incluir reglas PDO/SQL
]
```

### Opción B: Detección Automática

```python
# En main_project.py
def detect_project_type(file_path):
    """Detecta si es Backend o Frontend"""
    code = read_file(file_path)
    
    # Backend: usa PDO directamente
    if 'PDO::' in code or '->prepare(' in code:
        return 'backend'
    
    # Frontend: usa HTTP requests
    if 'makeHttpRequest' in code or 'guzzle' in code.lower():
        return 'frontend'
    
    return 'unknown'

# Aplicar reglas según tipo
if project_type == 'backend':
    apply_all_rules()
elif project_type == 'frontend':
    apply_rules_except(['pdo_close', 'sql_optimize'])
```

---

## 🎯 Conclusión

### Respuesta a tu pregunta:

> ¿Es correcto usar el Prompt Maestro para normalizar ambos proyectos?

**Respuesta:** 

✅ **SÍ para prod-api-v1** (Backend)
- 100% compatible
- Todas las reglas aplican
- Beneficio inmediato

⚠️ **SÍ PERO ADAPTADO para prod-client1/app/ajax/** (Frontend AJAX)
- 70% compatible
- Excluir reglas PDO/SQL
- Requiere configuración personalizada

❌ **NO para prod-client1/includes/** (Vistas)
- Solo 30% compatible
- Código mayormente HTML
- No justifica el esfuerzo

### Recomendación Final:

1. **Ejecutar AHORA** sobre `prod-api-v1/` completo ✅
2. **Crear variante** Prompt Maestro v1.1 para `prod-client1/app/ajax/` ⚠️
3. **Excluir** `prod-client1/includes/` y `prod-client1/vista/` ❌

---

## 📊 Impacto Estimado

| Proyecto                 | Archivos | Aplicabilidad | Cambios Esperados | Prioridad |
| ------------------------ | -------- | ------------- | ----------------- | --------- |
| prod-api-v1/modelo/      | ~80      | 100%          | ~15,000           | 🔴 ALTA    |
| prod-api-v1/controlador/ | ~80      | 100%          | ~8,000            | 🔴 ALTA    |
| prod-client1/app/ajax/   | ~60      | 70%           | ~4,000            | 🟡 MEDIA   |
| prod-client1/includes/   | ~200     | 30%           | ~2,000            | 🟢 BAJA    |

**Total estimado:** ~29,000 cambios si se aplica a todo (no recomendado)  
**Recomendado:** ~23,000 cambios (API + AJAX adaptado)

---

**Generado por:** PHPMaestro v1.0.0  
**Fecha:** 2025-10-11

