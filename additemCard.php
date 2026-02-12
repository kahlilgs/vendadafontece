<?php
session_start();


if ($_SESSION ["usu_login"] == "") {
	  header ( "location: index.php" );
  }
  
  
if( count($_SESSION["copa"]) == 0) {
 $_SESSION["copa"][] = array($_GET['descard'], $_GET['qtdcard']); 
}
else{
 array_push($_SESSION["copa"], array($_GET['descard'], $_GET['qtdcard']));
}


echo "<script>window.location.href='welcome.php#copa'</script>";
?>