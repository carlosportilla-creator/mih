<?php
require_once "ControladorBase.php";
require_once "modelo/memo.modelo.php";
require_once "Log.php";

class Memo extends ControladorBase
{
    public function memoCreate($datos)
    {
        $datos = array(
            "usuario" => $_POST["usuario"]
        );

        $token = $this->validar_token();
        $antes = "Listar Registros INDEX";
        $despues = "N/A";
        $tipo = "controlembarque";
        $funcion =  "Listar Todo";
        Log::create($token, $tipo, $funcion, $antes, $despues);
        $memo = ModeloMemo::indexmemo("dus_encabezado", $datos);
        if (!empty($memo)) {
            $json = array(
                "status" => 200,
                "detalle" => $memo
            );
            echo  json_encode($memo, JSON_INVALID_UTF8_SUBSTITUTE);
            return;
        } else {
            $json = array(
                "status" => 404,
                "total_registros" => 0,
                "detalles" => "No hay ningún  registrado"
            );
            echo json_encode($json, JSON_INVALID_UTF8_SUBSTITUTE);
            return;
        }
    }

    public function memo($datos)
    {
        $datos = array(
            "usuario" => $_POST["usuario"]
        );

        $token = $this->validar_token();
        $antes = "Listar Registros INDEX";
        $despues = "N/A";
        $tipo = "controlembarque";
        $funcion =  "Listar Todo";
        Log::create($token, $tipo, $funcion, $antes, $despues);
        $memo = ModeloMemo::indexmemoscreados("dus_encabezado", $datos);
        if (!empty($memo)) {
            $json = array(
                "status" => 200,
                "detalle" => $memo
            );
            echo  json_encode($memo, JSON_INVALID_UTF8_SUBSTITUTE);
            return;
        } else {
            $json = array(
                "status" => 404,
                "total_registros" => 0,
                "detalles" => "No hay ningún  registrado"
            );
            echo json_encode($json, JSON_INVALID_UTF8_SUBSTITUTE);
            return;
        }
    }

    public function obtnotasmemo($datos)
    {
        $datos = array(
            "id" => $_POST["id"],
            "usuario" => $_POST["usuario"]
        );

        $token = $this->validar_token();
        $antes = "Listar Registros INDEX";
        $despues = "N/A";
        $tipo = "controlembarque";
        $funcion =  "Listar Todo";
        Log::create($token, $tipo, $funcion, $antes, $despues);
        $memo = ModeloMemo::obtnotasmemo("notas", $datos);
        if (!empty($memo)) {
            $json = array(
                "status" => 200,
                "detalle" => $memo
            );
            echo  json_encode($memo, JSON_INVALID_UTF8_SUBSTITUTE);
            return;
        } else {
            $json = array(
                "status" => 404,
                "total_registros" => 0,
                "detalles" => "No hay ningún  registrado"
            );
            echo json_encode($json, JSON_INVALID_UTF8_SUBSTITUTE);
            return;
        }
    }

    public function obtfacturasmemo($datos)
    {
        $datos = array(
            "id" => $_POST["id"],
            "usuario" => $_POST["usuario"]
        );

        $token = $this->validar_token();
        $antes = "Listar Registros INDEX";
        $despues = "N/A";
        $tipo = "controlembarque";
        $funcion =  "Listar Todo";
        Log::create($token, $tipo, $funcion, $antes, $despues);
        $memo = ModeloMemo::obtfacturasmemo("liquidado", $datos);
        if (!empty($memo)) {
            $json = array(
                "status" => 200,
                "detalle" => $memo
            );
            echo  json_encode($memo, JSON_INVALID_UTF8_SUBSTITUTE);
            return;
        } else {
            $json = array(
                "status" => 404,
                "total_registros" => 0,
                "detalles" => "No hay ningún  registrado"
            );
            echo json_encode($json, JSON_INVALID_UTF8_SUBSTITUTE);
            return;
        }
    }

    public function nuevomemo($datos)
    {
        $datos = array(
            "cliente" => $_POST["cliente"],
            "usuario" => $_POST["usuario"]
        );
        $token = $this->validar_token();
        $antes = "N/A";
        $despues = " id " . json_encode($datos);
        $tipo = "nuevo memo";
        $funcion =  "Registro";
        Log::create($token, $tipo, $funcion, $antes, $despues);
        $memo = ModeloMemo::nuevomemo("memo", $datos);
        if (!empty($memo)) {
            $json = array(
                "status" => 200,
                "detalle" => $memo
            );
            echo json_encode($memo, JSON_INVALID_UTF8_SUBSTITUTE);
            return;
        } else {
            $json = array(
                "status" => 404,
                "total_registros" => 0,
                "detalles" => "No hay ningún  registrado"
            );
            echo json_encode($json, JSON_INVALID_UTF8_SUBSTITUTE);
            return;
        }
    }

