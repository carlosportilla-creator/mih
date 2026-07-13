<?php

require_once __DIR__ . "/../modelo/usuarioclientereporte.modelo.php";

trait AutorizacionClienteTrait
{
    /**
     * Retorna el arreglo de clientes asignados en la base de datos si el usuario tiene restricción, 
     * o devuelve el cliente original solicitado si no tiene restricción.
     * 
     * @param string|int $usuario_id
     * @param string|int|null|array $cliente_solicitado
     * @return string|int|null|array
     */
    public function aplicarRestriccionCliente($usuario_id, $cliente_solicitado)
    {
        if (empty($usuario_id)) {
            return $cliente_solicitado;
        }

        try {
            $clientesAsignados = ModeloUsuarioClienteReporte::obtenerClientesPorUsuario($usuario_id);
            if (!empty($clientesAsignados)) {
                return $clientesAsignados;
            }
        } catch (Exception $e) {
            // Log error if needed, for now fallback to solicitado
        }

        return $cliente_solicitado;
    }
}
