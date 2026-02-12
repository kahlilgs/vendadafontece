<?php
session_start();
$_SESSION["idcliente"]="";
$_SESSION["nomecliente"]="";
$_SESSION["itens"] = array();
$_SESSION["copa"] = array();
$_SESSION["cnpjcpf"] ="";
$_SESSION["ClienteDados"] = array();		


echo "<script>window.location.href='welcome.php'</script>";
?>