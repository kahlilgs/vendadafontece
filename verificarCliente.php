<?php

include('funcao.php');

$id = $_GET['idpessoa'];
//$vendasLast = array();
 


//echo $caminho."GetJSONUltimasVendasCliente/".$_GET['idpessoa']; http://localhost:8090/vendasfkori/verificarCliente.php?idpessoa={CE0E7BD3-BDD9-4CB3-97A5-41CAFB85E0BD}
//$vendasLast = json_decode(file_get_contents($caminho."GetJSONUltimasVendasCliente/".$_GET['idpessoa']),true);
$texto = '';



if ($id != "") {

	$dados = CarregarDados("GetVerificarClienteWeb/", $id);

	//print_r($dados['result'][0][0]);
	// exit;

	 //echo count($dados['result'][0]);
	//  	exit;
		
	$i = 0;

	// echo $dados['result'][0][$i]['RG'];
	// exit;		

	if ($dados != NULL) {
		//$ver = explode('|', $dados['result'][0]);


		//print_r($ver); 

		///list($id, $nome, $cep, $logradouro, $numero, $bairro, $cidade, $uf, $fone, $celular, $email, $cnpj, $roteiro, $obscliente, $razao, $Idempresacad, $DiasAberto, $Dtnasc, $faceinstagram,$complemento) = $ver;

		
	

		if (count($dados['result'][0]) > 0 ) {
			session_start();

			// print_r($dados);
			// exit;
		
		
			$data = DateTime::createFromFormat("d/m/Y", $dados['result'][0][$i]['DATANASC']);

			if ($data instanceof DateTime) {
				$dataFormatada = $data->format("Y-m-d");
			} else {
				// Tratar o caso em que a data não pode ser convertida corretamente
				$dataFormatada = ""; // Ou outro valor padrão apropriado
			}


			$_SESSION["idcliente"] = $dados['result'][0][$i]['IDPESSOA'];
			$_SESSION["nomecliente"] = clearId($dados['result'][0][$i]['NOMEFANTASIA']);
			$_SESSION["cnpjcpf"] = $dados['result'][0][$i]['CPFCNPJ'];

			$_SESSION["ClienteDados"] = array(
				"ID" => $dados['result'][0][$i]['IDPESSOA'],
				"NOME" => $dados['result'][0][$i]['NOMEFANTASIA'],
				"CEP" => $dados['result'][0][$i]['CEP'],
				"LOGRADOURO" => $dados['result'][0][$i]['LOGRADOURO'],
				"NUMERO" => $dados['result'][0][$i]['NUMERO'],
				"BAIRRO" => $dados['result'][0][$i]['NOMEBAIRRO'],
				"CIDADE" => $dados['result'][0][$i]['NOMECIDADE'],
				"UF" =>  $dados['result'][0][$i]['UF'],
				"FONE" => $dados['result'][0][$i]['FONE'],
				"CELULAR" => $dados['result'][0][$i]['CELULAR'],
				"EMAIL" => $dados['result'][0][$i]['EMAIL'],
				"CNPJ" => $dados['result'][0][$i]['CPFCNPJ'],
				"ROTEIRO" => $dados['result'][0][$i]['ROTEIROENTREGA'],
				"OBS" => $dados['result'][0][$i]['OBSERVA'],
				"RAZAO" => $dados['result'][0][$i]['RAZAOSOCIAL'],
				"IDEMPESACAD" => $dados['result'][0][$i]['IDEMPRESA_CAD'],
				"DTNASC" => $dataFormatada,
				"FACEINSTAGRAM" => $dados['result'][0][$i]['FACEBOOK'],
				"COMPLEMENTO" => $dados['result'][0][$i]['COMPLEMENTO'],
				"RG" => $dados['result'][0][$i]['RG'],
				"FLAGCPF" => '1'
			);

			//   if ((int)$DiasAberto > 13) {
			// 	echo "<script>alert('Cliente com financeiro em aberto!'   Valor em aberto: {$ValorAberto}); window.location.href='welcome.php#ClientCad'</script>";   
			//   }
			//   else{
				// print_r($_SESSION["ClienteDados"]);
				// exit;
					


			echo "<script>alert('Ok cliente foi selecionado!'); window.location.href='welcome.php#ClientCad'</script>";
			//	 }
		}

	}
}

?>