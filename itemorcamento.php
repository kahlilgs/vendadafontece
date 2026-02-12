<?php
include('funcao.php');
if ($_SESSION ["usu_login"] == "") {
	  header ( "location: index.php" );
 }

//  print $_GET['index'];
//  exit;

if ($_GET['index'] != ""){
  removerItem($_GET['index']);
}

echo "<script>alert('Item Excluido!'); window.location.href='welcome.php#orcamento'</script>";

// $valor =0.00;

//  foreach ($_SESSION["itens"] as $v1) {
//  $i =0;   
// 	foreach ($v1 as $v2) {		 
//            if($i==5){ 	      
//   			 $valorTotal = ($valorTotal + $v2);
// 		   }

//        $i++;
//      }
// }
// $totalitens = count($_SESSION["itens"]);


// print "<table summary='orcamento.' width='100%' border='0'>";

// print 	"<thead>
// 		    <tr>
// 		      <th scope='col'>Total</th>  
// 		      <th scope='col'>Vendedor</th>  
// 		      <th scope='col'>Qtde Itens</th>  
// 		    </tr>
// 		  </thead>";
// print	"<tfoot>
// 		    <tr>
// 		      <td colspan='5'>&nbsp;</td>
// 		    </tr>
// 		  </tfoot>";
		  
// print "  <tbody>
// 		  <tr>";
// print "	  <th scope='row'>".number_format($valorTotal, 2, ',', '.')."</th>
// 		    <td align='center'><b>".$_SESSION["vendedor"]."</b></td>";
// print "	  <td align='center'><b>$totalitens</b></td>
// 		  </tr>";		  

// print"  </tbody>
// 		</table>";
		

// print"<hr>";		
		

// print "<table summary='itens do orcamento.' width='100%'>
// 		  <thead>
// 		    <tr>
// 		      <th scope='col'>Codigo</th>  
// 		      <th scope='col'>Descri&ccedil;&atilde;o</th>  
// 		      <th scope='col'>Qtde</th>  
//   		      <th scope='col'>Vl. Tot.</th>  
//   		      <th scope='col'>Excluir</th>  
// 		    </tr>
// 		  </thead>
// 		  <tfoot>
// 		    <tr>
// 		      <td colspan='5'>&nbsp;</td>
// 		    </tr>
// 		  </tfoot>
// 		  <tbody>";
// $list = "";		  
// $j = 2;		  
// foreach ($_SESSION["itens"] as $v1) {
//  $i =0; 
 
//  	if ($j % 2) {
//  	   $trclass = "style='background-color:#ECECDB;'";
// 	   //$tema = "class='ui-bar ui-bar-c'";
// 	} else	{
//  	   $trclass = "style='background-color:#FFFFFF;'";
// 	   //$tema = "class='ui-bar ui-bar-d'";
// 	}
// 	$j++;
// print "<tr $trclass> ";  
// 	foreach ($v1 as $v2) {		 

// 		  if($i==0){ 	
// 			$codigo = $v2;
// 			//echo "<div class='ui-block-a'>$v2</div>";
//     		  print "<th scope='row'>$v2<br><br></th>";
// 		  }
// 		  if($i==1){ 	
// 			$desc = $v2;
// 			//echo "<div class='ui-block-b'>$v2</div>";
// 			print "<td>$v2<br><br></td>";
// 		  }
// 		  if($i==2){ 	      
// 			 $qtde = $v2;
// //			echo "<div class='ui-block-c'>$v2</div>"; 
// 			print "<td align='center'>$v2<br><br></td>";
// 		  }
// 		  if($i==3){ 	      

// 			$tabela = $v2;
// 		  }
		  
// 		  if ($i==4){
		    
// 			$fator = $v2;
// 		  }
// 		  if($i==5){ 	      
//   			 $valor = $v2; 
// 			// echo "<div class='ui-block-d'>$v2</div>";
// 			print "<td align='center'>".number_format($v2, 2, ',', '.')."<br><br></td>";
// 		  }
		  
// 		  if($i==6){
// 		    $custom = $v2; 
// 		  }
          


// 	//	 echo $v2." ; ";
// 	//	 if ($i == 5){ echo "<br>";}
// 		$i++; 
// 	   }
	
// //print"<a href='#orcamento' data-role='button' data-icon='delete' data-iconpos='notext'></a>";
// 	 echo "<td align='center'><a href='#orcamento' data-transition='flip' onClick=\"RemoveItem('".$codigo."')\"><img src='delete.png'></a><br><br></td>";
 
//  print"</tr> ";	 
// //$list .= $codigo."|".$desc."|".$qtde."|".$tabela."|".$fator."|".$valor."|".$custom."".chr(13);
// }
// //print " </div> ";
// // 		  echo $list;
// //		  exit;

// print" </tbody></table>";
// print"<hr>";

// print "<input type='hidden' name='totalgeral' id='totalgeral' value='".$valorTotal."' />";

		
?>
