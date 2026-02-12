<?php
include('funcao.php');


$valores= $_GET['username']."/".$_GET['password'];
$dados = array();
$dados = CarregarDados("GetValidaLogin/",$valores);
//  print_r($dados);
//  EXIT;
if ($dados != NULL){
$ver = explode('|', $dados['result'][0]);
list($codigo, $login, $idempresa, $idvendedor, $vendedor, $cliBalcao, $percDescUser) =  $ver;

   if ($login != "" && $idvendedor != ""){
		session_start();
		$_SESSION["usu_login"] = $login;
		$_SESSION["idempresa"] = $idempresa;
		$_SESSION["idvendedor"] = $idvendedor;
		$_SESSION["vendedor"] = $vendedor;
		$_SESSION["percDescUser"] = $percDescUser;

		//echo $cliBalcao;

    	// $Cliente = json_decode(file_get_contents($caminho."GetRetornaCliente/".$cliBalcao.""),true);
		// $_SESSION["idcliente"] = $Cliente['result'][0][0]['IDPESSOA'];
        // $_SESSION["nomecliente"] = $Cliente['result'][0][0]['NOMEFANTASIA'];
		// $_SESSION["cnpjcpf"] = $Cliente['result'][0][0]['CPFCNPJ'];

		$_SESSION["itens"] = array();
		
		// echo "<BR>";

		// print_r($Cliente);
		// echo "<BR>";
		// echo $ver;

		// exit;

		

        //echo "<script>window.location.href='CarregarTabDesc.php'</script>";
		header('welcome.php');
		echo "<script>window.location.href='welcome.php'</script>";
    }
	else
	{
    	echo "<script>window.location.href='index.php'</script>";	
	}

}

?>