<?php
include('funcao.php');
 $Total =0;
 foreach ($_SESSION["itens"] as $v1) {
 $i =0;   
	foreach ($v1 as $v2) {		 
           if($i==5){ 	      
  			 $Total = ($Total + $v2);
		   }

       $i++;
     }
}



        $cont2 = 0;
		$arquiteto = array();
		$optArq = "";
		
        $arquiteto = CarregarDados("GetArquiteto/","sem");
		foreach ($arquiteto['result'][0] as $v1) {
			$cont2= 0;
		  	foreach ($v1 as $v2) {
			 if ($cont2 == 0){ 
			   $idarq = $v2;
			 }
			 
			 if ($cont2 == 1){
			   $nomeArq = $v2;	 
		     } 

			   $cont2++;
			}
			$optArq .="<option value='".$idarq."'>".$nomeArq."</option>";
		
		}




?>

               <div data-role="fieldcontain">
                <label for="imprimir"><b>Imprimir :</b></label>
                <select name="imprimir" id="imprimir" data-role="slider">
                   <option value="0">N&Atilde;O</option>
                   <option value="1" selected>SIM</option>
                </select>
               </div>           
 
               <div data-role="fieldcontain">
                 <label for="arquiteto" class="select"><b>Arquiteto :</b></label>
                 <select name="arquiteto" id="arquiteto">
                 <option value="0" selected >CLIENTE SEM ARQUITETO</option>
                 <?php echo $optArq; ?>

                 </select>
               </div>
               <div data-role="fieldcontain">
                 <label for="selectmenu" class="select"><b>M&iacute;dia:</b></label>
                 <select name="selectmenu" id="selectmenu">
                   <option value="1">TV</option>
                   <option value="2">RADIO</option>
                   <option value="3">JORNAL</option>
                   <option value="4">E-MAIL</option>
                   <option value="5">OUTBUS</option>                   
                   <option value="6">CARTAZ</option>
                   <option value="7">VITRINE</option>
                   <option value="8">CLIENTE</option>
                   <option value="9">REVISTA</option>
                   <option value="10">OUTDOOR</option>                   
                   <option value="11">PANFLETO</option>                   
                   <option value="12">INDICA&Ccedil;&Atilde;O</option>
                   <option value="13">ARQUITETO</option>
                   <option value="14">SITE DA EMPRESA</option>
                   <option value="15">CAMINH&Atilde;O DA EMPRESA</option>
                   <option value="16">OUTROS</option>                                                                                              
                 </select>
               </div> 


               <div data-role="fieldcontain">
                 <label for="totalOrc"><b>Total :</b></label>
                 <input type="text" name="totalOrc" id="totalOrc" value="<?php echo number_format($Total, 2, ',', '.'); ?>" disabled  />             <input type="hidden" name="TotalBruto" id="TotalBruto" value="<?php echo $Total; ?>" />                    
               </div>            
               
               <div data-role="fieldcontain">
                 <label for="desconto"><b>Desconto (R$):</b></label>
                 <input type="number" name="desconto" id="desconto" value="0"  onBlur="CalculaDesc(<?php echo $Total; ?>);"/>
               </div>
               
               <div data-role="fieldcontain">
                 <label for="totalLiqOrc"><b>Total Liquido:</b></label>
                 <input type="text" name="totalLiqOrc" id="totalLiqOrc" value="<?php echo number_format($Total, 2, ',', '.'); ?>" disabled />
               </div>            
               
               
               <div data-role="fieldcontain">
                 <label for="ObsOrc"><b>Observa&ccedil;&atilde;o :</b></label>
                 <textarea cols="40" rows="10" name="ObsOrc" id="ObsOrc"></textarea>
               </div>
               


              <?php

					$i=0;
					$j=2;
					
					print "<table summary='Forma de pagamento'  width='100%'>";
					print "  <thead>";
					print "    <tr>";
					print "     <th scope='col'>Forma Pagamento</th>  ";
					print "     <th scope='col'>Valor</th> ";
					print "     <th scope='col'>Excluir</th> ";
					print "	 </tr>";
					print "  </thead>";
					print "  
							  <tfoot>
								<tr>
								  <td colspan='5'>&nbsp;</td>
								</tr>
							  </tfoot>";
					print "<tbody> ";
					
					foreach ($dados['result'][0] as $v1) {
						$i=0;
						
						if ($j % 2) {
						   $trclass = "style='background-color:#ECECDB;'";
					
						} else	{
						   $trclass = "style='background-color:#FFFFFF;'";
					
						}
						$j++;
					print "<tr $trclass> ";
						
						foreach ($v1 as $v2) {
						if($i==0){ 	
						  $desc = str_replace($troca, ' ', $v2);
						  print "<td><br>$v2<br><br></td>";
						}
						if($i==1){ 	
						   $valor = $v2;
							print "<td align='right'><br>".number_format($v2, 2, ',', '.')."<br><br></td>";
					
						}
					
					
					$i++;	
					}
					 
							  print "<td align='center'><a href='#itemvenda' onClick=\"AddItem('".$codigo."','".$desc."',	'".$valor."', '".$customizado."')\"><br><img src='delete.png'></a><br><br></td>";
					
					
					 print"</tr> ";
					   
					}
					print" </tbody></table>";	
					
				?> 

               
               <a href="#" data-theme="c" data-role="button" onClick="" >Adicionar pagamento</a>
               
               <a href="#" data-theme="e" data-role="button" onClick="FecharOrcamento();" >Concluir</a>
               
               
               
               
               
               
               
               


 
                            
