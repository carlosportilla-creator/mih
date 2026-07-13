<?php

require_once "ControladorBase.php";
require_once "modelo/saldosfavorproveedor.modelo.php";

/**
 * Controlador de Saldos a Favor de Proveedores
 * 
 * Gestiona los endpoints para listar y detallar saldos pendientes de proveedores.
 */
class Saldosfavorproveedor extends ControladorBase
{
    /**
     * Lista el resumen de saldos de todos los proveedores
     * GET /saldosfavorproveedor
     */
    public function index()
    {
        $this->validar_token();
        
        // Mantenemos la lógica de reparación de estados por integridad
        ModeloSaldosFavorProveedor::repararEstadosReversas("solicitudesdepago_reversas");
        
        $saldos = ModeloSaldosFavorProveedor::index("solicitudesdepago_reversas");
        
        $json = array(
            "status" => 200,
            "total_registros" => count($saldos),
            "detalle" => $saldos
        );
        
        echo json_encode($json);
        return;
    }

    /**
     * Detalle de saldos de un proveedor específico
     * GET /saldosfavorproveedor/{id}
     */
    public function show($id)
    {
        $this->validar_token();
        
        // El router pasa el ID mapeado al nombre de la ruta
        $id_proveedor = is_array($id) ? $id["saldosfavorproveedor"] : $id;
        
        $saldos = ModeloSaldosFavorProveedor::show("solicitudesdepago_reversas", $id_proveedor);
        
        $json = array(
            "status" => 200,
            "detalle" => $saldos
        );
        
        echo json_encode($json);
        return;
    }
}
