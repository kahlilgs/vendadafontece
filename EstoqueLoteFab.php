<?php
include('funcao.php');  
session_start();
$Estoquelote = json_decode(file_get_contents($caminho . "GetTabEstoqueLoteProdutoFab/".$_GET['codigo']."/".$_GET['empresa'].""), true);


if (isset($Estoquelote['result'][0])) {
    $lotes = $Estoquelote['result'][0];
    $result = ['success' => true, 'lotes' => $lotes];
} else {
    $result = ['success' => false, 'message' => 'Nenhum lote disponível'];
}

header('Content-Type: application/json');

// Retornar os dados como JSON
echo json_encode($result);
?>