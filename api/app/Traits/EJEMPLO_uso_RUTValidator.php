<?php

/**
 * EJEMPLO DE USO DEL TRAIT RUTValidator
 *
 * Este archivo muestra cómo implementar el Trait RUTValidator en otros modelos
 * que necesiten validación de RUT chileno.
 */

// Ejemplo 1: Implementación en ModeloProveedores
class ModeloProveedoresEjemplo
{
  use RUTValidator; // Incluir el Trait

  /*=============================================
    CREAR PROVEEDOR CON VALIDACIÓN DE RUT
    =============================================*/

  static public function create($tabla, $datos)
  {
    // Procesar RUT usando el Trait (validación + formateo + unicidad)
    $procesamientoRUT = self::procesarRUT($datos["rut"], $tabla);

    if (!$procesamientoRUT['exito']) {
      $json = array(
        "status" => self::obtenerCodigoErrorRUT($procesamientoRUT['error']),
        "detalle" => $procesamientoRUT['error']
      );
      echo json_encode($json, true);
      return;
    }

    // Continuar con la inserción usando el RUT formateado
    $stmt = Conexion::conectar()->prepare("INSERT INTO $tabla(nombre,rut,email,usuario,estado)
                                              VALUES (:nombre, :rut, :email, :usuario, 1)");

    $stmt->bindParam(":nombre", $datos["nombre"], PDO::PARAM_STR);
    $stmt->bindParam(":rut", $procesamientoRUT['rut_formateado'], PDO::PARAM_STR);
    $stmt->bindParam(":email", $datos["email"], PDO::PARAM_STR);
    $stmt->bindParam(":usuario", $datos["usuario"], PDO::PARAM_INT);

    if ($stmt->execute()) {
      return "ok";
    } else {
      $json = array(
        "status" => 500,
        "detalle" => "Error al crear proveedor"
      );
      echo json_encode($json, true);
      return;
    }
  }

  /*=============================================
    ACTUALIZAR PROVEEDOR CON VALIDACIÓN DE RUT
    =============================================*/

  static public function update($tabla, $datos)
  {
    // Procesar RUT solo si se está actualizando
    if (isset($datos["rut"])) {
      $procesamientoRUT = self::procesarRUT($datos["rut"], $tabla, $datos["id"]);

      if (!$procesamientoRUT['exito']) {
        $json = array(
          "status" => self::obtenerCodigoErrorRUT($procesamientoRUT['error']),
          "detalle" => $procesamientoRUT['error']
        );
        echo json_encode($json, true);
        return;
      }

      // Actualizar el RUT con el valor formateado
      $datos["rut"] = $procesamientoRUT['rut_formateado'];
    }

    // Continuar con la actualización
    $stmt = Conexion::conectar()->prepare("UPDATE $tabla
                                              SET nombre = :nombre,
                                                  rut = :rut,
                                                  email = :email
                                              WHERE id = :id");

    $stmt->bindParam(":nombre", $datos["nombre"], PDO::PARAM_STR);
    $stmt->bindParam(":rut", $datos["rut"], PDO::PARAM_STR);
    $stmt->bindParam(":email", $datos["email"], PDO::PARAM_STR);
    $stmt->bindParam(":id", $datos["id"], PDO::PARAM_INT);

    if ($stmt->execute()) {
      return "ok";
    } else {
      $json = array(
        "status" => 500,
        "detalle" => "Error al actualizar proveedor"
      );
      echo json_encode($json, true);
      return;
    }
  }
}

// Ejemplo 2: Uso individual de métodos del Trait
class EjemploUsoIndividual
{
  use RUTValidator;

  public function ejemploValidaciones()
  {
    $rut = "12345678-9";

    // 1. Validar solo formato y dígito verificador
    if ($this->validarRUTChileno($rut)) {
      echo "RUT válido\n";
    }

    // 2. Formatear RUT
    $rutFormateado = $this->formatearRUT($rut);
    echo "RUT formateado: " . $rutFormateado . "\n"; // Output: 12.345.678-9

    // 3. Verificar unicidad
    if ($this->verificarRUTUnico($rut, "clientes")) {
      echo "RUT único\n";
    }

    // 4. Validación completa
    $validacion = $this->validarRUTCompleto($rut, "clientes");
    if ($validacion['valido']) {
      echo "RUT completamente válido\n";
    } else {
      echo "Error: " . $validacion['mensaje'] . "\n";
    }

    // 5. Procesamiento completo (recomendado para CRUD)
    $procesamiento = $this->procesarRUT($rut, "clientes");
    if ($procesamiento['exito']) {
      echo "RUT procesado: " . $procesamiento['rut_formateado'] . "\n";
    } else {
      echo "Error: " . $procesamiento['error'] . "\n";
    }
  }
}

// Ejemplo 3: Implementación en ModeloUsuarios
class ModeloUsuariosEjemplo
{
  use RUTValidator;

  static public function create($tabla, $datos)
  {
    // Validación básica de RUT si se proporciona
    if (!empty($datos["rut"])) {
      if (!$this->validarRUTChileno($datos["rut"])) {
        $json = array(
          "status" => 400,
          "detalle" => "RUT inválido"
        );
        echo json_encode($json, true);
        return;
      }

      // Formatear RUT
      $datos["rut"] = $this->formatearRUT($datos["rut"]);
    }

    // Continuar con la lógica de creación...
  }
}

/**
 * INSTRUCCIONES DE IMPLEMENTACIÓN:
 *
 * 1. Incluir el Trait en la clase:
 *    use RUTValidator;
 *
 * 2. Para operaciones CRUD completas, usar:
 *    $procesamientoRUT = self::procesarRUT($rut, $tabla, $idExcluir);
 *
 * 3. Para validaciones específicas, usar métodos individuales:
 *    - validarRUTChileno($rut)
 *    - formatearRUT($rut)
 *    - verificarRUTUnico($rut, $tabla, $idExcluir)
 *
 * 4. Los códigos de error HTTP se obtienen con:
 *    self::obtenerCodigoErrorRUT($mensajeError)
 *
 * 5. El RUT se almacena automáticamente en formato: 12.345.678-9
 */
