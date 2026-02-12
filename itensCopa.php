<?php
include('funcao.php');
if ($_SESSION ["usu_login"] == "") {
	  header ( "location: index.php" );
 }

if ($_GET['cardapio'] != ""){
  removerItemCopa($_GET['cardapio']);
}

$_SESSION["copaitens"] =  "";


		

print"<hr>";		
		

print "<table summary='itens do orcamento.' width='100%'>
		  <thead>
		    <tr>
		      <th scope='col'>Descri&ccedil;&atilde;o</th>  
		      <th scope='col'>Qtde</th>  
  		      <th scope='col'>Excluir</th>  
		    </tr>
		  </thead>
		  <tfoot>
		    <tr>
		      <td colspan='5'>&nbsp;</td>
		    </tr>
		  </tfoot>
		  <tbody>";
$list = "";		  
$j = 2;		  
foreach ($_SESSION["copa"] as $v1) {
 $i =0; 
 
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

    		  print "<th scope='row'>$v2<br><br></th>";
		  }
		  if($i==1){ 	
			$qtd = $v2;

			print "<td align='center'>$v2<br><br></td>";
		  }
		$i++; 
	   }
	

	 echo "<td align='center'><a href='#copaFecha' data-transition='flip' onClick=\"RemoveItemCopa('".$desc."')\"><img src='delete.png'></a><br><br></td>";
 
 print"</tr> ";	

 $quebra = chr(13).chr(10); 
}

print" </tbody></table>";
print"<hr>";


		
?>
