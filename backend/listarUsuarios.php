<?php
include_once 'backend/Database/Database.php';
include_once 'backend/Usuario.php';
$resultado = buscaUsuarios($db);

/* 
for($i=0; $i < count($resultado); $i++){
echo $resultado[$i]['nome_usuario'] . "<br>";
}

lopp infinito
while(){}
*/
// echo"<h1>lista de usuarios</h1>";
// echo"<ul>";
// foreach($resultado as $usuario){
//     echo "<li>" .$usaurio['nome_usuario'] ." - ". $usuario['email_usuario'] . "</li>";
// }
// echo "</ul";

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
     <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
 
</head>
<body>
    <main>
        <h1>lista de usuarios</h1>
        <table>
            <thead>
                <tr>
                    <th>nome</th>
                    <th>email</th>
                </tr> <!-- sanitizar os dados-->
            </thead>
            <tbody>  <?php foreach($resultado as $usuario): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($usuario['nome_usuario']); ?></td>
                        <td><?php echo htmlspecialchars($usuario['email_usuario']); ?></td>
                    </tr>
                    <?php endforeach; ?>   
                </tbody>
         </table>    
</body>
</html>

