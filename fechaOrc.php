<?php
include('funcao.php');
session_start();

if (count($_SESSION["itens"]) == 0) {
    echo json_encode(['error' => true, 'message' => 'Sem registro!']);
    exit;
}

if ($_SESSION["vendedor"] == "") {
    echo json_encode(['error' => true, 'message' => 'Informe o Vendedor!']);
    exit;
}

$desconto = isset($_GET['desconto']) ? $_GET['desconto'] : 0;
$vlrMontagem = isset($_GET['vlrMontagem']) ? $_GET['vlrMontagem'] : 0;
$frete = isset($_GET['vlfrete']) ? $_GET['vlfrete'] : 0;  
$obs = isset($_GET['obs']) ? limparString($_GET['obs']) : '';
$midia = isset($_GET['midia']) ? $_GET['midia'] : '';
$nomecliente = isset($_GET['nomecli']) ? $_GET['nomecli'] : '';
$pagamentos = isset($_GET['pagamentos']) ? json_decode(urldecode($_GET['pagamentos']), true) : [];
$frete = str_replace(',', '.', $frete);
$arquiteto = isset($_GET['arquiteto']) ? $_GET['arquiteto'] : '';

if (empty($pagamentos)) {
    echo json_encode(['error' => true, 'message' => 'Nenhum pagamento recebido.']);
    exit;
}

// Inicializa a variável para a soma dos pagamentos
$somaPagamentos = 0;

// Processamento dos pagamentos
foreach ($pagamentos as $pagamento) {
    // Acesso aos dados do pagamento
    $idForma = $pagamento['idForma'];
    // --- INÍCIO DA ALTERAÇÃO ---
    // 18/07/2025 - CORREÇÃO: Revertido para 'valor', conforme solicitado
    $valor = $pagamento['valor'];
    // --- FIM DA ALTERAÇÃO ---
    $parcela = $pagamento['parc'];

    // Soma o valor dos pagamentos
    $somaPagamentos += $valor;
}

$Total = 0;
foreach ($_SESSION["itens"] as $valor) {   
    $Total += $valor['valor'];  
}

// Calcula o valor total líquido
$TotaLiq = ($Total + $frete + $vlrMontagem) - $desconto;

// Validação para garantir que o valor total da venda seja igual à soma dos pagamentos
if (abs($somaPagamentos - $TotaLiq) > 0.01) {
    echo json_encode(['error' => true, 'message' => 'Erro: O valor total da venda (' . number_format($TotaLiq, 2, ',', '.') . ') não é igual à soma dos pagamentos (' . number_format($somaPagamentos, 2, ',', '.') . ')!']);
    exit;
}

$url = $caminho . "SetGravaVendaUnica/";

$dados = [
    'IDEMPRESA' => $_SESSION["idempresa"],
    'IDCLIENTE' => $_SESSION["idcliente"],
    'IDVENDEDOR' => $_SESSION["idvendedor"],
    'LOGIN' => $_SESSION["usu_login"],
    'DESCONTO' => $desconto,
    'IDMIDIA' => $midia,
    'ARQUITETO' => $arquiteto,
    'CONTATO' => '',
    'FONECONTATO' => '',
    'CONT_EMAIL' => '',
    'PAGAMENTOS' => json_encode($pagamentos),
    'NPARC' => $_GET['parcela'],
    'VLRMONTAGEM' => $vlrMontagem,
    'FRETE' => $frete,
    'TOTALBRUTO' => $Total, 
    'TIPOENTREGA' => $_GET['tipoentrega'],
    'TOTAL' => $TotaLiq,
    'OBS' => $obs,
    'DTPREVENTREGA' => $_GET['dtentrega'],
    'Itens' => json_encode($_SESSION["itens"])
];

$ch = curl_init();
curl_setopt($ch, CURLOPT_HTTPHEADER, array("Accept: application/json", "Content-Type: application/json; charset=utf-8"));
curl_setopt($ch, CURLOPT_HEADER, FALSE);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, TRUE);
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($dados));
$result = curl_exec($ch);

if ($result === false) {
    echo json_encode(['error' => true, 'message' => 'Erro ao enviar os dados para o servidor!']);
    exit;
}

// Extrair o número da venda do resultado usando substituição de string
$source = array('{', '"', ':', '[', '}', ']', 'result');
$replace = array('', '', '', '', '', '', '');
$venda = str_replace($source, $replace, $result);

$venda = trim($venda);

if (!empty($venda)) {
    $_SESSION["itens"] = array();
    $_SESSION["idcliente"] = '';
    $_SESSION['latitude'] = '';
    $_SESSION['longitude'] = '';
    
    // 18/07/2025 - CORREÇÃO: Padronizando a resposta de sucesso
    echo json_encode(['error' => false, 'message' => ' ' . $venda . ' ']);

} else {
    echo json_encode(['error' => true, 'message' => 'Houve um problema no envio!']);
}
?>