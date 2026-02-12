<?php
include('funcao.php');

session_start();


//$metodo = "GetFinanceiroCliente/";

//$sempresa = $_SESSION["idempresa"];


$val= "2///".$_SESSION["idvendedor"];

//$dados = json_decode(file_get_contents($caminho."GetFinanceiroCliente/".$val.""),true);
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
print "Clientes Vencidos";

print "</h1> ";
print "<p>Role para lado para visualizar outras colunas</p>";
print "</header> ";

print "<div class='table-responsive'>";
print "<table class='table table-striped table-bordered table-hover'>";

// print "<table style='font-family: arial; font-size: 12px;'>";
print "  <thead  class='mudatitulo'>";
print "    <tr>";
print "     <td>Doc.</td>  ";
print "     <td>Cliente</td> ";
print "	    <td>Vencimento</td>  ";
print "	    <td>Valor</td>  ";
print "	 </tr>";
print "  </thead>";

//print_r($dados);
print "<tbody> ";
$dados = json_decode(file_get_contents($caminho."GetFinanceiroCliente/".$val.""),true);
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

print "<td>".$dados['result'][0][$i]['DOCNUMERO']."</td>";
print "<td style='white-space: initial; padding: 5px;'>".$dados['result'][0][$i]['CLIENTE']."</td>";
print "<td>".$dados['result'][0][$i]['DATAVENCIMENTO']."</td>";
//print "<td scope='row'><br>".$dados['result'][0][$i]['SEGPARCELA']."<br></td>";
print "<td>".number_format(($dados['result'][0][$i]['VALORPARCELA']- $dados['result'][0][$i]['VALORPAGO']), 2, ',', '.')."</td>";
//print "<td scope='row'><br>".$dados['result'][0][$i]['VALORPAGO']."<br></td>";
print"</tr> ";
$total = ($total + $dados['result'][0][$i]['VALORPARCELA']);
$totalpg = ($totalpg + $dados['result'][0][$i]['VALORPAGO']);
}

print "  
		  <tfoot>
		    <tr $trclass>
			  <td colspan='4'><b>Saldo:  ".number_format(($total - $totalpg), 2, ',', '.')."</b></td>
		    </tr>
		  </tfoot>";
print "<tbody> ";



print"</tbody></table></div></div>";	 

print" </div>";	


?>