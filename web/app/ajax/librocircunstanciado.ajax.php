<?php
session_start();

require_once "../Controllers/guzzlecontroladorajax.php";
require_once "../Traits/HttpRequestHandlerTrait.php";

class AjaxLibroCircunstanciado
{

    use HttpRequestHandlerTrait;

    /**
     * Obtiene el Libro Circunstanciado con filtros avanzados
     * Parámetros opcionales: fecha_inicio, fecha_fin, estado, despachador, cliente, orden, limite, offset
     */
    public function obtlibrocircunstanciado()
    {
        // Construir query string con todos los parámetros disponibles
        $params = [];

        if (!empty($_POST['fecha_inicio'])) {
            $params[] = 'fecha_inicio=' . urlencode($_POST['fecha_inicio']);
        }
        if (!empty($_POST['fecha_fin'])) {
            $params[] = 'fecha_fin=' . urlencode($_POST['fecha_fin']);
        }

        // Estados actualizados: DISPONIBLE, AT, LEG, INSTRUCTIVO_SIN_ENCABEZADO, INSTRUCTIVO_NO_EXISTE, SIN_DUS, ANULADO
        $estadosPermitidos = ['DISPONIBLE', 'AT', 'LEG', 'INSTRUCTIVO_SIN_ENCABEZADO', 'INSTRUCTIVO_NO_EXISTE', 'SIN_DUS', 'ANULADO'];
        if (!empty($_POST['estado']) && in_array($_POST['estado'], $estadosPermitidos)) {
            $params[] = 'estado=' . urlencode($_POST['estado']);
        }

        if (!empty($_POST['despachador'])) {
            $params[] = 'despachador=' . urlencode($_POST['despachador']);
        }
        if (!empty($_POST['cliente'])) {
            $params[] = 'cliente=' . urlencode($_POST['cliente']);
        }

        // Orden actualizado: fecha, cliente, estado, agente (NUEVO)
        $ordenesPermitidos = ['fecha', 'cliente', 'estado', 'agente'];
        if (!empty($_POST['orden']) && in_array($_POST['orden'], $ordenesPermitidos)) {
            $params[] = 'orden=' . urlencode($_POST['orden']);
        }

        if (!empty($_POST['limite']) && is_numeric($_POST['limite'])) {
            $params[] = 'limite=' . urlencode($_POST['limite']);
        }
        if (!empty($_POST['offset']) && is_numeric($_POST['offset'])) {
            $params[] = 'offset=' . urlencode($_POST['offset']);
        }

        $queryString = !empty($params) ? '?' . implode('&', $params) : '';

        try {
            echo $this->makeHttpRequest('GET', "librocircunstanciado" . $queryString);
        } catch (Exception $e) {
            echo json_encode(['status' => 500, 'detalle' => $e->getMessage()]);
        }
    }

    /**
     * Obtiene resumen estadístico del Libro Circunstanciado
     * Parámetros opcionales: fecha_inicio, fecha_fin, estado, despachador
     */
    public function obtresumenlibro()
    {
        $params = [];

        if (!empty($_POST['fecha_inicio'])) {
            $params[] = 'fecha_inicio=' . urlencode($_POST['fecha_inicio']);
        }
        if (!empty($_POST['fecha_fin'])) {
            $params[] = 'fecha_fin=' . urlencode($_POST['fecha_fin']);
        }

        // Estados actualizados: DISPONIBLE, AT, LEG, INSTRUCTIVO_SIN_ENCABEZADO, INSTRUCTIVO_NO_EXISTE, SIN_DUS, ANULADO
        $estadosPermitidos = ['DISPONIBLE', 'AT', 'LEG', 'INSTRUCTIVO_SIN_ENCABEZADO', 'INSTRUCTIVO_NO_EXISTE', 'SIN_DUS', 'ANULADO'];
        if (!empty($_POST['estado']) && in_array($_POST['estado'], $estadosPermitidos)) {
            $params[] = 'estado=' . urlencode($_POST['estado']);
        }

        if (!empty($_POST['despachador'])) {
            $params[] = 'despachador=' . urlencode($_POST['despachador']);
        }

        $queryString = !empty($params) ? '?' . implode('&', $params) : '';
        try {
            echo $this->makeHttpRequest('GET', "librocircunstanciado/resumen" . $queryString);
        } catch (Exception $e) {
            echo json_encode(['status' => 500, 'detalle' => $e->getMessage()]);
        }
    }

