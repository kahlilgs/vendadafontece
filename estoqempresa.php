<?php
include('funcao.php');  
session_start();
$codigo = isset($_GET['codigo']) && $_GET['codigo'] !== '' ? $_GET['codigo'] : 0;
$empresa = isset($_GET['empresa']) && $_GET['empresa'] !== '' ? $_GET['empresa'] : '0';

$Empresaitem = json_decode(file_get_contents($caminho . "GetSaldoEstoqueDisponivel/".$codigo."/".$empresa), true);

//echo $caminho . "GetSaldoEstoqueDisponivel/".$codigo."/".$empresa;
echo $Empresaitem['result'][0];
?>