<?php
include('funcao.php');
session_start();

if (!isset($_SESSION["usu_login"])) {
    // Responde com 403 se a sessão não estiver ativa
    http_response_code(403);
    echo json_encode(['error' => 'Usuário não autenticado.']);
    exit;
}

$dtentrega = $_GET['dtentrega'] ?? null;
if (!$dtentrega) {
    http_response_code(400);
    echo json_encode(['error' => 'Data de entrega não fornecida.']);
    exit;
}

$qtdentrega = json_decode(file_get_contents($caminho . "GetQtdEntregas/" . $dtentrega), true) ?? 0;
echo json_encode(['result' => [$qtdentrega]]);
?>
