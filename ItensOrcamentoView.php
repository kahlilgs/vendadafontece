<?php
include('funcao.php');
session_start();


$metodo = "GetJSONPOrcamentoItens/";

$val= $_GET['idvenda'];
$codOrc =  $_GET['codorc'];



$dados = array();
$dados = CarregarDados($metodo, $val);
//var_dump($dados);
$i=0;
$j=2;
$tema = "";
print "<div class='caixa'> ";
print "<div class='wrap'>";
print "<header> ";
print "<h1> ";
print "Item da Venda :&nbsp; ".$_GET['codorc']." - ".$_GET['nome'];

print "</h1> ";
print "<p>Role para lado para visualizar outras colunas</p>";
print "</header> ";

print "<div class='table-responsive'>";
print "<table class='table table-striped table-bordered table-hover'>";

//print "<table style='font-family: arial; font-size: 12px;'>";
print "  <thead>";
// print "       <tr>";
// print "  		   <td colspan='2'><b></b></td>";
// print "  		</tr> ";
// print "       <tr>";
// print "  		   <td colspan='2'><b>Forma Pagamento :&nbsp;<font color='#FF0000'> ".$_GET['formapag']."</font></b></td>";
// print "  		</tr> ";

print "    <tr>";
print "     <td>Codigo</td>  ";
print "     <td>Produto</td> ";
print "	    <td>Qtde</td>  ";
print "	    <td>Valor Unit.</td>  ";
print "	    <td>Total</td>  ";
print "	 </tr>";
print "  </thead>";
// print "  
// 		  <tfoot>
// 		    <tr>
// 		      <td><!--<a href='#resConsOrc'><br><img src='back.png'>--></td>
// 			  <td>&nbsp;</td>			  
// 			  <td><div id='print'></div></td>
// 		    </tr>
// 		  </tfoot>";
print "<tbody> ";

//print_r($dados);

foreach ($dados['result'][0] as $v1) {
	$i=0;
	
	// if ($j % 2) {
 	//    $trclass = "style='background-color:#ECECDB;'";
	//    //$tema = "class='ui-bar ui-bar-c'";
	// } else	{
 	//    $trclass = "style='background-color:#FFFFFF;'";
	//    //$tema = "class='ui-bar ui-bar-d'";
	// }
	// $j++;
print "<tr> ";
	
	foreach ($v1 as $v2) {
	if($i==0){ 	

	  print "<td scope='row' align='center'>$v2</td>";
	}
	if($i==1){ 	

	  print "<td style='white-space: initial; padding: 5px;'>$v2</td>";
	}
	if($i==2){ 	      

	   print "<td align='center'>$v2</td>";
	}
	if($i==3){ 	      

	   	  print "<td align='center' >".number_format(moeda($v2), 2, ',', '.')."</td>";

	}
	
	if ($i==4){
       $idvenda = $v2;
       print "<td align='center' >".number_format(moeda($v2), 2, ',', '.')."</td>";	   
 	}


$i++;	
}
 


// print "<td align='center'><a href='#' onClick=\"VisualizarItens('".$idvenda."')\"><br><img src='search.png'></a><br><br></td>";


 print"</tr> ";
   
}


print"</tbody></table></div></div>";	 

print" </div>";

?>