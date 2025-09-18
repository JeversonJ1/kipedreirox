<?php
require_once __DIR__.'/../model/usuario.php';
require_once __DIR__.'/../Database/Database.php';

$usuario = new usuario($db);

// $resultado = $usuario->buscarUsuarios();
// $resultado = $usuario->buscarUsuariosPorEmail('jwynessqo@sfgate.com');
$resultado = $usuario->excluirUsuario(1);
var_dump($resultado);


