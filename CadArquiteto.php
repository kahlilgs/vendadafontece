<?php
include('funcao.php');
if ($_SESSION ["usu_login"] == "") {
	  header ( "location: index.php" );
}

$valores .= $_GET['doc'].'|'.limparString($_GET['nomeArq']).'|00000000|SEM LOGRADOURO|SN|PE|SEM CIDADE|SEM BAIRRO|SEM ROTEIRO|'.$_GET['foneArq'].'|SEM CELULAR|'.$_GET['emailArq']."|";

$dados = CarregarDados("SetCadastraCliente/", $valores."/6");

if ($dados != NULL){

list($id,$nome) =  split('[|]', $dados['result'][0]);

	 echo "<script>alert('Cadastrado com sucesso: ".$nome." !'); window.location.href='welcome.php'</script>";

}
