<?php

require_once "modelo/login.modelo.php";
require_once "utils/Token.php";

class Login{


    /*=============================================
	VALIDAR LOGIN
	=============================================*/

    public function validar($datos){

        $datos = array(
            "usuario"=>$_POST["usuario"],
            "pass"=>$_POST["pass"]
        );


         $pass = $datos["pass"];
         $pass = trim($pass);
         $encriptar = crypt($pass, '$2a$07$asxx54ahjppf45sd87a5a4dDDGsystemdev$');
       //  $encriptar = crypt($pass, KEY_PASS);

         $usuario = $datos["usuario"];
         $tabla = "usuarios";

         $usuarios = ModeloLogin::index("usuarios");

             $msn = "";
         foreach ($usuarios as $key => $value) {
            $msn = $msn .   $value->usuario . "-" . $usuario ."*";
            $msn = $msn .   $value->pass . "-" . $encriptar ."*";

            if( ($value->usuario == $usuario) && ($value->pass == $encriptar)){

                $msn = $msn . "entro";

                $json = array(


                    "detalle"=> $usuarios

                );

                $array_payload = [
                    'id' => $value->id,
                    'nombre_usuario' => $value->nombre,
                    'email_usuario' => $value->usuario,
                    'rol_usuario' => $value->rol,
                    'ip' => $_POST["ip"]
                ];

                $token = Token::obtener_token($array_payload);


                $resp = [
                    "token" => $token,
                    "usuario"  => $value->usuario,
                    "nombre"  => $value->nombre,
                    "rol"  => $value->rol,
                    "id"  => $value->id,
                ];


                //echo json_encode($usuarios, true);
                echo json_encode($resp, true);

                return;

            }else{

            }


         }

         $json = array(

            "status"=>404,
            "detalle"=> "Usuario no encontrado, ??" .$msn . $_POST["usuario"] ."-".$_POST["pass"]

        );

        echo json_encode($json, true);

        return;


    }

      /*=============================================
	OBTENER USUARIOS
	=============================================*/

    public function index(){


        $json = array(

           "status"=>404,
           "detalle"=> "USUARIOS",

       );

       echo json_encode($json, true);

       return;


   }


}
