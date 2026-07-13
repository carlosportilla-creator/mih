<?php

namespace App\Traits;

trait ImpoStorageTrait
{
    /**
     * Sube un archivo estandarizado para el módulo de importación.
     * 
     * @param array $file El array $_FILES['input_name']
     * @param int|string $impo_expediente_id El ID del expediente
     * @param string $subcarpeta Subcarpeta de destino (ej: 'fondos', 'pagos', 'comercial')
     * @param string $prefijo Prefijo del archivo final (ej: 'fondo', 'doc')
     * @return string|false La ruta relativa del archivo guardado, o false si falla.
     */
    public function procesarArchivoImportacion($file, $impo_expediente_id, $subcarpeta, $prefijo = 'doc')
    {
        if (!isset($file) || $file["error"] != UPLOAD_ERR_OK) {
            return false;
        }

        // Obtener código de agente
        $agente_codigo = $this->obtenerCodigoAgentePorExpediente($impo_expediente_id);
        
        // Estandarizar ruta
        $dir = "archives/impo/{$agente_codigo}/{$impo_expediente_id}/{$subcarpeta}/";
        if (!file_exists($dir)) {
            mkdir($dir, 0777, true);
        }

        // Resolver extensión con validación segura (Magic Bytes)
        $ext = pathinfo($file["name"], PATHINFO_EXTENSION);
        if (empty($ext) || $ext === 'tmp') {
            $imageInfo = @getimagesize($file["tmp_name"]);
            if ($imageInfo !== false) {
                $mime = $imageInfo['mime'];
                $map = [
                    'image/jpeg' => 'jpg',
                    'image/png'  => 'png',
                    'image/gif'  => 'gif',
                ];
                $ext = isset($map[$mime]) ? $map[$mime] : "pdf";
            } else {
                $handle = fopen($file["tmp_name"], "r");
                $header = fread($handle, 4);
                fclose($handle);
                $ext = ($header === "%PDF") ? "pdf" : "pdf";
            }
        }

        $filename = "{$prefijo}_" . uniqid() . "." . $ext;
        $destino = $dir . $filename;

        if (move_uploaded_file($file["tmp_name"], $destino)) {
            return $destino;
        }

        return false;
    }

    /**
     * Obtiene el código del agente asociado al expediente
     */
    private function obtenerCodigoAgentePorExpediente($impo_expediente_id)
    {
        try {
            // Evitar problemas si no se provee Conexion, usando la global
            $stmt = \Conexion::conectar()->prepare("
                SELECT a.codigoagente 
                FROM impo_expediente e
                INNER JOIN usuarios u ON e.usuario_creacion = u.id
                INNER JOIN agentes a ON a.usuario = u.id
                WHERE e.id = :id
                LIMIT 1
            ");
            $stmt->bindParam(":id", $impo_expediente_id, \PDO::PARAM_INT);
            $stmt->execute();
            $resultado = $stmt->fetch(\PDO::FETCH_ASSOC);

            $stmt->closeCursor();
            $stmt = null;

            return $resultado ? $resultado["codigoagente"] : "DEFAULT";
        } catch (\PDOException $e) {
            return "DEFAULT";
        }
    }
}
