<?php
include('funcao.php');
session_start();


if (count($_SESSION["itens"]) == 0) {
	echo "Sem registro!";
	exit;
}

if ($_SESSION["vendedor"] == "") {
	echo "Informe o Vendedor!";
	exit;
}

$desconto = $_GET['desconto'];
$frete = $_GET['vlfrete'];

if ($desconto == "") {
	$desconto = 0;
}

if ($frete == "") {
	$frete = 0;
}

// echo  json_encode($_SESSION["itens"]);
// exit;

$Total = 0;
// foreach ($_SESSION["itens"] as $v1) {
// 	$i = 0;
// 	foreach ($v1 as $v2) {
// 		if ($i == 5) {
// 			$Total = ($Total + $v2);
// 			// echo   $v2;
// 			// echo '/n';	
// 		}

// 		$i++;
// 	}
// }

foreach ($_SESSION["itens"] as $valor) {   

	$Total = ($Total + $valor['valor']);	
}

$TotaLiq = (($Total + $frete) - $desconto);
//print_r($_SESSION["itens"]);
// exit;
//    $TotaLiq = (($Total + $frete) - $desconto);

//    if ($Total != $TOTALITEM) {

//      echo "<script>alert('houve um problema no total da venda, favor verificar!'); window.location.href='welcome.php'</script>";	
//      exit;
//    } 
//$_GET['sidempresa']''
//Endereço da API rest 
//$url = "http://localhost:9421/datasnap/rest/TDMServerM/SetGravaVenda/";

$url = $caminho . "SetGravaVenda/";

$dados = [
	'IDEMPRESA' => '0',
	'IDCLIENTE' => $_SESSION["idcliente"],
	'IDVENDEDOR' => $_SESSION["idvendedor"],
	'LOGIN' => $_SESSION["usu_login"],
	'DESCONTO' => $desconto,
	'IDMIDIA' => $_GET['midia'],
	'ARQUITETO' => $_GET['arquiteto'],
	'CONTATO' => $_GET['contato'],
	'FONECONTATO' => $_GET['fone'],
	'CONT_EMAIL' => $_GET['email'],
	'PAGAMENTO' => $_GET['idtipopag'],
	'NPARC' => $_GET['parcela'],
	'VLRMONTAGEM' => $_GET['vlrMontagem'],
	'FRETE' => $frete,
	'TOTALBRUTO' => $Total, 
	'TIPOENTREGA' => $_GET['tipoentrega'],
	'TOTAL' => $TotaLiq,
	'OBS' => limparString($_GET['obs']),
	'DTPREVENTREGA' => $_GET['dtentrega'],
	'Itens' => json_encode($_SESSION["itens"])
];

/*  print_r(json_encode($_SESSION["itens"]));
 exit; */

$ch = curl_init();
curl_setopt($ch, CURLOPT_HTTPHEADER, array("Accept: application/json", "Content-Type: text/xml; charset=utf-8"));
curl_setopt($ch, CURLOPT_HEADER, FALSE);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, TRUE);
curl_setopt($ch, CURLOPT_URL, $url);

curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($dados));
$result = curl_exec($ch);

$source = array('{', '"', ':', '[', '}', ']', 'result');
$replace = array('', '', '', '', '', '');
$venda = str_replace($source, $replace, $result); //remove os pontos e substitui a virgula pelo ponto

if ($venda != "") {
	
	//echo $venda . "  gerado com sucesso!";
	$_SESSION["itens"] = array();
	echo "<script>alert('Aviso  : ".$venda."!'); window.location.href='welcome.php?Norc=".  $venda."'</script>";
	$_SESSION["idcliente"] = '';

} else {
	// Falha na resposta da API
    $_SESSION["itens"] = array();
    $_SESSION["idcliente"] = '';

    $dadosJson = json_encode($dados);
    $mensagemErro = "Houve um problema ao enviar os dados! \n".
                    "Por favor, entre em contato com o suporte e informe: \n".
                    "Dados enviados:\n" . $dadosJson;

    echo "<script>alert('" . addslashes($mensagemErro) . "'); window.location.href='welcome.php';</script>";

}


/* echo '<pre>';
echo 
echo '</pre>';*/
/*retorno = file_get_contents(".$oi."/".$oi);*/



?>