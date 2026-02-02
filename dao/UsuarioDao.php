<?php
require_once __DIR__ . '/../config/conexion.php';
require_once __DIR__ . '/../modelo/UsuarioModelo.php';

class UsuarioDao{
    public function Autenticar($usuario, $clave){
    $pdo = conexion::conectar();

    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE usuario = :usuario AND clave = :clave");
        $stmt->execute(['usuario' => $usuario, 'clave' => $clave]);


        $fila = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($fila) {
            $user = new Usuario();
            $user->id = $fila['id'];
            $user->usuario = $fila['usuario'];
            $user->clave = $fila['clave'];
            return $user;
        } else {
            return null;
        }
    }

}



?>
