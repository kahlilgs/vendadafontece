<?php
include('funcao.php');

session_start();


$metodo = "GetFinanceiroAbertoCliente/";



$dados = array();
$dados = CarregarDados($metodo, $_GET['idcliente']);
//var_dump($dados);

$j=2;
$tema = "";

print "<div class='caixa'> ";
print "<div class='wrap'>";
print "<header> ";
print "<h1> ";
print $_GET['cliente'];

print "</h1> ";
print "<p>Role para lado para visualizar outras colunas</p>";
print "</header> ";

print "<div class='table-responsive'>";
print "<table class='table table-striped table-bordered table-hover'>";

// print "<table summary='TITULOS EM ABERTO.'>";
print "  <thead>";
// print "     <tr>
// 		      <td colspan='5'>PARCELAS EM ABERTO : <b>".$_GET['cliente']."</b></td>
// 		    </tr>";

print "    <tr>";
print "     <td>Documento<br>Parcela</td>  ";
print "     <td>Vencimento</td> ";
print "	    <td>Valor Aberto</td>  ";
print "	    <td>Valor Pago</td>  ";
print "	   </tr>";

print "  </thead>";

// print "  
// 		  <tfoot>
// 		    <tr>
// 		      <td colspan='5'>&nbsp;</td>
// 		    </tr>
// 		  </tfoot>";

print "<tbody> ";

$count = 0;
$count = count($dados['result'][0]);
 for ($i = 0; $i < $count; $i++) {
	
// 	if ($j % 2) {
//  	   $trclass = "style='background-color:#ECECDB;'";

// 	} else	{
//  	   $trclass = "style='background-color:#FFFFFF;'";

// 	}
// 	$j++;
print "<tr> ";


	  print "<td>Doc.: ".$dados['result'][0][$i]['DOCNUMERO']."<br>Parc. ".$dados['result'][0][$i]['SEGPARCELA']."</td>";

	
	  $cliente = clearId($v2);
	  print "<td>".$dados['result'][0][$i]['DATAVENCIMENTO']."</td>";

	
	   print "<td class='right'>".number_format($dados['result'][0][$i]['VALORPARCELA'], 2, ',', '.')."</td>";

  	   print "<td class='right'>".number_format($dados['result'][0][$i]['VALORPAGO'], 2, ',', '.')."</td>";

$total =  ($total + $dados['result'][0][$i]['VALORPARCELA']);
$totalPago = ($totalPago + $dados['result'][0][$i]['VALORPAGO']);

//$FormaPag['result'][0][$i]['ID']
 print"</tr> ";
}

$saldo = ($total - $totalPago);
print "  
		  <tfoot>
		    <tr>
		      <td colspan='5'><b>Total em Aberto:  ".number_format($saldo, 2, ',', '.')."</b></td>
		    </tr>
		  </tfoot>";


// print "<tr> ";
// print "<td colspan='5'><b>TOTAL EM ABERTO: </b> ".number_format($saldo, 2, ',', '.')."</td>";
//  print"</tr> ";

print"</tbody></table></div></div>";	 

print" </div>";
?>