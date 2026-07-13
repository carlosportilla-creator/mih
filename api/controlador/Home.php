<?php
require_once "ControladorBase.php";

/**
 * @OA\Get(
 *     path="/",
 *     summary="Página principal",
 *     description="Retorna la página principal del sistema",
 *     tags={"Home"},
 *     @OA\Response(
 *         response=200,
 *         description="Operación exitosa",
 *         @OA\JsonContent(
 *             type="object",
 *             @OA\Property(property="status", type="string", example="success"),
 *             @OA\Property(property="message", type="string", example="Bienvenido al sistema")
 *         )
 *     ),
 *     @OA\Response(
 *         response=401,
 *         description="No autorizado",
 *         @OA\JsonContent(
 *             type="object",
 *             @OA\Property(property="error", type="string", example="No autorizado")
 *         )
 *     )
 * )
 */
class Home extends ControladorBase{

    public function index(){
        $this->validar_token_rol(1);

        echo "<h1>HOME</h1>";
    }

    public function documentacion_api(){
        $json_documentacion = file_get_contents("docs/rutas.json");

        $datos = json_decode($json_documentacion, true);

        extract($datos);

        require "vistas/home.php"; 
    }

}