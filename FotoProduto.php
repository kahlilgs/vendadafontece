<?php
include('funcao.php');
session_start();


$img = json_decode(file_get_contents($caminho."GetImagemProduto/".$_GET["Codigo"]),true);

// echo $caminho."GetImagemProduto/".$_GET["Codigo"];
// exit;


?>


      <div class="swiffy-slider">
        <ul class="slider-container">
        <?php

$count = count($img['result'][0]);
for ($i = 0; $i < $count; $i++) {

?>	
  <li><img style='max-width: 100%;height: auto;'        
      src='data:image/jpeg;base64, <?php print $img['result'][0][$i]['IMG']; ?> '/> 
  </li>
<?php 

 }

?>

</ul>
        </ul>
    
        <button type="button" class="slider-nav"></button>
        <button type="button" class="slider-nav slider-nav-next"></button>
    
        <div class="slider-indicators">
            <button class="active"></button>
            <button></button>
            <button></button>
        </div>
    </div>      



