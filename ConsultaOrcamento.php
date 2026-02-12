<?php
include('funcao.php');

session_start();


$metodo = "GetJSONPOrcamento/";

if ($_GET['empresa'] != ""){

  $sempresa = $_GET['empresa'];
}
else
{
$sempresa = $_SESSION["idempresa"];
}


$val= $_GET['valor']."/".$_SESSION["idvendedor"]."/".$sempresa."/".$_GET['tipodata']; //com vendedor


//sem vendedor 
// $val= $_GET['valor']."/0/".$sempresa."/".$_GET['tipodata'];

//$dados = array();
//$dados = CarregarDados($metodo, $val);
//var_dump($dados);
$i=0;
$j=2;
$tema = "";
print "<div class='caixa'> ";
print "<div class='wrap'>";
print "<header> ";
print "<h1> ";
print "Consulta Vendas";

print "</h1> ";
print "<p>Role para lado para visualizar outras colunas</p>";
print "</header> ";

print "<div class='table-responsive'>";
print "<table class='table table-striped table-bordered table-hover'>";

//print "<table style='font-family: arial; font-size: 12px;'>";
print "  <thead>";
print "    <tr>";
print "     <td>Nª Venda</td>  ";
print "     <td>Cliente</td> ";
print "	    <td>Data Emiss&atilde;o</td>  ";

//print "	  <th scope='col'>Desconto</th>  ";
print "	    <td>Total</td>  ";
//if ($_SESSION["idcliente"] != ""){

//}
print "	 </tr>";
print "  </thead>";
print "<tbody> ";
//print_r($dados);

$dados = json_decode(file_get_contents($caminho."GetJSONPOrcamento/".$val.""),true);
$total = 0;
$count = count($dados['result'][0]);
for ($i = 0; $i < $count; $i++) {

	// if ($j % 2) {
 	//    $trclass = "style='background-color:#ECECDB;'";
	//    //$tema = "class='ui-bar ui-bar-c'";
	// } else	{
 	//    $trclass = "style='background-color:#FFFFFF;'";
	//    //$tema = "class='ui-bar ui-bar-d'";
	// }
	// $j++;

print "<tr> ";

print "<td>".$dados['result'][0][$i]['COD_DAV_PREVENDA']."<br><img src='search.png' onClick=\"VisualizarItens('".$dados['result'][0][$i]['IDVENDA']."', '".$dados['result'][0][$i]['COD_DAV_PREVENDA']."', '".$dados['result'][0][$i]['NOME_PESSOA']."', '".$dados['result'][0][$i]['FORMAPAGAMENTO']."')\"></a></td>";

print "<td style='white-space: initial; padding: 5px;'>".$dados['result'][0][$i]['NOME_PESSOA']."</td>";
print "<td>".$dados['result'][0][$i]['DT_EMISSAO']."</td>";
print "<td>".$dados['result'][0][$i]['TOTAL_LIQUIDO']."</td>";
print"</tr> ";
$total = ($total + $dados['result'][0][$i]['TOTAL_LIQUIDO']);
}

print "  
		  <tfoot>
		    <tr>
		      <td colspan='5'><b>Total :".number_format($total, 2, ',', '.')."</b></td>
		    </tr>
		  </tfoot>";




/*foreach ($dados['result'][0] as $v1) {
	$i=0;
	
	if ($j % 2) {
 	   $trclass = "style='background-color:#ECECDB;'";
	   //$tema = "class='ui-bar ui-bar-c'";
	} else	{
 	   $trclass = "style='background-color:#FFFFFF;'";
	   //$tema = "class='ui-bar ui-bar-d'";
	}
	$j++;
print "<tr $trclass> ";
	




	foreach ($v1 as $v2) {
	
	if($i==0){ 	
	  $numOrc = $v2;
	  print "<th scope='row'><br>$v2<br></th>";

	}
	if($i==1){ 	
	  $cliente = $v2;
	  print "<td><br>$v2<br><br></td>";

	}
	if($i==2){ 	      
	   $dtemisao = $v2;
	   print "<td align='center'><br>$v2<br><br></td>";
	}

	if($i==3){ 	      
     //$descperc = $v2;
     //print "<td align='center'><br>".number_format(moeda($v2), 4, ',', '.')."<br><br></td>";

	}


	if($i==4){ 	      
	//   $desc = $v2;
  	//   print "<td align='right'><br>".number_format(moeda($v2), 2, ',', '.')."<br><br></td>";

	}



	if($i==5){ 	      
	   $valor = $v2;
	   	  print "<td align='right'><br>".number_format(moeda($v2), 2, ',', '.')."<br><br><a href='#' onClick=\"VisualizarItens('".$idvenda."', '".$numOrc."', '".$cliente."')\"><br><img src='search.png'></a></td>";

	}
	
	if ($i==6){
       $idvenda = $v2;	
 	}

	



$i++;	
}
 
 // if ($_SESSION["idcliente"] != ""){

//	 	  print "<td align='center'><a href='#' onClick=\"VisualizarItens('".$idvenda."', '".$numOrc."', '".$cliente."')\"><br><img src='search.png'></a><br><br></td>";

   //}

   
}
*/
print"</tbody></table></div></div>";	 

print" </div>";	

?>