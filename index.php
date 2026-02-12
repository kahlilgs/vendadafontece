<?php
session_start();

if (isset($_SESSION["usu_login"]) && !empty($_SESSION["usu_login"])) {
    header("location: welcome.php");
    exit;
}

?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="initial-scale=1.0, user-scalable=no">
  <!-- <meta name="apple-mobile-web-app-capable" content="yes">
  <meta name="apple-mobile-web-app-status-bar-style" content="black"> -->
  <link rel="manifest" href="jsp/manifest.json" />
      <title>Venda</title> 
      <script type="text/javascript" src="jsp/carregar.js"></script>
      <script type="text/javascript" src="jsp/script.js"></script>
      <link rel="shortcut icon" type="image/x-icon" href="favicon.ico"> 

      
 
      
<!-- <link rel="stylesheet" href="themes/unique.min.css" /> -->
<link rel="stylesheet" href="themes/jquery.mobile.icons.min.css" />
<link rel="stylesheet" href="jquery.mobile.structure-1.4.5.min.css" />

<link rel="stylesheet" href="home.css" />

<script src="jquery-1.11.1.min.js"></script>
<script src="jquery.mobile-1.4.5.min.js"></script>




<script type="text/javascript">


function loginProcess() {
	var var_username=document.getElementById("username").value;
	var var_password=document.getElementById("password").value;

	var checkValidation=emptyValidation('username~password');


	
	if(checkValidation==true) {
		//	alert(var_username+ ' senha '+ var_password);
		//window.location.href='login_check.php?username='+var_username+'&password='+var_password;


        window.location.href ='login_check.php?username='+var_username+'&password='+var_password;
		//enviar('login_check.php?username='+var_username+'&password='+var_password,'GET','loginDetails','welcome.php#welcome');
	} else {
		return false;
	}
}
</script>
</head> 
<body class="home"> 

<div data-role="page" id="primeira">
	<div data-role="header">
         <h1><img src="unique.png" alt="Unique Sistemas" width="94" height="86" titlte="Unique Sistemas" /></h1>
    </div>

	<div data-role="content">
       <form name="form1" action="welcome.php" method="post"> 
        <div data-role="fieldcontain">
            <label for="username"><b>Usu&aacute;rio:</b></label>
            <input type="text" data-theme="a" name="username" id="username" value=""   class="input" data-form="ui-body-a">
        </div>
            
        <div data-role="fieldcontain">
            <label for="password"><b>Senha:</b></label>
            <input type="password" data-theme="a"  name="password" id="password" value=""  class="input" data-form="ui-body-a"/>
        </div> 
        <fieldset class="ui-grid-a">
           <!-- <div class="ui-block-a"><button type="reset" data-theme="c">Cancelar</button></div> -->
           <!-- <div class="ui-block-b"> --><button type="button" data-theme="b" onClick="return loginProcess();">Entrar</button> <!-- </div> -->
        </fieldset>
     </form>
	</div>
<div class="sign">Unique Sistemas V.2.3</div>
</div>

</body>
</html>
