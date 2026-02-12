<?php
include('funcao.php');
if ($_SESSION["usu_login"] == "") {
    header("location: index.php");
}

$url = $caminho . "SetCadastraClienteWeb/";

//$dtNasc = implode("-", array_reverse(explode("/", $_GET['dtnasc'])));

if (!empty($_GET['dtnasc'])) {
    // If 'dtnasc' is not empty, process the date
    $dtNasc = implode("-", array_reverse(explode("/", $_GET['dtnasc'])));
} else {
    // If 'dtnasc' is empty, set a default date
    $dtNasc = '1890-01-01';
}


$valores = array(
    'cpfcnpj' => $_GET['cpfcnpj'],
    'nome' => limparString($_GET['nome']),
    'cep' => $_GET['cep'],
    'logradouro' => limparString($_GET['logradouro']),
    'numero' => limparString($_GET['numero']),
    'uf' => limparString($_GET['uf']),
    'cidade' => limparString($_GET['cidade']),
    'bairro' => limparString($_GET['bairro']),
    'roteiro' => limparString($_GET['roteiro']),
    'fone' => $_GET['fone'],
    'celular' => $_GET['celular'],
    'email' => $_GET['email'],
    'razao' => limparString($_GET['razao']),
    'dtNasc' => $dtNasc,
    'tipo' => '3',
    'complemento' => limparString($_GET['complemento']),
    'instagram' => limparString($_GET['instagram']),
    'RG' => limparString($_GET['RG'])
);
// echo $url;
// echo json_encode($valores);
// exit;

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url); // Substitua 'URL_DA_API_AQUI' pela URL real da API que você está usando
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, array(
    "Accept: application/json",
    "Content-Type: text/xml; charset=utf-8"
));

curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($valores) );

$response = curl_exec($ch);
curl_close($ch);

if ($response != NULL) {
    $dados = json_decode($response, true);

    if (isset($dados['result'][0])) {
        list($id, $nome) = explode('|', $dados['result'][0]);

        if ($id != "" && $nome != "") {
            session_start();
            $_SESSION["idcliente"] = $id;
            $_SESSION["nomecliente"] = $nome;
            echo "<script>alert('Atualizado com sucesso!'); window.location.href='welcome.php'</script>";
        }
    }
}
?>

