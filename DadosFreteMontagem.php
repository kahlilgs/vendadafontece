<?php
include('funcao.php');
session_start();

$idsubgrupo = array();
foreach ($_SESSION["itens"] as $elemento) {
    if (isset($elemento['idsubgrupo'])) {
        $idsubgrupo[] = $elemento['idsubgrupo'];
    }
}

$idsubgrupoString = implode(',', array_map(function ($item) {
    return sprintf("'%s'", $item);
}, $idsubgrupo));


$url = $caminho . "GetInfEntregaMontagem/";
$dados = array(
    'IDEMPRESA' => $_SESSION["idempresa"],
    'IDCLIENTE' => $_SESSION["idcliente"],
    'TIPOENTREGA' => $_GET['tipoentrega'],
    'IDSUBGRUPOS' => $idsubgrupoString
);


$ch = curl_init();
curl_setopt($ch, CURLOPT_HTTPHEADER, array("Accept: application/json", "Content-Type: text/xml; charset=utf-8"));
curl_setopt($ch, CURLOPT_HEADER, FALSE);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, TRUE);
curl_setopt($ch, CURLOPT_URL, $url);

curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($dados));
$result = curl_exec($ch);

$response = json_decode($result, true);

if (isset($response['result'])) {
    $val = ['success' => true, 'valores' => $response['result']];
} else {
    $val = ['success' => false, 'message' => 'Nenhum valor foi encontrado'];
}

header('Content-Type: application/json');

// Retornar os dados como JSON
echo json_encode($val);
?>