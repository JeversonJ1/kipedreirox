<?php
include_once 'backend/Database/Database.php';
include_once 'backend/Model/contato.php';
//Operação ternaria
$nome_contato = $_POST["nome_contato"] ?? '';
$email_contato = $_POST["email_contato"] ?? '';
$telefone_contato = $_POST["telefone_contato"] ?? '';
$assunto_contato = $_POST["assunto_contato"] ?? '';
$mensagem_contato = $_POST["mensagem_contato"] ?? '';


$ok = registrarUsuario($db, $nome_contato, $email_contato, $telefone_contato, $assunto_contato, $mensagem_contato);
if($ok > 0 || $ok === true){
    echo "Usuário cadastrado com sucesso!";
}else{
    echo "Erro ao cadastrar usuário!";
}                                                                                                                           