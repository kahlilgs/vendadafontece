<?php
include('funcao.php');

$cidade = $_GET['term'];
if ($cidade !=""){
$dados = CarregarDados("GetJSONPBuscarCidade/", $cidade);



$json = '[';
$first = true;
foreach ($dados['result'][0] as $v1) {

	foreach ($v1 as $v2) {
		  if (!$first) { $json .=  ','; } else { $first = false; }
		  $json .= '{"value":"'.utf8_encode($v2).'"}';
		
	}	
}

$json .= ']';
}


echo $json;


?>