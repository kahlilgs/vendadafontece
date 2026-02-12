<?php
include('funcao.php');
session_start();


$metodo = "GetJSONCardapioDescricao/";
$val= $_GET['cardapio'];
$dados = array();
$dados = CarregarDados($metodo,$val);
//var_dump($dados);
$i=0;
$j=2;
$tema = "";
print "<table summary='consulta de Cardapio.'  width='100%'>";
print "  <thead>";
print "    <tr>";
print "     <th scope='col'>Cardapio</th> ";
print "     <th scope='col'>Adicionar</th>  ";

print "	 </tr>";
print "  </thead>";
print "  
		  <tfoot>
		    <tr>
		      <td colspan='5'>&nbsp;</td>
		    </tr>
		  </tfoot>";
print "<tbody> ";

foreach ($dados['result'][0] as $v1) {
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
	  $desc = $v2;
	  print "<th scope='row'><br>$v2<br><br></th>";
	}

  $i++;	
}
 
 // if ($_SESSION["idcliente"] != ""){

	 	  print "<td align='center'><br><a href='#itemcardapio' onClick=\"AddItemCard('".$desc."')\"><img src='add.png'></a><br><br></td>";

   //}
 print"</tr> ";
   
}
print" </tbody></table>";	




?>