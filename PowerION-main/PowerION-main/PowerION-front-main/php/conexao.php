<?php
$servidor ="localhost";
$usuario  = "root";
$senha    = "";//
$dbname   = "";//o banco de dados foi perdido e a conecção anitiga não funciona significando a nessecidade de uma reconstrução

$conexao = mysqli_connect($servidor, $usuario, $senha, $dbname);
if (!$conexao) {
  die("Houve um erro na conecção: " . mysqli_connect_error());
}
?>

