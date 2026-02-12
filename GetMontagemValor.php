<?php
include('funcao.php');  
session_start();
$ValorMontagemItem = json_decode(file_get_contents($caminho . "GetValorMontagem/".$_GET['idsubgrupo'].""), true);

//echo $caminho . "GetSaldoEstoqueDisponivel/".$_GET['codigo']."/".$_GET['empresa']."";
echo $ValorMontagemItem['result'][0];
?>