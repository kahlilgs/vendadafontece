<?php
include('funcao.php');
$metodo = "GetJSONPromocao/";
$valores = $_SESSION["idempresa"];
$dados = array();
$dados = CarregarDados($metodo,$valores);


print "<div class='caixa'> ";
print "<div class='wrap'>";
print "<header> ";
print "<h1> ";
print "Promoção";

print "</h1> ";
print "<p>Role para lado para visualizar outras colunas</p>";
print "</header> ";

print "<div class='table-responsive'>";
print "<table class='table table-striped table-bordered table-hover'>";

//print "<table summary='consulta de produto.'  width='100%'>";

print "  <thead>";
print "    <tr>";
print "     <td>Codigo</td>  ";
print "     <td>Descricao</td> ";
print "	    <td>Preco</td>  ";
print "	    <td>Data incio</td>  ";
print "	    <td>Data Fim</td>  ";

print "	 </tr>";
print "  </thead>";
// print "  
// 		  <tfoot>
// 		    <tr>
// 		      <td colspan='5'>&nbsp;</td>
// 		    </tr>
// 		  </tfoot>";
print "<tbody> ";

foreach ($dados['result'][0] as $v1) {
	$i=0;
	
	// if ($j % 2) {
 	//    $trclass = "style='background-color:#ECECDB;'";
	   
	// } else	{
 	//    $trclass = "style='background-color:#FFFFFF;'";
	   
	// }
	// $j++;

  print "<tr> ";
	
	foreach ($v1 as $v2) {
	
	 if($i==0){ 	
	  $codigo = $v2;
	  print "<td>$codigo</td>";
	  }

	 if($i==1){ 	
	  $desc = $v2;
	  print "<td style='white-space: initial; padding: 5px;'>$desc</td>";
	 }
	 
	 if($i==2){ 	      
       $preco = $v2;
	   print "<td>$preco</td>";
	 }
	
	//  if($i==3){ 	      
	//    $qtde = $v2;
	//    	  print "<td>$qtde</td>";
	//  }
	 
	 if($i==4){ 	       
		 $dtini = $v2; 
		  print "<td>$dtini</td>";
	}

	if($i==5){ 	       
		 $dtfim = $v2; 
		  print "<td>$dtfim</td>";

	}

   $i++;	
  }
 
 print"</tr> ";
   
}
print"</tbody></table></div></div>";	 

print" </div>";	

?>