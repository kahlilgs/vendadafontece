<?php
include 'funcao.php';
session_start();
$codigo = $_GET["codigo"];


$i=0;
$j=2;
$tema = "";

print "<div class='caixa'> ";
print "<div class='wrap'>";
print "<header> ";
print "<h1> ";
print "Estoque do Produto";

print "</h1> ";
print "<p>Role para lado para visualizar outras colunas</p>";
print "</header> ";

print "<div class='table-responsive'>";

print "<table class='table table-striped table-bordered table-hover'>";
print "  <thead class='mudatitulo'>";
print "    <tr>";
print "     <td>Empresa</td>  ";
print "     <td>Estq. Total</td> ";
print "	 </tr>";
print "  </thead>";

// print "  
// 		  <tfoot>
// 		    <tr>
// 		      <td colspan='2'><br><a href='#resultprod'><img src='back.png'></a></td>
// 		    </tr>
// 		  </tfoot>";
// print "<tbody> ";

$estoque = json_decode(file_get_contents("{$caminho}GetTabEstoqueProdutoComLote/{$codigo}"), true);

// echo $caminho."GetTabEstoqueProduto/".$codigo;
// exit;


$count = (isset($estoque['result'][0]) && is_array($estoque['result'][0])) ? count($estoque['result'][0]) : 0;
for ($i = 0; $i < $count; $i++) {

	// if ($j % 2) {
 	//    $trclass = "style='background-color:#ECECDB;'";

	// } else	{
 	//    $trclass = "style='background-color:#FFFFFF;'";

	// }
	// $j++;
	$qtdestq = (float) $estoque['result'][0][$i]['DISPONIVEL'];
	if ($qtdestq  > 0) {
	print "<tr> ";
    print "<td><b>".$estoque['result'][0][$i]['NOMEFANTASIA']."</b></td>";
	print "<td><b>".$estoque['result'][0][$i]['DISPONIVEL']."</b></td>";
	print"</tr> ";

	$disponivel = floatval($estoque['result'][0][$i]['DISPONIVEL']);
	

    
	$lotes = isset($estoque['result'][0][$i]['LOTES']) && is_array($estoque['result'][0][$i]['LOTES']) ? $estoque['result'][0][$i]['LOTES'] : [];

	if ($disponivel > 0 && is_array($lotes) && !empty($lotes)) {
	print"<tr>";	
	print "<td colspan='2' ><b><span align = 'center'>&nbsp;&nbsp;&nbsp;&nbsp;Opções de Estoque</span></b></td>";
	print"</tr>";
		

	   for ($j = 0; $j < count($lotes); $j++) {
		$QtdeLote =  floatval($lotes[$j]['QTDE']);


		  echo "<tr>
				<td>&nbsp;&nbsp;&nbsp;&nbsp;{$lotes[$j]['DESC_LOTE']}</td>";

		  echo "        <td>{$lotes[$j]['QTDE']}</td>"; 		
	
		}
	print"<tr>";	
	print "<td colspan='2' ><hr style= 'width: 100%;  margin-left: auto;  margin-right: auto; border-width: 1px; border-color: black;' ></td>";
	print"</tr>";
	}

  
  }

}
print"</tbody></table></div></div>";	 

print" </div>";


