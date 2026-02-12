<?php
include('funcao.php');

$bairro = $_GET['term'];
if ($bairro !=""){
$dados = CarregarDados("GetJSONPBuscarBairro/", $bairro);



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