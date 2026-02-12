<?php
include('funcao.php');

if ($_SESSION ["usu_login"] == "") {
	  header ( "location: index.php" );
}

if ($_GET['codigo'] != ""){
	
  removerItem($_GET['codigo']);
}

include_once('itemorcamento.php');


?>