<?php
session_start();
$_SESSION["idcliente"]="";
$_SESSION["nomecliente"]="";
$_SESSION["itens"] = array();
$_SESSION["usu_login"] = "";
$_SESSION["idempresa"] = "";
$_SESSION["idvendedor"] = "";
$_SESSION["vendedor"] = "";
$_SESSION["copa"] = array();
$_SESSION["ClienteDados"] = array();		

echo "<script>window.location.href='index.php'</script>";

?>