    /**
     * Obtiene Libro Circunstanciado filtrado por cliente
     * Parámetros requeridos: nombre
     * Parámetros opcionales: fecha_inicio, fecha_fin, estado, orden, limite, offset
     */
    public function obtlibrocircunstanciadoporcliente()
    {
        if (empty($_POST['nombre'])) {
            echo json_encode([
                'status' => 400,
                'detalle' => 'El nombre del cliente es requerido'
            ]);
            return;
        }

        $params = [];

        if (!empty($_POST['fecha_inicio'])) {
            $params[] = 'fecha_inicio=' . urlencode($_POST['fecha_inicio']);
        }
        if (!empty($_POST['fecha_fin'])) {
            $params[] = 'fecha_fin=' . urlencode($_POST['fecha_fin']);
        }

        // Estados actualizados: DISPONIBLE, AT, LEG, INSTRUCTIVO_SIN_ENCABEZADO, INSTRUCTIVO_NO_EXISTE, SIN_DUS, ANULADO
        $estadosPermitidos = ['DISPONIBLE', 'AT', 'LEG', 'INSTRUCTIVO_SIN_ENCABEZADO', 'INSTRUCTIVO_NO_EXISTE', 'SIN_DUS', 'ANULADO'];
        if (!empty($_POST['estado']) && in_array($_POST['estado'], $estadosPermitidos)) {
            $params[] = 'estado=' . urlencode($_POST['estado']);
        }

        // Orden actualizado para cliente: fecha, estado, agente
        $ordenesPermitidos = ['fecha', 'estado', 'agente'];
        if (!empty($_POST['orden']) && in_array($_POST['orden'], $ordenesPermitidos)) {
            $params[] = 'orden=' . urlencode($_POST['orden']);
        }

        if (!empty($_POST['limite']) && is_numeric($_POST['limite'])) {
            $params[] = 'limite=' . urlencode($_POST['limite']);
        }
        if (!empty($_POST['offset']) && is_numeric($_POST['offset'])) {
            $params[] = 'offset=' . urlencode($_POST['offset']);
        }

        $queryString = !empty($params) ? '?' . implode('&', $params) : '';
        $nombreCliente = urlencode($_POST['nombre']);

        try {
            echo $this->makeHttpRequest('GET', "librocircunstanciado/cliente/$nombreCliente" . $queryString);
        } catch (Exception $e) {
            echo json_encode(['status' => 500, 'detalle' => $e->getMessage()]);
        }
    }

    /**
     * Exporta el Libro Circunstanciado (usa el mismo endpoint que obtlibrocircunstanciado)
     * Parámetros opcionales: fecha_inicio, fecha_fin, estado, despachador, cliente, orden
     */
    public function exportarlibrocircunstanciado()
    {
        $params = [];

        if (!empty($_POST['fecha_inicio'])) {
            $params[] = 'fecha_inicio=' . urlencode($_POST['fecha_inicio']);
        }
        if (!empty($_POST['fecha_fin'])) {
            $params[] = 'fecha_fin=' . urlencode($_POST['fecha_fin']);
        }

        // Estados actualizados: DISPONIBLE, AT, LEG, INSTRUCTIVO_SIN_ENCABEZADO, INSTRUCTIVO_NO_EXISTE, SIN_DUS, ANULADO
        $estadosPermitidos = ['DISPONIBLE', 'AT', 'LEG', 'INSTRUCTIVO_SIN_ENCABEZADO', 'INSTRUCTIVO_NO_EXISTE', 'SIN_DUS', 'ANULADO'];
        if (!empty($_POST['estado']) && in_array($_POST['estado'], $estadosPermitidos)) {
            $params[] = 'estado=' . urlencode($_POST['estado']);
        }

        if (!empty($_POST['despachador'])) {
            $params[] = 'despachador=' . urlencode($_POST['despachador']);
        }
        if (!empty($_POST['cliente'])) {
            $params[] = 'cliente=' . urlencode($_POST['cliente']);
        }

        // Orden actualizado
        $ordenesPermitidos = ['fecha', 'cliente', 'estado', 'agente'];
        if (!empty($_POST['orden']) && in_array($_POST['orden'], $ordenesPermitidos)) {
            $params[] = 'orden=' . urlencode($_POST['orden']);
        }

        $queryString = !empty($params) ? '?' . implode('&', $params) : '';
        try {
            $response = $this->makeHttpRequest('GET', "librocircunstanciado" . $queryString);
            $data = json_decode($response, true);
            if ($data && $data["status"] == 200 && isset($data["detalle"])) {
                $this->generarExcel($data["detalle"]);
            } else {
                echo json_encode(['status' => 404, 'detalle' => 'No se encontraron datos para exportar']);
            }
        } catch (Exception $e) {
            echo json_encode(['status' => 500, 'detalle' => $e->getMessage()]);
        }
    }

