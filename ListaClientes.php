<?php
include('funcao.php');

session_start();


// $metodo = "GetVerificarClienteNome/";

// //$val= "'".$_GET['dados']."'/".$_SESSION["idvendedor"]."";
// $val= $_GET['dados'];
// $val.="/0/0";
	$metodo = "GetVerificarClienteRota/";
	$val= $_GET['dados'];
	//$val.="/".$_SESSION["idvendedor"];
	$val.="/0";
	
$dados = array();
$dados = CarregarDados($metodo, $val);
//var_dump($dados);

$j=2;
$tema = "";

print "<div class='caixa'> ";
print "<div class='wrap'>";
print "<header> ";
print "<h1> ";
print "Consulta de cliente";

print "</h1> ";
//print "<p>Role para lado para visualizar outras colunas</p>";
print "</header> ";

print "<div class='table-responsive'>";
print "<table class='table table-striped table-bordered table-hover'>";


print "  <thead>";
print "    <tr>";
print "     <td>Cpf/Cnpj</td>  ";
print "     <td>Cliente</td> ";
print "	  <td>Fone</td>  ";
//print "	  <th>Celular</th>  ";



print "	 </tr>";
print "  </thead>";
print "<tbody> ";

//print_r($dados);


$count = count($dados['result'][0]);
for ($i = 0; $i < $count; $i++) {
	
	// if ($j % 2) {
 	//    $trclass = "style='background-color:#ECECDB;'";

	// } else	{
 	//    $trclass = "style='background-color:#FFFFFF;'";

	// }
	// $j++;
print "<tr> ";

     if ($dados['result'][0][$i]['DIASABERTO'] <= 7){
	  print "<td>".$dados['result'][0][$i]['CPFCNPJ']."<br><img src='search.png' onClick=\"VisualizarClientes('".$dados['result'][0][$i]['IDPESSOA']."')\"></td>";
	 }
	 else
	 {
	  print "<td>".$dados['result'][0][$i]['CPFCNPJ']."<br><img src='parcela.png' onClick=\"FinanceiroAberto('".$dados['result'][0][$i]['IDPESSOA']."', '".$dados['result'][0][$i]['NOMEFANTASIA']."')\"></td>";
	 
	 }

	
	  $cliente = clearId($v2);
	  print "<td style='white-space: initial; padding: 5px;'>".$dados['result'][0][$i]['CODPESSOA']." - ".$dados['result'][0][$i]['NOMEFANTASIA']."</td>";

	
	   print "<td align='center'>".$dados['result'][0][$i]['FONE']."</td>";

  	   //print "<td align='center'><br>".$dados['result'][0][$i]['CELULAR']."<br><br></td>";


//$FormaPag['result'][0][$i]['ID']
 print"</tr> ";
}

print"</tbody></table></div></div>";	 

print" </div>";


?>