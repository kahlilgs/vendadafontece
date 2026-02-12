<?php

include('funcao.php');  

$EmpresaComestoque = json_decode(file_get_contents($caminho . "GetTabelaEmpresaComEstoque/".$_GET['codigo'].""), true);
//echo $caminho . "GetTabelaEmpresaComEstoque/".$_GET['codigo']."";


//echo $caminho . "GetSaldoEstoqueDisponivel/".$_GET['codigo']."/".$_GET['empresa']."";
header('Content-Type: application/json');
echo json_encode($EmpresaComestoque);

?>