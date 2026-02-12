<?php
header('Content-Type: application/json');

$cnpj = isset($_GET['cnpj']) ? preg_replace('/[^0-9]/', '', $_GET['cnpj']) : '';

if (strlen($cnpj) !== 14) {
    echo json_encode(['status' => 'ERROR', 'message' => 'CNPJ inválido.']);
    exit;
}

$url = "https://receitaws.com.br/v1/cnpj/{$cnpj}";

// Inicia a biblioteca cURL
$ch = curl_init();

// Define as opções da requisição
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true); // Pede para retornar a resposta como uma string em vez de exibi-la
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true); // Força a verificação do certificado SSL
curl_setopt($ch, CURLOPT_TIMEOUT, 10);          // Tempo máximo de 10s para a requisição

// Executa a requisição
$response = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE); // Pega o código de status (200, 404, etc)

// Verifica se houve algum erro na execução do cURL
if (curl_errno($ch)) {
    // Se houver um erro de cURL (ex: falha de SSL, não conseguiu conectar), retorna uma mensagem de erro
    echo json_encode(['status' => 'ERROR', 'message' => 'Erro de conexão do servidor: ' . curl_error($ch)]);
    curl_close($ch);
    exit;
}

// Fecha a conexão cURL
curl_close($ch);

// Se o código de resposta não for 200 (OK), algo deu errado na API
if ($http_code !== 200) {
    echo json_encode(['status' => 'ERROR', 'message' => "A API externa retornou um erro. Código: {$http_code}"]);
    exit;
}

// Se tudo correu bem, repassa a resposta para o JavaScript
echo $response;

?>