<?php
session_start();


// Verifica se a variável de sessão 'usu_login' está definida
if ($_SESSION["usu_login"] == "") {
    // Redireciona para a página de login se o usuário não estiver logado
    header("location: index.php");
    exit;
}

// Garante que $_SESSION["itens"] seja um array
if (!isset($_SESSION["itens"]) || !is_array($_SESSION["itens"])) {
    $_SESSION["itens"] = array();
}

// Agora $_SESSION["itens"] com certeza é um array
$index = count($_SESSION["itens"]);
$index++;

// Adicionando o item ao array
$_SESSION["itens"][] = array(
    'codigo' => $_GET['codigo'],
    'descricao' => $_GET['descricao'],
    'qtde' => $_GET['qtde'],
    'tabela' => $_GET['tabela'],
    'fator' => $_GET['fator'],
    'valor' => $_GET['valor'],
    'custom' => $_GET['custom'],
    'idempresa' => $_GET['sidempresa'],
    'nomeEmpresa' => $_GET['nomeEmpresa'],
    'idlote' => $_GET['idlote'],
    'DescLote' => $_GET['DescLote'],
    'Index' => $index,
    'idsubgrupo' => $_GET['idsubgrupo'],
    'flagfoto' => $_GET['flagfoto'],
    'fabrica' => $_GET['fabrica'],
    'flagdinheiro' => $_GET['flagdinheiro'],
    'ValorMontagem' => $_GET['ValorMontagem']
);

// Redirecionamento com base no valor de ok
switch ($_GET['ok']) {
    case 0:
        echo "<script>window.location.href='welcome.php#consproduto'; alert('Item adicionado');</script>";
        break;
    case 1:
        echo "<script>window.location.href='welcome.php#orcamento'; alert('Item adicionado');</script>";
        break;
    default:
        echo "<script>window.location.href='welcome.php'</script>";
        break;
}

?>