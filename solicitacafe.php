<?php
session_start();
include('funcao.php');
$teste = $_GET['obs'];
$obs = limparString($teste);


if (count($_SESSION["copa"]) == 0){
echo "<script>alert('Sem registro!'); window.location.href='welcome.php'</script>";
}

if ($_SESSION["vendedor"] == ""){
echo "<script>alert('Informe o Vendedor!'); window.location.href='welcome.php'</script>";
}
//echo "SetSolicitarCafe/", $_SESSION["vendedor"]."/".$_SESSION["usu_login"]."/".$obs."/".$_SESSION["copaitens"];
//exit;

$count = count($_SESSION["copa"]);
$j=0;
foreach ($_SESSION["copa"] as $v1) {
    $i = 0;
	foreach ($v1 as $v2) {		 

		  if($i==0){ 	
			$desc = $v2;
    	  }
		  if($i==1){ 	
			$qtd = $v2;
		  }
		$i++; 
	 }
	$j++;  
	

// $quebra = chr(13).chr(10); 
 if ($j == $count){
  $copaitens .=$desc."|".$qtd."|"; 
 }
 else
 {
  $copaitens .=$desc."|".$qtd."|"."&"; 
 }
 
}

//SolicLogin: string; Login: string; ObsCopa: string; DadosFilho: string
$dados = CarregarDados("SetSolicitarCafe/", $_SESSION["vendedor"]."/".$_SESSION["usu_login"]."/".$obs."/".$copaitens);
if ($dados != NULL){
 $_SESSION["copa"] = array();	
 echo "<script>alert('Solicitado com sucesso!'); window.location.href='welcome.php'</script>";
}
else{
echo "<script>alert('houve um problema no envio!'); window.location.href='welcome.php'</script>";
}
?>