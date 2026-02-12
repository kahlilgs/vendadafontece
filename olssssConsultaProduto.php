<?php
include('funcao.php');
session_start();

if ($_GET['tipo']==1){
  $metodo = "GetJSONProdutoCodigo/";
}
else{
  $metodo = "GetJSONProdutoDescricao/";
}
$val= $_GET['valor'];
$dados = array();
$dados = CarregarDados($metodo,$val);
//var_dump($dados);
$troca = array('/',',', '.','Ç',"'");
$trocapor = array(' ',' ', ' ','C','');

$i=0;
$j=2;
$tema = "";
print "<table summary='consulta de produto.'  width='100%'>";
print "  <thead>";
print "    <tr>";
print "     <th scope='col'>Codigo</th>  ";
print "     <th scope='col'>Descricao</th> ";
print "	  <th scope='col'>Preco</th>  ";
//print "	  <th scope='col'>Estoque</th>  ";
print "	  <th scope='col'></th>  ";
//if ($_SESSION["idcliente"] != ""){
//   print " <th scope='col'>Adicionar</th>  ";
//   print " <th scope='col'>Ver Estq</th>  ";
//}
print "	 </tr>";
print "  </thead>";
print "  
		  <tfoot>
		    <tr>
		      <td colspan='5'>&nbsp;</td>
		    </tr>
		  </tfoot>";
print "<tbody> ";


$count = count($dados['result'][0]);
for ($i = 0; $i < $count; $i++) {

	if ($j % 2) {
 	   $trclass = "style='background-color:#ECECDB;'";
	   //$tema = "class='ui-bar ui-bar-c'";
	} else	{
 	   $trclass = "style='background-color:#FFFFFF;'";
	   //$tema = "class='ui-bar ui-bar-d'";
	}
	$j++;
print "<tr $trclass> ";

 print "<td align='center'><br>".$dados['result'][0][$i]['CODPRODUTO']."<br><br></td>";
 
 print "<td><br>".$dados['result'][0][$i]['DESC_COMPLETA']."<br><br></td>";
 
 print "<td align='center'><br>".$dados['result'][0][$i]['PRECO']."<br><br></td>";
 
 //print "<td align='center'><br>".$dados['result'][0][$i]['ESTOQUE']."<br><br></td>";
 
 		  print "<td align='center'><br><a href='#itemvenda' onClick=\"AddItem('".$dados['result'][0][$i]['CODPRODUTO']."','".clearId($dados['result'][0][$i]['DESC_COMPLETA'])."',	'".$dados['result'][0][$i]['PRECO']."', 0)\"><img src='add.png'></a></td>";
//	   echo "<div class='ui-block-d'><div $tema >$v2</div></div>";


 print"</tr> ";
   
}

print" </tbody></table>";













/*
$con = new ConexaoFirebird(); 
$con->Conecbanco();

$sql = "select ";
$sql .= "  P.CODPRODUTO,";
$sql .= "  P.DESC_COMPLETA, ";
$sql .= "  PC.PRECO, ";
$sql .= "  coalesce(((select coalesce(E.QTDESTOQUE,0)  from ESTOQUE E where E.CODPRODUTO = P.CODPRODUTO and  IDEMPRESA  = '{84BDF8D5-9140-450D-9394-3D17E25FE7C7}' ) ";
$sql .= "    - (select coalesce(sum(coalesce(PR.QUANTIDADE,0)),0) QTDESTOQUE from ESTOQUE_RESERVADO PR where PR.CODPRODUTO = P.CODPRODUTO and IDEMPRESA = '{84BDF8D5-9140-450D-9394-3D17E25FE7C7}' )),0) DISPONIVEL ";
$sql .= "  from ";
$sql .= "    PRODUTO P ";
$sql .= "    join PRODUTO_UNIDADE PU on ";
$sql .= "      (P.CODPRODUTO = PU.CODPRODUTO) ";
$sql .= "      and (PU.FLAG_PRINCIPAL = 1) ";
$sql .= "    join PRODUTO_PRECO PC on ";
$sql .= "      (P.CODPRODUTO = PC.CODPRODUTO) ";
$sql .= "      and (PU.IDUNIDADE = PC.IDUNIDADE) ";
$sql .= "  where ";
$sql .= "   (CAST(P.CODPRODUTO AS varchar(10)) = '".$_GET['valor']."') or p.DESC_COMPLETA containing('".$_GET['valor']."')";
//$sql .= "  p.DESC_COMPLETA containing('".$_POST['edtvalor']."') or (p.CODPRODUTO = ".$_POST['edtvalor'].")";

print " <div class='ui-grid-b'> ";
print "   <div class='ui-block-a'><b>Descri&ccedil;&atilde;o</b></div> ";
print "   <div class='ui-block-b'><b>Pre&ccedil;o</b></div> ";
print "   <div class='ui-block-c'><b>Estoque</b></div> ";
		  
$rsult = $con->queryDB($sql);
while($rw = $con->rowsDB($rsult)){

print "   <div class='ui-block-a'>".$rw['DESC_COMPLETA']."</div> ";
print "   <div class='ui-block-b'>".$rw['PRECO']."</div> ";
print "   <div class='ui-block-c'>".$rw['DISPONIVEL']."</div> ";
}
print " </div> ";
*/
?>