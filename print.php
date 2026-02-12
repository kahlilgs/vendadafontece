<?php
include('funcao.php');
$CodVenda = $_GET['codigo'];
$print = json_decode(file_get_contents($caminho."ReImpressaoOrcamento/".$CodVenda.""),true);
echo "<b><font color='#FF0000'>".$print['result'][0]."</font></b>";

?>
