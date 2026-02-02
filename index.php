<?php
session_start();

require_once __DIR__ . '/controlador/UsuarioControlador.php';


$accion = $_GET['accion'] ?? 'inicio';
$usuarioCtrl= new UsuarioControlador();

switch ($accion) {
    case 'login':
        include 'vista/login.php';
        break;
        
    case 'procesarLogin':
        $usuarioCtrl->procesarLogin($_POST['usuario'], $_POST['clave']);
        break;
    
    case 'inicio':
        include_once __DIR__ . '/vista/inicio.php';
        break;

    default:
        include_once __DIR__ . '/vista/inicio.php';
        break;
}


?>