<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
include('funcao.php');
session_start();

if ($_GET['tipo']==1){
  $metodo = "GetJSONProdutoCodigo/";
}
else{
  $metodo = "GetJSONProdutoDescricao/";
}


$val= $_GET['valor']."//0//".$_SESSION["idempresa"];
//$val= $_GET['valor']."//0/".$_SESSION["idcliente"]."/".$_SESSION["idempresa"];
//$val= $_GET['valor']."/"."/0//0";
$dados = array();
$dados = CarregarDados($metodo,$val);
//var_dump($dados);
$troca = array('/',',', '.','Ç',"'");
$trocapor = array(' ',' ', ' ','C','');

$i=0;
$j=2;
$tema = "";

print "<div class='caixa'> ";
print "<div class='wrap'>";
print "<header> ";
print "<h1> ";
print "Consulta de Produto";

print "</h1> ";
print "<p>Role para lado para visualizar outras colunas</p>";
print "</header> ";

print "<div class='table-responsive'>";
print "<table class='table table-striped table-bordered table-hover'>";

//print "<table summary='consulta de produto.'  width='100%'>";
print "  <thead class='mudatitulo'>";
print "    <tr>";
print "     <td>Imagem</td>  ";
print "     <td>Codigo</td>  ";
print "     <td>Descricao</td> ";
print "	    <td>Preco</td>  ";
print "	    <td>Estoque</td>  ";
print "	    <td>Add</td>  ";
//if ($_SESSION["idcliente"] != ""){
//   print " <th scope='col'>Adicionar</th>  ";
//   print " <th scope='col'>Ver Estq</th>  ";
//}
print "	 </tr>";
print "  </thead>";
// print "  
// 		  <tfoot>
// 		    <tr>
// 		      <td colspan='5'>&nbsp;</td>
// 		    </tr>
// 		  </tfoot>";
 print "<tbody> ";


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

  $estoque = (float)$dados['result'][0][$i]['ESTOQUE'];

print "<tr> ";

print "<td>";
if ($dados['result'][0][$i]['FLAG_FOTOS'] > 0) {
    // Se houver imagem, obtem a imagem em base64 usando a função getImagemBase64
    $imagemBase64 = getImagemBase64($caminho, $dados['result'][0][$i]['CODPRODUTO']);
    if (!empty($imagemBase64)) {
        // Exibe a imagem em miniatura com tamanho reduzido
        print "<img src='data:image/jpeg;base64," . $imagemBase64 . "' alt='Imagem' class='img-thumbnail' style='max-width: 90px; max-height: 90px;' onClick=\"ExebirImagem('".$dados['result'][0][$i]['CODPRODUTO']."','".$dados['result'][0][$i]['DESC_COMPLETA']."')\">";
    } else {
        // Se não houver imagem disponível, exibe uma imagem padrão
        print "<img src='imagem_padrao.png' alt='Imagem Padrão' class='img-thumbnail' style='max-width: 90px; max-height: 90px;'>";
    }
} else {
    // Se não houver imagem disponível, exibe uma imagem padrão
    print "<img src='imagem_padrao.png' alt='Imagem Padrão' class='img-thumbnail' style='max-width: 90px; max-height: 90px;'>";
}
print "</td>";

 //  class='text-success' data-toggle='modal' data-target='#exampleModalCenter' print "<td><button  type='button' class='btn btn-success' data-toggle='modal' data-target='#exampleModalCenter'>".$dados['result'][0][$i]['CODPRODUTO']."</button>  </td>";
 if ($dados['result'][0][$i]['FLAG_FOTOS'] > 0){
  print "<td><button type='button' class='btn btn-success btn-sm'  onClick=\"ExebirImagem('".$dados['result'][0][$i]['CODPRODUTO']."','".$dados['result'][0][$i]['DESC_COMPLETA']."')\" >".$dados['result'][0][$i]['CODPRODUTO']."</button></td>";
 }else{
	print "<td><button type='button' class='btn btn-danger btn-sm'>".$dados['result'][0][$i]['CODPRODUTO']."</button></td>";	
 }
 
 
print "<td style='white-space: initial; padding: 5px; font-size: 0.78em;'>".$dados['result'][0][$i]['DESC_COMPLETA']."</td>";
 
 print "<td class='right'>".$dados['result'][0][$i]['PRECO']."</td>";
 
 //print "<td><a href='#estoque' onClick=\"VisualizarEstoque('".$dados['result'][0][$i]['CODPRODUTO']."','".$dados['result'][0][$i]['DESC_COMPLETA']."')\"><img src='estoque.png'></a></td>";
 print "<td><a href='#estoque' onClick=\"VisualizarEstoque('".$dados['result'][0][$i]['CODPRODUTO']."','".$dados['result'][0][$i]['DESC_COMPLETA']."')\">".$dados['result'][0][$i]['ESTOQUE']."</a></td>";
 
// if ($estoque > 0){
    print "<td align='center'><a href='#itemvenda' onClick=\"AddItem('".$dados['result'][0][$i]['CODPRODUTO']."','".clearId($dados['result'][0][$i]['DESC_COMPLETA'])."',	'".$dados['result'][0][$i]['PRECO']."', 0,'".$dados['result'][0][$i]['TABELAPRECO']."','".$dados['result'][0][$i]['QTDEMBALAGEM']."','".$dados['result'][0][$i]['IDSUBGRUPO']."','".$dados['result'][0][$i]['FLAG_FOTOS']."')\"><img src='add.png'></a></td>";
// } else{ 
// 	print "<td align='center'><img src='vazio.png'></td>";
// }  
print"</tr> ";   
}

// print" </tbody></table>";


print"</tbody></table></div></div>";	 

print" </div>";
