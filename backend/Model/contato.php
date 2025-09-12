<?php
function buscaUsuarios($db){
  $sql = 'SELECT id_contato, nome_contato, telefone_contato, email_contato, assunto_contato, mensagem_contato, status_contato, data_envio, criado_em, atualizado_em, excluido_em FROM tbl_contato ';
$statment = $db->prepare($sql, [PDO::ATTR_CURSOR => PDO::CURSOR_FWDONLY]);
$statment->execute();
return $resultado = $statment ->fetchAll();
}
function buscarUsuarioPorId($db, $id) {
    $sql = 'SELECT id_contato, nome_contato, telefone_contato FROM tbl_contato WHERE id_contato = :id';
    $statement = $db->prepare($sql);
    $statement->bindParam(':id', $id);
    return $statement->execute();
}
function registrarUsuario($db, $nome_contato, $email_contato, $telefone_contato, $assunto_contato, $mensagem_contato ) {
    $sql = "INSERT INTO tbl_contato (nome_contato, email_contato, telefone_contato, assunto_contato, mensagem_contato)
            VALUES (:nome_contato, :email_contato, :telefone_contato, :assunto_contato, :mensagem_contato)";
    $statement = $db->prepare($sql);
    $statement->bindParam(':nome_contato', $nome_contato);
    $statement->bindParam(':email_contato', $email_contato);
    $statement->bindParam(':telefone_contato', $telefone_contato);
    $statement->bindParam(':assunto_contato', $assunto_contato);
    $statement->bindParam(':mensagem_contato', $mensagem_contato);
    return $statement->execute();
}