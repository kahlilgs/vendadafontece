<?php
include('funcao.php'); 
//gravar o contador de cliente
$Sexo = $_GET['sexo'];
//echo $caminho."SetAtendimentoLoja/".$Sexo."/".$_SESSION["idempresa"]."/".$_SESSION["usu_login"];
//exit;
$Result = json_decode(file_get_contents($caminho."SetAtendimentoLoja/".$Sexo."/".$_SESSION["idempresa"]."/".$_SESSION["usu_login"]),true);
if ($Sexo == "M"){
	echo  "<b>Gravou Masculino!</b>";
}
else
{
    echo  "<b>Gravou Feminino!</b>";
}
?>