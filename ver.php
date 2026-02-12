<?php
include('funcao.php');
session_start();



$i=0;
$j=2;
$tema = "";
print "<table summary='Consulta de cliente.'  width='100%'>";
print "  <thead>";
print "    <tr>";
print "     <th scope='col'>Empresa</th>  ";
print "     <th scope='col'>Estoque</th> ";
print "	 </tr>";
print "  </thead>";
print "  
		  <tfoot>
		    <tr>
		      <td colspan='2'><br><a href='#resultprod'><img src='back.png'></a></td>
		    </tr>
		  </tfoot>";
print "<tbody> ";

$estoque = json_decode(file_get_contents($caminho."GetVisualizarEstoque/".$_SESSION["idempresa"]."/"."120"),true);

//var_dump($estoque);

echo "<br>";

//echo $caminho."GetVisualizarEstoque/".$_SESSION["idempresa"]."/"."120";
//print_r($estoque);


//var_dump($estoque['result'][0]);
//echo "<br>";

//var_dump($estoque['result']);
echo "<br>";

$count = count($estoque['result'][0]);

for ($i = 0; $i < $count; $i++) {

	
	if ($j % 2) {
 	   $trclass = "style='background-color:#ECECDB;'";

	} else	{
 	   $trclass = "style='background-color:#FFFFFF;'";

	}
	$j++;
	print "<tr $trclass> ";
//	$estoque['result'][0][$i]['IDPESSOA']

    print "<th scope='row'><br>".$estoque['result'][0][$i]['EMPRESA']."<br><br></th>";
	print "<td><br>".$estoque['result'][0][$i]['ESTOQUE']."<br><br></td>";
	print"</tr> ";
}
print" </tbody></table>";


?>