    public function registrarmemofactura($datos)
    {
        $datos = array(
            "id" => $_POST["id"],
            "memo" => $_POST["memo"],
            "usuario" => $_POST["usuario"]
        );
        $token = $this->validar_token();
        $antes = "N/A";
        $despues = " id " . json_encode($datos);
        $tipo = "registro memo";
        $funcion =  "Registro";
        Log::create($token, $tipo, $funcion, $antes, $despues);
        $memo = ModeloMemo::registrarmemofactura("liquidado", $datos);
        if (!empty($memo)) {
            $json = array(
                "status" => 200,
                "detalle" => $memo
            );
            echo json_encode($memo, JSON_INVALID_UTF8_SUBSTITUTE);
            return;
        } else {
            $json = array(
                "status" => 404,
                "total_registros" => 0,
                "detalles" => "No hay ningún  registrado"
            );
            echo json_encode($json, JSON_INVALID_UTF8_SUBSTITUTE);
            return;
        }
    }

    public function registrarmemonota($datos)
    {
        $datos = array(
            "id" => $_POST["id"],
            "memo" => $_POST["memo"],
            "usuario" => $_POST["usuario"]
        );
        $token = $this->validar_token();
        $antes = "N/A";
        $despues = " id " . json_encode($datos);
        $tipo = "registro memo";
        $funcion =  "Registro";
        Log::create($token, $tipo, $funcion, $antes, $despues);
        $memo = ModeloMemo::registrarmemonota("notadecobro", $datos);
        if (!empty($memo)) {
            $json = array(
                "status" => 200,
                "detalle" => $memo
            );
            echo json_encode($memo, JSON_INVALID_UTF8_SUBSTITUTE);
            return;
        } else {
            $json = array(
                "status" => 404,
                "total_registros" => 0,
                "detalles" => "No hay ningún  registrado"
            );
            echo json_encode($json, JSON_INVALID_UTF8_SUBSTITUTE);
            return;
        }
    }

    public function eliminarFacturaMemo($datos)
    {
        $datos = array(
            "id" => $_POST["id"],
            "usuario" => $_POST["usuario"]
        );
        $token = $this->validar_token();
        $antes = "N/A";
        $despues = " id " . json_encode($datos);
        $tipo = "eliminar factura memo";
        $funcion =  "Anulacion";
        Log::create($token, $tipo, $funcion, $antes, $despues);
        
        $memo = ModeloMemo::eliminarFacturaMemo("liquidado", $datos);
        
        if ($memo == "ok") {
            $json = array(
                "status" => 200,
                "detalle" => "Factura eliminada del memo"
            );
            echo json_encode($json, JSON_INVALID_UTF8_SUBSTITUTE);
            return;
        } else {
            $json = array(
                "status" => 404,
                "total_registros" => 0,
                "detalles" => "Error al eliminar factura del memo"
            );
            echo json_encode($json, JSON_INVALID_UTF8_SUBSTITUTE);
            return;
        }
    }

    public function eliminarNotaMemo($datos)
    {
        $datos = array(
            "id" => $_POST["id"],
            "usuario" => $_POST["usuario"]
        );
        $token = $this->validar_token();
        $antes = "N/A";
        $despues = " id " . json_encode($datos);
        $tipo = "eliminar nota memo";
        $funcion =  "Anulacion";
        Log::create($token, $tipo, $funcion, $antes, $despues);
        
        $memo = ModeloMemo::eliminarNotaMemo("notadecobro", $datos);
        
        if ($memo == "ok") {
            $json = array(
                "status" => 200,
                "detalle" => "Nota eliminada del memo"
            );
            echo json_encode($json, JSON_INVALID_UTF8_SUBSTITUTE);
            return;
        } else {
            $json = array(
                "status" => 404,
                "total_registros" => 0,
                "detalles" => "Error al eliminar nota del memo"
            );
            echo json_encode($json, JSON_INVALID_UTF8_SUBSTITUTE);
            return;
        }
    }

    public function revertirmemo($datos)
    {
        $datos = array(
            "id" => $_POST["id"],
            "usuario" => $_POST["usuario"]
        );
        $token = $this->validar_token();
        $antes = "N/A";
        $despues = " id " . json_encode($datos);
        $tipo = "revertir memo";
        $funcion =  "Anulacion";
        Log::create($token, $tipo, $funcion, $antes, $despues);
        
        $memo = ModeloMemo::revertirmemo("memo", $datos);
        
        if ($memo == "ok") {
            $json = array(
                "status" => 200,
                "detalle" => "Memo revertido exitosamente"
            );
            echo json_encode($json, JSON_INVALID_UTF8_SUBSTITUTE);
            return;
        } else {
            $json = array(
                "status" => 404,
                "total_registros" => 0,
                "detalles" => "Error al revertir memo"
            );
            echo json_encode($json, JSON_INVALID_UTF8_SUBSTITUTE);
            return;
        }
    }