    /**
     * Activa la prorroga de un DUS
     * Parametros: id
     */
    public function prorrogar()
    {
        if (empty($_POST['id'])) {
            echo json_encode(['status' => 400, 'detalle' => 'ID de instructivo requerido']);
            return;
        }

        $id = urlencode($_POST['id']);
        try {
            echo $this->makeHttpRequest('GET', "librocircunstanciado/prorroga/" . $id);
        } catch (Exception $e) {
            echo json_encode(['status' => 500, 'detalle' => $e->getMessage()]);
        }
    }

    /**
     * Genera y descarga el archivo CSV de Libro Circunstanciado.
     *
     * @param array $datos Datos a exportar
     * @return void
     */
    private function generarExcel($datos)
    {
        $filename = "libro_circunstanciado_" . date('Y-m-d_H-i-s') . ".csv";

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
        header('Expires: 0');

        $output = fopen('php://output', 'w');
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF)); // UTF-8 BOM

        // Encabezados
        fputcsv($output, array(
            'ID',
            'Cliente',
            'Agente',
            'Despacho',
            'DUS',
            'Estado DUS',
            'Referencia',
            'Tipo Operación',
            'Fecha Zarpe',
            'Fecha Aceptación',
            'Fecha Legalización',
            'Estado'
        ));

        // Datos
        foreach ($datos as $registro) {
            $estadoDUS = $registro['Estado'] ?? '';
            $estadoPlazo = 'DISPONIBLE';

            if (!empty($registro['FechaAceptacion'])) {
                if ($registro['Estado'] === 'LEG' || !empty($registro['FechaLegalizacion'])) {
                    $estadoPlazo = 'Legalizado';
                } else {
                    $dias = isset($registro['DiasPorVencer']) ? (int)$registro['DiasPorVencer'] : null;
                    if ($dias !== null) {
                        if ($dias <= 0) {
                            $estadoPlazo = 'Vencido (' . abs($dias) . 'd)';
                        } else {
                            $estadoPlazo = 'Quedan ' . $dias . ' días';
                        }
                        if ($registro['prorroga_activa'] == 1) {
                            $estadoPlazo .= ' (Prorrogada)';
                        }
                    } else {
                        $estadoPlazo = 'En Trámite';
                    }
                }
            }

            fputcsv($output, array(
                $registro['id'] ?? '',
                $registro['NombreCliente'] ?? '',
                $registro['CodDespachador'] ?? '',
                $registro['NumeroAceptacion'] ?? '',
                $registro['DUS'] ?? '',
                $estadoDUS,
                $registro['Referencia'] ?? '',
                $registro['CodTipoOperacion'] ?? '',
                $registro['FechaZarpe'] ?? '',
                $registro['FechaAceptacion'] ?? '',
                $registro['FechaLegalizacion'] ?? '',
                $estadoPlazo
            ));
        }

        fclose($output);
        exit;
    }
}

foreach ($_POST as $campo => $valor) {
    $items = new AjaxLibroCircunstanciado();
    if (method_exists(AjaxLibroCircunstanciado::class, $campo)) {
        $items->$campo();
    }
}
