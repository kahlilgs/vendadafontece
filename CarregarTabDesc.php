<?php
include('funcao.php');
//$dados = json_decode(file_get_contents("http://localhost:9421/datasnap/rest/TDMServerM/GetFormaTipoPag/0"),true);

//print_r($dados);
//exit;
/*$Tabela = array();
$Cartao = array();
$Tabela = CarregarDados("GetFormaTipoPag/"," ");
$_SESSION["FormaTipoPag"] = array();
//$_SESSION["Cartao"] = array();

//print_r($Tabela['result'][0]);
//$Cartao = json_decode(file_get_contents($caminho."GetCartao/0"),true);
//print_r($Cartao['result'][0]);
//$_SESSION["Cartao"] = $Cartao['result'][0];
$_SESSION["FormaTipoPag"] = $Tabela['result'][0];
*/
echo "<script>window.location.href='welcome.php'</script>";

?>