<?php
include('funcao.php');

if ($_SESSION["usu_login"] == "") {
    header("location: index.php");
}


$serverUrl = $caminho.'ExecuteSQLMobile';

$CPF = isset($_GET['cpf']) ? $_GET['cpf'] : '';

// Validando as datas e definindo valores padrão se não fornecidos


// Consulta SQL que será enviada ao servidor Delphi
$sqlQuery = "
   SELECT
      P.IDPESSOA,
      P.CPFCNPJ,
      P.NOMEFANTASIA,
      P.RAZAOSOCIAL
   FROM
     PESSOA P
   WHERE
     P.CPFCNPJ = '$CPF'
";

// Adicionando filtro de empresa se `idempresa` for diferente de '0'

// Configurando a requisição para o servidor DataSnap
$data = array(
    'SQLQuery' => $sqlQuery
);

// Inicializando o cURL
$ch = curl_init($serverUrl);

// Configurando as opções do cURL
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

// Executando a requisição e capturando a resposta
$response = curl_exec($ch);

// Verificando se houve algum erro
if ($response === false) {
    die('Erro ao conectar ao servidor DataSnap: ' . curl_error($ch));
}

// Fechando a conexão cURL
curl_close($ch);

// Decodificando o resultado JSON retornado pelo servidor Delphi
$jsonResult = json_decode($response, true);
header('Content-Type: application/json');

// Verificando e imprimindo o resultado
if (isset($jsonResult['result'])) {
    // Retornando o resultado da consulta como JSON
    echo json_encode($jsonResult);
} else {
    // Retornando uma mensagem de erro caso o resultado não esteja presente
    echo json_encode(array("error" => "Nenhum resultado encontrado."));
}
?>
