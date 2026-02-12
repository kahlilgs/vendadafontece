<?php
//session_start();
include('funcao.php');

$teste = $_GET['obs'];
$obs = limparString($teste);
$desconto = $_GET['desconto'];
$imp = $_GET['imp'];
$midia = $_GET['midia'];
$arquiteto ='';
$nomecli = $_GET['nomecli'];
$contato =  $_GET['contato'];
$fone = $_GET['fone']; 
$email = $_GET['email'];
$tipopag = $_GET['idtipopag']; 
$parc = $_GET['parcela'];
$_SESSION["idempresa"] = $_GET['sidempresa'];
$DataVencimento = $_GET['dataVec'];
$frete = $_GET['vlfrete'];

// echo $DataVencimento;
// exit;


if (count($_SESSION["itens"]) == 0){
echo "<script>alert('Sem registro!'); window.location.href='welcome.php'</script>";
}

if ($_SESSION["vendedor"] == ""){
echo "<script>alert('Informe o Vendedor!'); window.location.href='welcome.php'</script>";
}
//echo "SetSolicitarCafe/", $_SESSION["vendedor"]."/".$_SESSION["usu_login"]."/".$obs."/".$_SESSION["copaitens"];
//exit;


$count = count($_SESSION["itens"]);
$j=0;
foreach ($_SESSION["itens"] as $v1) {
    $i = 0;
	foreach ($v1 as $v2) {		 

		  if($i==0){ 	
			$codigo = $v2;
		  }
		  if($i==1){ 	
			$desc = $v2;
		  }
		  if($i==2){ 	      
			 $qtde = $v2;
		  }
		  if($i==3){ 	      
			$tabela = $v2;
		  }
		  
		  if ($i==4){
    		$fator = $v2;
		  }
		  if($i==5){ 	      
  			 $valor = $v2; 
		  }
		  
		  if($i==6){
		    //$custom = $v2; 
			$custom = 's';
		  }
		  
		$i++; 
	 }
	$j++;  
	

// $quebra = chr(13).chr(10); 
 if ($j == $count){
   $item .=$codigo."|".$desc."|".$qtde."|".$tabela."|".$fator."|".$valor."|".$custom."|"; 
   $TOTALITEM = ($TOTALITEM + $valor);
 }
 else
 {
   $item .=$codigo."|".$desc."|".$qtde."|".$tabela."|".$fator."|".$valor."|".$custom."|"."&"; 
   $TOTALITEM = ($TOTALITEM + $valor);
 }
 
}
if ($desconto ==""){
 $desconto = 0;
}
 $Total =0;
 foreach ($_SESSION["itens"] as $v1) {
 $i =0;   
	foreach ($v1 as $v2) {		 
           if($i==5){ 	      
  			 $Total = ($Total + $v2);

		   }

       $i++;
     }
}
$TotaLiq = (($Total + $frete) - $desconto);

if ($Total != $TOTALITEM) {
	
  echo "<script>alert('houve um problema no total da venda, favor verificar!'); window.location.href='welcome.php'</script>";	
  exit;
} 

$clientenome = clearId($nomecli);
$obsnovo = str_replace('/','-',$obs);
//echo 'novo: '.$obsnovo.'  velho - '.$obs;
//exit;

$pai = $_SESSION["idcliente"]."|".$_SESSION["idempresa"]."|".$_SESSION["idvendedor"]."|".$_SESSION["usu_login"]."|".$obsnovo."|".$imp."|".$desconto."|".$Total."|".$TotaLiq."|".$midia."|".$arquiteto."|".$clientenome."|".$contato."|".$fone."|".$email."|".$frete."|";

$LimiteCred = json_decode(file_get_contents($caminho."GetVerificaLimiteCredito/".$_SESSION["idcliente"]."/".$TotaLiq."/".$_SESSION["idempresa"]),true);


if ($LimiteCred['result'][0]){
$dados = CarregarDados("SetVenda/", $pai."/".$item."/".$tipopag."/".$parc."/".$DataVencimento);

   if ($dados != NULL){
       $Norcamento = $dados['result'][0];
       $_SESSION["itens"] = array();
       echo "<script>alert('Aviso  : ".$Norcamento."!'); window.location.href='welcome.php?Norc=".       $Norcamento."'</script>";
    }
    else{
       echo "<script>alert('houve um problema no envio!'); window.location.href='welcome.php'</script>";
    }


}
else
{

echo "<script>alert('Cliente sem limite de Credito!'); window.location.href='welcome.php'</script>";


}


?>