    public function exportExcel($datos)
    {
        require_once __DIR__ . "/../vendor/autoload.php";
        
        $token = $this->validar_token();

        $idMemo = isset($_POST["id"]) ? $_POST["id"] : $datos["id"];

        // Get Memo data
        $sqlMemo = "SELECT * FROM memo WHERE id = :id";
        $stmtMemo = Conexion::conectar()->prepare($sqlMemo);
        $stmtMemo->bindParam(":id", $idMemo, PDO::PARAM_INT);
        $stmtMemo->execute();
        $memoData = $stmtMemo->fetch(PDO::FETCH_ASSOC);
        $stmtMemo->closeCursor();

        $cliente = $memoData ? $memoData['cliente'] : 'CLIENTE DESCONOCIDO';
        $anoActual = date('Y');

        $facturas = ModeloMemo::obtfacturasmemo("liquidado", ["id" => $idMemo]);
        $notas = ModeloMemo::obtnotasmemo("notadecobro", ["id" => $idMemo]);

        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Estilos
        $boldStyle = [
            'font' => [
                'bold' => true,
            ],
        ];

        // Header Rows
        $sheet->setCellValue('A1', 'AGENCIA DE EMBARQUES MIH SPA');
        $sheet->setCellValue('A2', 'LOGÍSTICA DE EMBARQUE');
        $sheet->setCellValue('A3', 'ALMIRANTE SEÑORET 151 OF. 141');
        $sheet->setCellValue('A4', 'VALPARAÍSO');
        $sheet->getStyle('A1:A4')->applyFromArray($boldStyle);

        // Memo Info
        $sheet->setCellValue('A7', "MEM $idMemo/$anoActual");
        $sheet->getStyle('A7')->applyFromArray($boldStyle);

        // Fecha en español sin depender de IntlDateFormatter
        $meses = ["Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre"];
        $dia = date('j');
        $mes = $meses[date('n') - 1];
        $ano = date('Y');
        $fechaActual = "Valparaíso, $dia de $mes de $ano";
        $sheet->setCellValue('A8', $fechaActual);

        $sheet->setCellValue('A10', 'A        ');
        $sheet->setCellValue('B10', ": $cliente");
        $sheet->getStyle('A10')->applyFromArray($boldStyle);
        $sheet->getStyle('B10')->applyFromArray($boldStyle);

        $sheet->setCellValue('A11', 'REF.');
        $sheet->setCellValue('B11', ': ENVIO DOCUMENTACION');
        $sheet->getStyle('A11')->applyFromArray($boldStyle);
        $sheet->getStyle('B11')->applyFromArray($boldStyle);

        $sheet->setCellValue('A12', 'ATT.');
        $sheet->getStyle('A12')->applyFromArray($boldStyle);

        $sheet->setCellValue('A13', 'Adjunto a la presente sírvase recibir los siguientes documentos:');

        $row = 15;
        $totalGeneral = 0;

        // Facturas
        if (!empty($facturas)) {
            $sheet->setCellValue('A' . $row, 'FACTURA');
            $sheet->setCellValue('B' . $row, 'VALOR');
            $sheet->getStyle('A' . $row . ':B' . $row)->applyFromArray($boldStyle);
            $row++;

            foreach ($facturas as $factura) {
                $sheet->setCellValue('A' . $row, $factura->factura);
                $sheet->setCellValue('B' . $row, $factura->total);
                $sheet->getStyle('B' . $row)->getNumberFormat()->setFormatCode('#,##0');
                $totalGeneral += $factura->total;
                $row++;
            }
            $row++; // Espacio
        }

        // Notas de Cobro
        if (!empty($notas)) {
            $sheet->setCellValue('A' . $row, 'NOTA COBRO');
            $sheet->setCellValue('B' . $row, 'VALOR');
            $sheet->getStyle('A' . $row . ':B' . $row)->applyFromArray($boldStyle);
            $row++;

            foreach ($notas as $nota) {
                $sheet->setCellValue('A' . $row, $nota->id);
                $sheet->setCellValue('B' . $row, $nota->total);
                $sheet->getStyle('B' . $row)->getNumberFormat()->setFormatCode('#,##0');
                $totalGeneral += $nota->total;
                $row++;
            }
            $row++; // Espacio
        }

        // Aseguramos que el total esté en la fila 46 o al final si hay muchas filas
        if ($row < 46) {
            $row = 46;
        }

        $sheet->setCellValue('A' . $row, 'TOTAL');
        $sheet->setCellValue('B' . $row, $totalGeneral);
        $sheet->getStyle('A' . $row . ':B' . $row)->applyFromArray($boldStyle);
        $sheet->getStyle('B' . $row)->getNumberFormat()->setFormatCode('#,##0');

        $row += 3;
        $sheet->setCellValue('A' . $row, 'Atentamente,');
        
        $sheet->getColumnDimension('A')->setWidth(15);
        $sheet->getColumnDimension('B')->setWidth(40);

        if (ob_get_length()) {
            ob_clean();
        }

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }
}
