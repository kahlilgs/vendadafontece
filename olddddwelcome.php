<?php 
//session_start();
include('funcao.php');  

if ($_SESSION ["usu_login"] == "") {
	  header ( "location: index.php" );
  }
  
// include('conexao.php');
  
  
?>

  <!DOCTYPE html> 
  <html> 
      <head> 
      <title>Venda Unique</title> 
      <script type="text/javascript" src="jsp/carregar.js"></script>
      <script type="text/javascript" src="jsp/script.js"></script>
 
      
      <!-- http://code.jquery.com/mobile/1.0/ <link rel="stylesheet" href="http://code.jquery.com/mobile/1.0a3/jquery.mobile-1.0a3.min.css" /> -->
      <link href="css/officina.css" rel="stylesheet" type="text/css" />
      <script type="text/javascript" src="jsp/jquery-1.5.min.js"></script>
      <script type="text/javascript" src="jsp/jquery.mobile-1.0a3.min.js"></script>
      
      <link rel="stylesheet" href="css/jquery-ui-1.8.20.custom.css" />
           
      <link href="css/jquery.mobile.structure-1.0.min.css" rel="stylesheet" type="text/css">
      <script src="jsp/jquery-1.7.2.min.js"></script>
      <script src="jsp/jquery-ui-1.8.20.custom.min.js"></script>

      

<script type="text/javascript">


function ValidaEmail()
{
  var obj = eval("document.forms[0].Email");
  var txt = obj.value;
  if ((txt.length != 0) && ((txt.indexOf("@") < 1) || (txt.indexOf('.') < 7)))
  {
    alert('Email incorreto');
	obj.focus();
  }
}


function AlimentaParcela(Valor){
var html = '';
for (i = 0; i <= Valor; i++) {
     html += "<option value=" + i + ">" + i + "</option>"
}
document.getElementById("parc").innerHTML = html;
}
function moeda2float(moeda){

   moeda = moeda.replace(".","");

   moeda = moeda.replace(",",".");

   return parseFloat(moeda);

}


function float2moeda(num) {

   x = 0;

   if(num<0) {
      num = Math.abs(num);
      x = 1;
   }
  
   if(isNaN(num)) num = "0";
      cents = Math.floor((num*100+0.5)%100);

   num = Math.floor((num*100+0.5)/100).toString();

   if(cents < 10) cents = "0" + cents;
      for (var i = 0; i < Math.floor((num.length-(1+i))/3); i++)
         num = num.substring(0,num.length-(4*i+3))+'.'
               +num.substring(num.length-(4*i+3));  

ret = num + ',' + cents;
if (x == 1) ret = ' - ' + ret;return ret;

}

function CalculaParcela(){ 
var  Total = document.getElementById("totalLiqOrc").value; 	
var  QtdeParc =  document.getElementById("parc").value; 	
//alert(moeda2float(Total)/moeda2float(QtdeParc));
document.getElementById("vlrParc").value = float2moeda((moeda2float(Total)/moeda2float(QtdeParc)));	
}


function removeSpecialCharSimple(strToReplace) {
    strSChar = "áàãâäéèêëíìîïóòõôöúùûüçÁÀÃÂÄÉÈÊËÍÌÎÏÓÒÕÖÔÚÙÛÜÇ";
    strNoSChars = "aaaaaeeeeiiiiooooouuuucAAAAAEEEEIIIIOOOOOUUUUC";
    var newStr = "";
    for (var i = 0; i < strToReplace.length; i++) {
        if (strSChar.indexOf(strToReplace.charAt(i)) != -1) {
            newStr += strNoSChars.substr(strSChar.search(strToReplace.substr(i,1)),1);
        } else {
            newStr += strToReplace.substr(i,1);
        }
    }
    return newStr;
}


function getEndereco() {
			// Se o campo CEP não estiver vazio
			if($.trim($("#cep").val()) != ""){
				/* 
					Para conectar no serviço e executar o json, precisamos usar a função
					getScript do jQuery, o getScript e o dataType:"jsonp" conseguem fazer o cross-domain, os outros
					dataTypes não possibilitam esta interação entre domínios diferentes
					Estou chamando a url do serviço passando o parâmetro "formato=javascript" e o CEP digitado no formulário
					http://cep.republicavirtual.com.br/web_cep.php?formato=javascript&cep="+$("#cep").val()
				*/
				$.getScript("http://cep.republicavirtual.com.br/web_cep.php?formato=javascript&cep="+$("#cep").val(), function(){
					// o getScript dá um eval no script, então é só ler!
					//Se o resultado for igual a 1
			  		if(resultadoCEP["resultado"]){
						// troca o valor dos elementos
						$("#logradouro").val(unescape(removeSpecialCharSimple(resultadoCEP["tipo_logradouro"]))+": "+unescape(removeSpecialCharSimple(resultadoCEP["logradouro"])));
						$("#bairro").val(unescape(removeSpecialCharSimple(resultadoCEP["bairro"])));
						$("#cidade").val(unescape(removeSpecialCharSimple(resultadoCEP["cidade"])));
						$("#uf").val(unescape(resultadoCEP["uf"]));
					}else{
						alert("Endereço não encontrado");
					}
				});				
			}			
	}
  
  $(document).ready(function(){

	$('#cidade').autocomplete(
    {      
	  source: "cidades.php",
      minLength: 3
    });
  });
  
    $(document).ready(function(){

	$('#bairro').autocomplete(
    {      
	  source: "bairros.php",
      minLength: 3
    });
  });

		


</script>     

      
<script type="text/javascript">
  var tipo = "0";  

  function trim(str) {
	return str.replace(/^\s+|\s+$/g,"");
  }
  
  function SetTipo(Valor){
   tipo = Valor; 	  
  }
  


	  
function verificaCliente(){
  var dados = document.getElementById("valorcliente").value;	
  
   enviar('ListaClientes.php?dados='+dados,'GET','consClientResult', 'welcome.php#consCliente');	     
//  if (cpfcpj!=""){ 
//       enviar('verificarCliente.php?cpfcnpj='+cpfcpj,'GET','clientedados', 'welcome.php#cadclientecad');	     
//   }
}


function VisualizarClientes(idpessoa){
   enviar('verificarCliente.php?idpessoa='+idpessoa,'GET','clientedados', 'welcome.php#cadclientecad');	     

}

function FinanceiroAberto(idpessoa,nome){
   enviar('financeiroaberto.php?idcliente='+idpessoa+'&cliente='+nome,'GET','clientedados', 'welcome.php#cadclientecad');	     

}


function VisualizarEstoque(codigo){
 
 enviar('estoque.php?codigo='+codigo,'GET','viewestoque', 'welcome.php#VerEstoque');  	     

}

function fechar(){
 document.getElementById('msn').style.display = 'none';

}


function abrir(){
 document.getElementById('msn').style.display = 'block';
 setTimeout ("fechar()", 2200);
}

function ContarCliente(sexo){
// alert(sexo);
 //  document.getElementById("msn").style.visibility="visible";
   enviar('GravaContadorCliente.php?sexo='+sexo,'GET','msn', 'welcome.php#AcessoLoja'); 
   abrir(); 	     
 //  document.getElementById("msn").style.visibility="hidden";
}


function BuscarOrcamento(){
  var valor = document.getElementById("valorbusca").value;	
  var empresa = document.getElementById("idemppesq").value;	 
  var tipodata = document.getElementById("tipodata").value;
  var ok  =  true;  
  
  if (tipodata == 4 && trim(valor) == ""){
	 alert('Informe o valor de pesquisa, quando for GERAL');
	 ok  = false;
  }
  if (ok){
     enviar('ConsultaOrcamento.php?valor='+valor+'&empresa='+empresa+'&tipodata='+tipodata,'GET','resConsulta', 'welcome.php#resConsOrc');	     	
  }
}

function VisualizarItens(idvenda, numorc, nome,formapag){
 alert(formapag);
  enviar('ItensOrcamentoView.php?idvenda='+idvenda+'&codorc='+numorc+'&nome='+nome+'&formapag='+formapag,'GET','ItensView', 'welcome.php#ItensOrcCons');
}




function FecharOrcamento(){
//var imp = document.getElementById("imprimir").value;	
var obs = document.getElementById("ObsOrc").value;	 
var desct = document.getElementById("desconto").value;	 
var midia = document.getElementById("midia").value;	 
var sIdEmpresa = document.getElementById("idempresa").value;	 

var nomecliente = document.getElementById("txtnome").value;	 
var contato = document.getElementById("textContato").value;
var fone = document.getElementById("textFone").value; 
var email = document.getElementById("textEmail").value; 
var formtipo = document.getElementById("formatipo").value; 
var parcela = document.getElementById("parc").value; 
var ok  =  true;


if (formtipo == -1){
 alert('Informe o tipo de pagamento!');
 ok = false;
}

if (sIdEmpresa == -1)
{
 alert('Informe a empresa!');
 ok = false;
	
}

if (formtipo == 1){
 parcela = 1;
}

if (parcela == 0){
alert('informe a parcela!');
ok = false;
}

if (ok){
  redirecionar('fechaOrc.php?obs='+obs+'&desconto='+desct+'&midia='+midia+'&nomecli='+nomecliente+'&contato='+contato+'&fone='+fone+'&email='+email+'&idtipopag='+formtipo+'&parcela='+parcela+'&sidempresa='+sIdEmpresa);	
 }
}

function Mascara(objeto){ 
   if(objeto.value.length == 0)
     objeto.value = '(' + objeto.value;

   if(objeto.value.length == 3)
      objeto.value = objeto.value + ')';

   if(objeto.value.length == 8)
     objeto.value = objeto.value + '-';
}


function retirarAcento(palavra) {
    com_acento = 'áàãâäéèêëíìîïóòõôöúùûüçÁÀÃÂÄÉÈÊËÍÌÎÏÓÒÕÖÔÚÙÛÜÇ';
    sem_acento = 'aaaaaeeeeiiiiooooouuuucAAAAAEEEEIIIIOOOOOUUUUC';
    nova='';
    for(i=0;i<palavra.length;i++) {
      if (com_acento.search(palavra.substr(i,1))>=0) {
      nova+=sem_acento.substr(com_acento.search(palavra.substr(i,1)),1);
      }
      else {
       nova+=palavra.substr(i,1);
      }
    }
    return nova;
}

function Calculaustomizado(){
var tabela = document.getElementById("tabela").value;
var fator = document.getElementById("fator").value; 
var qtde = document.getElementById("qtde").value; 
   if (tabela != "" && fator != ""){
	   	  
      document.getElementById("valor").value = (parseFloat(tabela) * parseFloat(fator)) * parseFloat(qtde);
   }
}

function ConfirmaItemCard(tipo){
  var descCard = document.getElementById("carddesc").value;	 
  var qtdeCard = document.getElementById("qtdcard").value;	 
  var ok = true;
  
  if (qtdeCard == ""){
   alert('Informe a Quandidade!');
   ok = false;

  }
  
  if (ok){
    if (tipo == 0){
          redirecionar('additemCard.php?descard='+descCard+'&qtdcard='+qtdeCard);
    }
    else{
        enviar('additemCard.php?descard='+descCard+'&qtdcard='+qtdeCard,'GET','','');	   
        enviar('itensCopa.php','GET','copadados','welcome.php#copaFecha');	   
     }
  
  }

}


function ConfirmaItem(tipo){
var codigo = document.getElementById("codigo").value;	
var desc = document.getElementById("descricao").value;
var tabela = document.getElementById("tabela").value;
var fator = document.getElementById("fator").value;
var valor = document.getElementById("valor").value;
var qtde = document.getElementById("qtde").value;
var div = document.getElementById("customizado");
var flag = document.getElementById("flag").value;

var ok = false;

ok = true;
if (codigo == ""){
	
   alert('Codigo nao existe!');
   ok = false;
   document.getElementById("codigo").focus();
    
 }
 
 if (desc ==""){
   alert('informe descrição do produto!');
   ok = false;
   document.getElementById("descricao").focus();	 
 
 }
 
if (flag == '1'){
 if (tabela == ""){

   alert('informe tabela!');
   ok = false;
   document.getElementById("tabela").focus();	 
  
  }
  
  
  if (document.getElementById("descust").value == document.getElementById("descricao").value){
    
	ok = false;	
	alert("produto customizado informe outra descricao!");
	document.getElementById("descricao").focus();

  }
  
   if (fator == ""){

   alert('informe fator!');
   ok = false;
   document.getElementById("fator").focus();	 
  
  }
}
  if (valor ==""){
	  
    alert('Produto sem preço de venda!');
	ok = false;
	
  }


  if (qtde ==""){
	  
    alert('informe a quantidade!');
	document.getElementById("qtde").focus();
	ok = false;
	
  }
  
  if (fator != "" && tabela != ""){
    valor =  parseFloat(qtde) * (parseFloat(tabela) * parseFloat(fator));    
  }
  else{  
    valor =  (parseFloat(valor) * parseFloat(qtde));
  }
	
  
  if (ok){	  
   if (tipo == 0){
        redirecionar('additem.php?codigo='+codigo+'&descricao='+desc+'&qtde='+qtde+'&tabela='+tabela+'&fator='+fator+'&valor='+valor+'&custom='+flag+'&ok=0');
		document.getElementById("qtde").value = 1;
   }
   else{
//        redirecionar('additem.php?codigo='+codigo+'&descricao='+desc+'&qtde='+qtde+'&tabela='+tabela+'&fator='+fator+'&valor='+valor+'&custom='+flag+'&ok=1');	
        redirecionar('additem.php?codigo='+codigo+'&descricao='+desc+'&qtde='+qtde+'&tabela='+tabela+'&fator='+fator+'&valor='+valor+'&custom='+flag+'&ok=1');
		
  //      enviar('itemorcamento.php','GET','dadosorc','welcome.php#orcamento');
	   document.getElementById("qtde").value = 1;
	
   }
  
  }
	
}

function CalculaDesc(Valor){
		var TotalLiq = document.getElementById("totalLiqOrc");
		var desconto = document.getElementById("desconto").value;		
        var TotalBruto = document.getElementById("totalgeral").value;  
		if (desconto == ''){desconto=0; desconto.value = 0; document.getElementById("desconto").value = 0;}
		if (Valor == 0){
		   Valor = TotalBruto;
		}
		
		TotalLiq.value = float2moeda((Valor - parseFloat(desconto)));		

}


function redrecOramento(){
  //enviar('itemorcamento.php','GET','dadosorc','welcome.php#orcamento');	
  window.location.href='welcome.php#orcamento';
}

function redrecCopa(){
  enviar('itensCopa.php','GET','copadados','welcome.php#copaFecha');	
}

  function AddItem(cod, desc, preco, custom){	
		var flag = custom;
		var desct = document.getElementById("descricao");
		var div = document.getElementById("customizado");
		
		
		document.getElementById("codigo").value = cod;
        document.getElementById("flag").value = custom;
		desct.value = desc;
		document.getElementById("valor").value = preco;
		
		
		if (flag == '0'){
		    
			div.style.display='none';			
			desct.disabled = 1;
			document.getElementById("descust").value = '';
		}
		 else
		 {

			div.style.display='block';
			desct.disabled = 0;
			document.getElementById("descricao").focus();
			document.getElementById("descust").value = document.getElementById("descricao").value;					 
			
		  }
		//parseFloat(preco.replace(",", ".")); 
		//alert(document.getElementById("valor").value);
		//enviar('orcitem.php?codigo='+cod+'&desc='+desc+'&preco='+preco,'GET','itemadd','welcome.php#itemvenda');
		
    }


function AddItemCard(desc){	
		var desct = document.getElementById("carddesc");		
		desct.value = desc;
		desct.disabled =1;		

    }


	
	function ValidaDescCustomizado(){
		if (document.getElementById("flag").value == "1"){
		    if (document.getElementById("descust").value == document.getElementById("descricao").value){
		        alert('Produto Customizado informe uma nova descricao!');
				document.getElementById("descricao").focus();
		     }
	    }
    }

  function ValidaCadCliente(){
	var cpfcnpj = document.getElementById("cnpj").value;
	var nome = document.getElementById("nome").value;
	var bairro =document.getElementById("bairro").value;
	var cidade =document.getElementById("cidade").value;
	var fone =document.getElementById("fone").value;
	var logradouro= document.getElementById("logradouro").value;
	var numero =document.getElementById("numero").value;
	var cep=document.getElementById("cep").value; 
	var uf=document.getElementById("uf").value;
	var celular=document.getElementById("celular").value;
	var roteiro=document.getElementById("roteiro").value;
	var email=document.getElementById("email").value;
	var razao=document.getElementById("razao").value;
	
	var ok = true;

	//if (trim(cpfcnpj) == ""){ alert('informe o cnpj ou cpf!'); ok = false; }   
    if (trim(nome) == ""){ alert('informe o nome!'); ok = false; }   
    if (trim(bairro) == ""){ alert('informe o bairro!'); ok = false; }   
    if (trim(cidade) == ""){ alert('informe o cidade!');  ok = false; }   
    if (trim(fone) == ""){  alert('informe o fone!');  ok = false; }   	
    if (trim(logradouro) == ""){ alert('informe o logradouro!'); ok = false; }
    if (trim(numero) == ""){ alert('informe o numero!'); ok = false; }
	if (trim(razao) == ""){ razao = nome;}
	
	
	if (ok){
     	redirecionar('cadastrarCliente.php?cpfcnpj='+cpfcnpj+'&nome='+nome+'&bairro='+bairro+'&cidade='+cidade+'&fone='+fone+'&logradouro='+logradouro+'&numero='+numero+'&cep='+cep+'&uf='+uf+'&celular='+celular+'&roteiro='+roteiro+'&email='+email+'&razao='+razao);
       }
   }
  
  
	 
  function redirecionar(url){
	window.location.href = url; 
  }
  
  function SolicitarCafe(){
	var obs = document.getElementById("obs").value;  
	redirecionar('solicitacafe.php?obs='+obs);

  }
  
  
  function menuprinc(){ redirecionar('welcome.php'); }
  
  function ConfirmaCliente(){ 
    var valor=document.getElementById("obscliente").value;
    alert('Alerta :'+ valor);
	redirecionar('welcome.php'); 
  }
  
  function sairCliente(){	  
     redirecionar('sairCliente.php'); 
  }
  
  function ConsultarProduto(){
	var valor=document.getElementById("edtvalor").value;
	var tipo=document.getElementById("tipo").value;  
	
	enviar('ConsultaProduto.php?valor='+valor+'&tipo='+tipo,'GET','resprod','welcome.php#resultprod');
 	
  }
  
  function ConsultaCardapio(){
	var cardapio=document.getElementById("edtcardapio").value;
  	enviar('ConsultarCardapio.php?cardapio='+cardapio,'GET','cardapiores','welcome.php#resultCard');
  }
  
  function RemoveItem(codigo){
    enviar('itemorcamento.php?codigo='+codigo,'GET','dadosorc','welcome.php#orcamento');

  }


  function RemoveItemCopa(desc){
    enviar('itensCopa.php?cardapio='+desc,'GET','copadados','welcome.php#copaFecha');

  }
  
  function Chamapromocao(){

     enviar('promocao.php','GET','promoprod','welcome.php#promocao'); 
  
  }  
  function Print(Codigo){
	 enviar('print.php?codigo='+Codigo,'GET','print','welcome.php#ItensOrcCons');  
  }
 
 function ChamaDadosFecha(nome){

  var valor=document.getElementById("totalgeral").value;
  var TotalBruto = document.getElementById("totalOrc"); 
  
  
  CalculaDesc(valor);
  TotalBruto.value =  float2moeda(valor);
  //FormataValor(document.getElementById("totalgeral"),28,event,2,'.',',');
  //TotalBruto.value = moeda(valor,2,',','.');;
  if (valor == 0){
   alert('sem registro no orcamento!');
   redirecionar('welcome.php'); 	  
   exit;
  }
   
  redirecionar('welcome.php#OrcFecha');
 } 
 
function ClientesVencidos(){
enviar('ClientesVencidos.php','GET','VencidosItem', 'welcome.php#Vencidos');	
}


 function CadastrarArquiteto(){
	var doc = document.getElementById("documento").value;
	var nomeArq = document.getElementById("nomeArq").value;
	var foneArq = document.getElementById("foneArq").value;
	var emailArq = document.getElementById("emailArq").value;
	var ok = true;
	
	
	if (trim(nomeArq) == ""){ ok = false;}	
	if (trim(foneArq) == ""){ ok = false;}		
	if(ok){
   	redirecionar('CadArquiteto.php?doc='+doc+'&nomeArq='+nomeArq+'&foneArq='+foneArq+'&emailArq='+emailArq);

 }
}
</script>
  </head> 
  <body> 
  
  <div data-role="page" id="welcome">
  
      <div data-role="header">

          
          <h1 align="center"><?php if ( $_SESSION["nomecliente"] !=""){ echo "Bem vindo - ".strtoupper($_SESSION["nomecliente"]);} else{echo "&nbsp;"; } ?></h1>
      </div>
  
      <div data-role="content">	
          <ul data-role="listview" data-inset="true"> 
          <!--    <li data-role="list-divider">MENU</li> -->
              
              <?php
			  		//if ($_SESSION["idcliente"] !=""){
                     echo "<li><a href='#' data-transition='flip' onClick='redrecOramento();'>Pedido</a></li>"; 	

					//}
					//else{
					if ($_SESSION["idcliente"] ==""){	
					  echo "<li><a href='#cadcliente'>Procurar Cliente</a></li>"; 	
					}
					//}
 								  
			   ?>
              <li><a href="#consproduto">Consultar Produto</a></li>                
              <li><a href="#promocao" data-transition="slidedown" onClick="Chamapromocao();" >Promo&ccedil;&atilde;o</a></li>
              <!-- <li><a href="#copa" >Consultar Cardapio</a></li>-->
             <!-- <li><a href="#copaFecha" data-transition="flip" onClick="redrecCopa();">Solicitar a Copa</a></li> -->
              <li><a href="#ConsOrc" >Consultar Pedido</a></li>
              <li><a href="#Vencidos" onClick="ClientesVencidos();">Cliente Vencidos</a></li>
             <!-- <li><a href="#ArquitetoCad" >Cadastrar Arquiteto</a></li> -->                            
             <!--  <li><a href="#AcessoLoja" >Contar clientes</a></li> -->                                                        
              
<?php  		if ($_SESSION["idcliente"] !=""){
				 echo "<li data-theme='e'><a href='#' onClick='sairCliente();' >Sair de ".strtoupper($_SESSION["nomecliente"])."</a></li>"; 	
}
?>	
              <li data-theme='b'><a href="#" onClick="redirecionar('logout.php')">Trocar de Usu&aacute;rio</a></li>
              
          </ul> 
      </div>
  	<div data-role="footer">
		    <h1></h1> 
	</div>

  </div>
  
  <div data-role="page" id="orcamento">
  
      <div data-role="header">

          <div class="ui-grid-c">
            <div class="ui-block-a"><br><br>Pedido:&nbsp;&nbsp;&nbsp; <?php echo strtoupper($_SESSION["nomecliente"]); ?></div>
            <div class="ui-block-b"><br><br>Operador: <?php echo $_SESSION ["usu_login"]; ?></div>
            <div class="ui-block-c">&nbsp;&nbsp;</div>
            <div class="ui-block-d"><br><br><a href="#welcome"> <img src="home.png" title="Voltar para o menu principal"/></a></div>
          </div>
          
          
      </div>
  
      <div data-role="content">
      
         <div id="dadosorc">    
         <?php
		 $valor =0.00;

 foreach ($_SESSION["itens"] as $v1) {
 $i =0;   
	foreach ($v1 as $v2) {		 
           if($i==5){ 	      
  			 $valorTotal = ($valorTotal + $v2);
		   }

       $i++;
     }
}
$totalitens = count($_SESSION["itens"]);


print "<table summary='orcamento.' width='100%' border='0'>";

print 	"<thead>
		    <tr>
		      <th scope='col'>Total</th>  
		      <th scope='col'>Vendedor</th>  
		      <th scope='col'>Qtde Itens</th>  
		    </tr>
		  </thead>";
print	"<tfoot>
		    <tr>
		      <td colspan='5'>&nbsp;</td>
		    </tr>
		  </tfoot>";
		  
print "  <tbody>
		  <tr>";
print "	  <th scope='row'>".number_format($valorTotal, 2, ',', '.')."</th>
		    <td align='center'><b>".$_SESSION["vendedor"]."</b></td>";
print "	  <td align='center'><b>$totalitens</b></td>
		  </tr>";		  

print"  </tbody>
		</table>";
		

print"<hr>";		
		

print "<table summary='itens do orcamento.' width='100%'>
		  <thead>
		    <tr>
		      <th scope='col'>Codigo</th>  
		      <th scope='col'>Descri&ccedil;&atilde;o</th>  
		      <th scope='col'>Qtde</th>  
  		      <th scope='col'>Vl. Tot.</th>  
  		      <th scope='col'>Excluir</th>  
		    </tr>
		  </thead>
		  <tfoot>
		    <tr>
		      <td colspan='5'>&nbsp;</td>
		    </tr>
		  </tfoot>
		  <tbody>";
$list = "";		  
$j = 2;		  
foreach ($_SESSION["itens"] as $v1) {
 $i =0; 
 
 	if ($j % 2) {
 	   $trclass = "style='background-color:#ECECDB;'";
	   //$tema = "class='ui-bar ui-bar-c'";
	} else	{
 	   $trclass = "style='background-color:#FFFFFF;'";
	   //$tema = "class='ui-bar ui-bar-d'";
	}
	$j++;
print "<tr $trclass> ";  
	foreach ($v1 as $v2) {		 

		  if($i==0){ 	
			$codigo = $v2;
			//echo "<div class='ui-block-a'>$v2</div>";
    		  print "<th scope='row'>$v2<br><br></th>";
		  }
		  if($i==1){ 	
			$desc = $v2;
			//echo "<div class='ui-block-b'>$v2</div>";
			print "<td>$v2<br><br></td>";
		  }
		  if($i==2){ 	      
			 $qtde = $v2;
//			echo "<div class='ui-block-c'>$v2</div>"; 
			print "<td align='center'>$v2<br><br></td>";
		  }
		  if($i==3){ 	      

			$tabela = $v2;
		  }
		  
		  if ($i==4){
		    
			$fator = $v2;
		  }
		  if($i==5){ 	      
  			 $valor = $v2; 
			// echo "<div class='ui-block-d'>$v2</div>";
			print "<td align='center'>".number_format($v2, 2, ',', '.')."<br><br></td>";
		  }
		  
		  if($i==6){
		    $custom = $v2; 
		  }
          


	//	 echo $v2." ; ";
	//	 if ($i == 5){ echo "<br>";}
		$i++; 
	   }
	
//print"<a href='#orcamento' data-role='button' data-icon='delete' data-iconpos='notext'></a>";
	 echo "<td align='center'><a href='#orcamento' data-transition='flip' onClick=\"RemoveItem('".$codigo."')\"><img src='delete.png'></a><br><br></td>";
 
 print"</tr> ";	 
//$list .= $codigo."|".$desc."|".$qtde."|".$tabela."|".$fator."|".$valor."|".$custom."".chr(13);
}
//print " </div> ";
// 		  echo $list;
//		  exit;

print" </tbody></table>";
print"<hr>";

print "<input type='hidden' name='totalgeral' id='totalgeral' value='".$valorTotal."' />";
		 
		 ?>

         
         </div> 
         <?php
		 
   		   if ($_SESSION["idcliente"] != ""){ 

           print "<a href='#OrcFecha' data-role='button' data-icon='check' onClick='ChamaDadosFecha();' data-theme='a' >Fechar Pedido</a>";

          }else{
              print "<a href='#cadcliente' data-role='button' data-icon='check' data-theme='a'>Informar Cliente</a>";	
              print "<a href='#' data-theme='e' data-role='button' data-icon='back' onClick='sairCliente();'>Cancelar Pedido</a>"; 	
          }

		 
		 ?>
     </div>

  
  </div>




  <div data-role="page" id="OrcFecha">
    <div data-role="header">


          <div class="ui-grid-c">
            <div class="ui-block-a"><br><br>Concluir Pedido&nbsp;</div>
            <div class="ui-block-b"><br><br>Operador: <?php echo $_SESSION ["usu_login"]; ?></div>
            <div class="ui-block-c">&nbsp;&nbsp;</div>
            <div class="ui-block-d"><br><br><a href="#welcome"> <img src="home.png" title="Voltar para o menu principal"/></a></div>
          </div>
    </div>
    <div data-role="content" id="FechaOrc">

<?php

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



/*        $cont2 = 0;
		$arquiteto = array();
		$optArq = "";
		
        $arquiteto = json_decode(file_get_contents($caminho."GetArquiteto/0"),true);
		
		$count = count($arquiteto['result'][0]);
        for ($i = 0; $i < $count; $i++) {
		 
		  $optArq .="<option value='".$arquiteto['result'][0][$i]['IDPESSOA']."'>".$arquiteto['result'][0][$i]['RAZAOSOCIAL']."</option>"; 
		
		}
*/

?>

             <!--  <div data-role="fieldcontain">
                <label for="imprimir"><b>Imprimir :</b></label>
                <select name="imprimir" id="imprimir" data-role="slider">
                   <option value="0">N&Atilde;O</option>
                   <option value="1" selected>SIM</option>
                </select>
               </div> -->
               
               <div data-role="fieldcontain">
                 <label for="txtnome"><b>Nome Cliente:</b></label>
                 <input type="text" name="txtnome" id="txtnome"  value="<?php echo strtoupper($_SESSION["nomecliente"]); ?>"  />
               </div>

               <div data-role="fieldcontain">
                 <label for="textContato"><b>Contato:</b></label>
                 <input type="text" name="textContato" id="textContato" value=""  />
               </div>
               
               <div data-role="fieldcontain">
                 <label for="textFone"><b>Fone Contato:</b></label>
                 <input type="text" name="textFone" id="textFone" onKeyPress="Mascara(this);" maxlength="13" value=""  />
               </div>
               
               <div data-role="fieldcontain">
                 <label for="textEmail"><b>Email Contato:</b></label>
                 <input type="text" name="textEmail" id="textEmail"  maxlength="40" onBlur="ValidaEmail();" value=""  />
               </div> 

				<div data-role="fieldcontain">
                 <label for="idempresa" class="select"><b>Empresa:</b></label>
                 <select name="idempresa" id="idempresa">
                   <option value="-1" selected>Selecione Empresa</option>
                   <option value="{4637C107-65EA-4057-A256-14884498103A}" >KIBRASA</option>
                   <option value="{E0B16D0F-0712-45FC-BE14-686643F4C3A1}" >DISTRIBUIDORA DOIS IRMAOS</option>
                   
                   <?php 
   				    /*  $EmpresaOpt = array();   
    				  $EmpresaOpt = json_decode(file_get_contents($caminho."GetTabelaEmpresa"),true);
					  $count = count($EmpresaOpt['result'][0]);
					  for ($i = 0; $i < $count; $i++) {
					  
					  $optEmpresa .="<option value='".$EmpresaOpt['result'][0][$i]['IDPESSOA']."'>".$EmpresaOpt['result'][0][$i]['NOMEFANTASIA']."</option>"; 
		
                      }
					  echo $optEmpresa;

				   */
				   ?>
                   
                   
                 </select>  
                 </div>

 
            <!-- <div data-role="fieldcontain">
                 <label for="arquiteto" class="select"><b>Arquiteto :</b></label>
                 <select name="arquiteto" id="arquiteto">
                 <option value="0" selected >CLIENTE SEM ARQUITETO</option>
                 

                 </select>
            </div> -->

               <div data-role="fieldcontain">
                 <label for="midia" class="select"><b>M&iacute;dia:</b></label>
                 <select name="midia" id="midia">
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
                 <label for="totalOrc"><b>Total Bruto:</b></label>
                 <input type="text" name="totalOrc" id="totalOrc" value="<?php echo number_format($Total, 2, ',', '.'); ?>" disabled  />                                 
               </div>            
               
               <div data-role="fieldcontain">
                 <label for="desconto"><b>Desconto (R$):</b></label>
                 <input type="number" name="desconto" id="desconto" value="0"  onBlur="CalculaDesc(0);"/>
               </div>
               
               <div data-role="fieldcontain">
                 <label for="totalLiqOrc"><b>Total Liquido:</b></label>
                 <input type="text" name="totalLiqOrc" id="totalLiqOrc" value="<?php echo number_format($Total, 2, ',', '.'); ?>" disabled />
               </div>            
               
          
              <div data-role="fieldcontain">
                 <label for="formatipo" class="select"><b>Tipo Pagamento:</b></label>
                 <select name="formatipo" id="formatipo" >
                   <option value="-1" selected >Selecione Pagamento</option>
                  
                   
                   <?php
				      $FormaPag = array();   
    				  $FormaPag = json_decode(file_get_contents($caminho."GetTabelaFormaPagamento/".$_SESSION["idcliente"]),true);
					  $count = count($FormaPag['result'][0]);
					  for ($i = 0; $i < $count; $i++) {
					  
					  $optForma .="<option value='".$FormaPag['result'][0][$i]['ID']."'>".$FormaPag['result'][0][$i]['DESCFORMA']."</option>"; 
		
                      }
					  echo $optForma;

					
					/* $iCont = count($_SESSION["FormaTipoPag"]);
					 
					 for($i =0; $i < $iCont; $i++){ 
					 
					 echo "<option value='".$_SESSION["FormaTipoPag"][$i]['IDFORMAPAGAMENTO']."|".$_SESSION["FormaTipoPag"][$i]['IDTIPOPAGAMENTO']."|".$_SESSION["FormaTipoPag"][$i]['NRPARCELAS']."'>".$_SESSION["FormaTipoPag"][$i]['FORMATIPOPAG']."</option>"; 
					 
					 }
					 */

				   ?>
                                                                                              
                 </select>
               </div> 

              <div data-role="fieldcontain">
                 <label for="parc" class="select"><b>Parcela:</b></label>
                 <select name="parc" id="parc" onChange="CalculaParcela();">
                 <option value="1">01</option>
                 <option value="2">02</option>
                 <option value="3">03</option>
                 <option value="4">04</option>
                 <option value="5">05</option>
                 <option value="6">06</option>
                 <option value="7">07</option>
                 <option value="8">08</option>
                 <option value="9">09</option>
                 <option value="10">10</option>                
                 <option value="11">11</option>                
                 <option value="12">12</option>                
                 <option value="13">13</option>                
                 <option value="14">14</option>                
                 <option value="15">15</option>         
                                                                                              
                 </select>
               </div>
              <div data-role="fieldcontain">
                <label for="vlrParc"><b>Valor Parcela:</b></label>
                <input type="text"  name="vlrParc" id="vlrParc" value=""  disabled/>
              </div> 

                
               
               <div data-role="fieldcontain">
                 <label for="ObsOrc"><b>Observa&ccedil;&atilde;o :</b></label>
                 <textarea cols="40" rows="10" name="ObsOrc" id="ObsOrc"></textarea>
               </div>
               


              <?php
/*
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
				*/	
				?> 

               
              <!-- <a href="#" data-theme="c" data-role="button" onClick="" >Adicionar pagamento</a>-->
               
               <a href="#" data-theme="e" data-role="button" onClick="FecharOrcamento();" >Concluir</a>


    </div>


</div>
 
 
  <div data-role="page" id="OrcReusult">
    <div data-role="header">


          <div class="ui-grid-c">
            <div class="ui-block-a"><br><br>Concluir Pedido</div>
            <div class="ui-block-b"><br><br>Operador: <?php echo $_SESSION ["usu_login"]; ?></div>
            <div class="ui-block-c">&nbsp;&nbsp;</div>
            <div class="ui-block-d"><br><br><a href="#welcome"> <img src="home.png" title="Voltar para o menu principal"/></a></div>
          </div>

    </div>
    <div data-role="content" id="nrOrcamento"></div>
    <div data-role="footer">
      <h4>&nbsp;&nbsp;</h4>
    </div>
  </div>  
  





  
  <div data-role="page" id="copaFecha">
  
      <div data-role="header">

          <div class="ui-grid-c">
            <div class="ui-block-a"><br><br>Solicitar Copa&nbsp;&nbsp;&nbsp; <?php echo strtoupper($_SESSION["nomecliente"]); ?></div>
            <div class="ui-block-b"><br><br>Operador: <?php echo $_SESSION ["usu_login"]; ?></div>
            <div class="ui-block-c">&nbsp;&nbsp;</div>
            <div class="ui-block-d"><br><br><a href="#welcome"> <img src="home.png" title="Voltar para o menu principal"/></a></div>
          </div>
          
          
      </div>
  
      <div data-role="content">
      
         <div id="copadados">    
         
         
         </div>
         
         <div data-role="fieldcontain">
           <label for="obs"><b>Observa&ccedil;&atilde;o:</b></label>
           <textarea cols="40" rows="8" name="obs" id="obs"></textarea>
         </div>
         <a href="#" data-role="button" data-icon="check" onClick="SolicitarCafe();">Solicitar</a>
         
         
     </div>

  
  </div>



  <div data-role="page" id="promocao">
  
      <div data-role="header">


          <div class="ui-grid-c">
            <div class="ui-block-a"><br><br>Promo&ccedil;&atilde;o</div>
            <div class="ui-block-b"><br><br>Operador: <?php echo $_SESSION ["usu_login"]; ?></div>
            <div class="ui-block-c">&nbsp;&nbsp;</div>
            <div class="ui-block-d"><br><br><a href="#welcome"> <img src="home.png" title="Voltar para o menu principal"/></a></div>
          </div>

      </div>
  
      <div data-role="content" id="promoprod">        
      
      </div>
  
  </div>


  <div data-role="page" id="copa">
  
      <div data-role="header">


          <div class="ui-grid-c">
            <div class="ui-block-a"><br><br>Consultar Cardapio;</div>
            <div class="ui-block-b"><br><br>Operador: <?php echo $_SESSION ["usu_login"]; ?></div>
            <div class="ui-block-c">&nbsp;&nbsp;</div>
            <div class="ui-block-d"><br><br><a href="#welcome"> <img src="home.png" title="Voltar para o menu principal"/></a></div>
          </div>
          

      </div>
  
      <div data-role="content">
              
              <div data-role="fieldcontain">
                <label for="edtcardapio"><b>Cardapio:</b></label>
                <input type="text" name="edtcardapio" id="edtcardapio" value=""  />
                <a href="#resultCard" data-role="button" data-icon="search" data-theme="a" onClick="ConsultaCardapio();">Buscar</a>
              </div>              

      </div>
  
  </div>
  
  
  <div data-role="page" id="consproduto">
  
      <div data-role="header">

          
          <div class="ui-grid-c">
            <div class="ui-block-a"><br><br>Consultar Produto</div>
            <div class="ui-block-b"><br><br>Operador: <?php echo $_SESSION ["usu_login"]; ?></div>
            <div class="ui-block-c">&nbsp;&nbsp;</div>
            <div class="ui-block-d"><br><br><a href="#welcome"> <img src="home.png"  title="Voltar para o menu principal"/></a></div>
          </div>
          
      </div>
  
          <div data-role="content" id="consfiltroprod">

               <div data-role="fieldcontain">
                <label for="tipo"><b>Filtro :</b></label>
                <select name="tipo" id="tipo" data-role="slider">
                  <option value="1">Codigo</option>
                  <option value="2" selected>Produto</option>
                </select>
               </div>


              <div data-role="fieldcontain">
                <label for="edtvalor"><b>C&oacute;digo ou Descri&ccedil;&atilde;o:</b></label>
                <input type="text" name="edtvalor" id="edtvalor" value=""  />
                <a href="#resultprod" data-role="button" data-icon="search" data-theme="a" onClick="ConsultarProduto();">Buscar</a>
              </div>              
              
              
              
           </div>
   
  
 </div>

<div data-role="page" id="resultprod">
  
      <div data-role="header">

          
           <div class="ui-grid-c">
            <div class="ui-block-a"><br><br>Resultado da Consulta</div>
            <div class="ui-block-b"><br><br>Operador: <?php echo $_SESSION ["usu_login"]; ?></div>
            <div class="ui-block-c">&nbsp;&nbsp;</div>
            <div class="ui-block-d"><br><br><a href="#welcome" > <img src="home.png" title="Voltar para o menu principal"/></a></div>
          </div>

      </div>
  
      <div data-role="content" id="resprod">

        
        
      </div>
  
  </div>
 

<div data-role="page" id="resultCard">
  
      <div data-role="header">

          
           <div class="ui-grid-c">
            <div class="ui-block-a"><br><br>Resultado da Consulta</div>
            <div class="ui-block-b"><br><br>Operador: <?php echo $_SESSION ["usu_login"]; ?></div>
            <div class="ui-block-c">&nbsp;&nbsp;</div>
            <div class="ui-block-d"><br><br><a href="#welcome" > <img src="home.png" title="Voltar para o menu principal"/></a></div>
          </div>

      </div>
  
      <div data-role="content" id="cardapiores">

        
        
      </div>
  
  </div>



<div data-role="page" id="itemvenda">
  
      <div data-role="header">


            <div class="ui-grid-c">
            <div class="ui-block-a"><br><br>Adicionando item</div>
            <div class="ui-block-b"><br><br>Operador: <?php echo $_SESSION ["usu_login"]; ?></div>
            <div class="ui-block-c">&nbsp;&nbsp;</div>
            <div class="ui-block-d"><br><br><a href="#welcome" > <img src="home.png" title="Voltar para o menu principal"/></a></div>
          </div>
      </div>
  
      <div data-role="content" id="itemadd">        

            <div data-role="fieldcontain"> 
          <label for="codigo"><b>C&oacute;digo:</b></label>  
          <input type="text" name="codigo" id="codigo" value="" disabled />  
          </div>  
          
          <div data-role="fieldcontain">   
          <label for="descricao"><b>Descri&ccedil;&atilde;o:</b></label>  
          <input type="text" name="descricao" id="descricao" value="0" onBlur="ValidaDescCustomizado();" /> 
          <input type="hidden" name="descust" id="descust" value="0"  />   
          </div>   
          
          <div data-role="fieldcontain">  
          <label for="qtde"><b>Quantidade:</b></label>  
          <input type="number" name="qtde" id="qtde" value="1" />           
          </div>  
          
          <div id='customizado' style="display:none">
            <div data-role="fieldcontain">
              <label for="tabela"><b>Tabela:</b></label>
              <input type="number" name="tabela" id="tabela" value="" onBlur="ValidaDescCustomizado();" />
            </div>
           
            <div data-role="fieldcontain">
              <label for="fator"><b>Fator:</b></label>
              <input type="number" name="fator" id="fator" value="" onBlur="Calculaustomizado();"  />
            </div>
           
           
          </div>
          
          <div data-role="fieldcontain">   
          <label for="valor"><b>Valor:</b></label>  
          <input type="number" name="valor" id="valor" value=""/>  
          <input type="hidden" name="flag" id="flag" value="" />
          
          </div>  
          
          <div data-role="controlgroup" data-type="horizontal" align="center">
          <a href="#consproduto" data-role="button" data-icon="plus" data-theme="a" onClick="ConfirmaItem(0);">&nbsp;&nbsp;Adicionar</a>
          <a href="#" data-role="button" data-icon="check" data-theme="b" onClick="ConfirmaItem(1);">&nbsp;&nbsp;Concluir</a>
          </div>          
          


      </div>
  
  </div>



<div data-role="page" id="itemcardapio">
  
      <div data-role="header">


            <div class="ui-grid-c">
            <div class="ui-block-a"><br><br>Item para Copa</div>
            <div class="ui-block-b"><br><br>Operador: <?php echo $_SESSION ["usu_login"]; ?></div>
            <div class="ui-block-c">&nbsp;&nbsp;</div>
            <div class="ui-block-d"><br><br><a href="#welcome" > <img src="home.png" title="Voltar para o menu principal"/></a></div>
          </div>
      </div>
  
      <div data-role="content" id="itemaddCard">        

          
          <div data-role="fieldcontain">   
          <label for="carddesc"><b>Descri&ccedil;&atilde;o:</b></label>  
          <input type="text" name="carddesc" id="carddesc" value="" />           
          </div>   
          
          <div data-role="fieldcontain">  
          <label for="qtdcard"><b>Quantidade:</b></label>  
          <input type="number" name="qtdcard" id="qtdcard" value="1"/>           
          </div>  
          
           
          
          <div data-role="controlgroup" data-type="horizontal" align="center">
            <a href="#copa" data-role="button" data-icon="plus" data-theme="a" onClick="ConfirmaItemCard(0);">&nbsp;&nbsp;Adicionar</a>
            <a href="#" data-role="button" data-icon="check" data-theme="b" onClick="ConfirmaItemCard(1);">&nbsp;&nbsp;Concluir</a>
          </div>          
          


      </div>
  
  </div>




  

<div data-role="page" id="cadclientecad">

      <div data-role="header">


            <div class="ui-grid-c">
              <div class="ui-block-a"><br><br>Cadastro de Cliente</div>
              <div class="ui-block-b"><br><br>Operador: <?php echo $_SESSION ["usu_login"]; ?></div>
              
              <div class="ui-block-c"><br><br>
              <a href="#" onClick="ConfirmaCliente();" data-icon="check" data-role="button" data-theme="e">Confirma</a></div>
<div class="ui-block-d"><br><br><a href="#" onClick="redirecionar('welcome.php');"> <img src="home.png" title="Voltar para o menu principal"/></a></div>
            </div>

      </div>
  
      <div data-role="content" id="clientedados">

      </div>

   
      
</div>

  <div data-role="page" id="cadcliente">
  
      <div data-role="header">

          
            <div class="ui-grid-b">
            <div class="ui-block-a"><br><br>Cadastro de Cliente</div>
            <div class="ui-block-b"><br><br>Operador: <?php echo $_SESSION ["usu_login"]; ?></div>
            <div class="ui-block-c">&nbsp;&nbsp;</div>
            <div class="ui-block-d"><br><br><a href="#welcome"> <img src="home.png" title="Voltar para o menu principal"/></a></div>
          </div>


      </div>
  
      <div data-role="content">
        <div data-role="fieldcontain">
          <label for="valorcliente"><b>Nome ou CPF/CNPJ:</b></label>
          <input type="text" name="valorcliente" id="valorcliente" required  />
        </div>
        <a href="#" data-role="button" onClick="verificaCliente();">Verificar </a>
        
        
      </div>
  
  </div>

  <div data-role="page" id="ConsOrc">
    <div data-role="header">

          
            <div class="ui-grid-c">
            <div class="ui-block-a"><br><br>Consultar Pedido</div>
            <div class="ui-block-b"><br><br>Operador: <?php echo $_SESSION ["usu_login"]; ?></div>
            <div class="ui-block-c">&nbsp;&nbsp;</div>
            <div class="ui-block-d"><br><br><a href="#welcome"> <img src="home.png" title="Voltar para o menu principal"/></a></div>
          </div>

    </div>
    
    <div data-role="content">
    

        <div data-role="fieldcontain">
          <label for="valorbusca"><b>Cpf ou Cnpj / Nome:</b></label>
          <input type="text" name="valorbusca" id="valorbusca" value="" />
        </div>
        
        <div data-role="fieldcontain">
             <label for="idemppesq" class="select"><b>Empresa:</b></label>
             <select name="idemppesq" id="idemppesq">
             <option value="{4637C107-65EA-4057-A256-14884498103A}" >KIBRASA</option>
             <option value="{E0B16D0F-0712-45FC-BE14-686643F4C3A1}" >DISTRIBUIDORA DOIS IRMAOS
             
			 <?php //echo $optEmpresa; ?>
             
             </select>  
        </div>
        
        <div data-role="fieldcontain">
             <label for="tipodata" class="select"><b>Per&iacute;odo:</b></label>
             <select name="tipodata" id="tipodata">
               <option value="0" selected >HOJE</option>
               <option value="1">SEMANA ATUAL</option>
               <option value="2">M&Ecirc;S ATUAL</option> 
               <option value="3">M&Ecirc;S ANTERIOR</option>
			   <option value="4">GERAL</option>
             </select>  
        </div>
        
        
        <a href="#" data-role="button" onClick="BuscarOrcamento();">Buscar </a>

    </div>
    
    
    <div data-role="footer">
      <h4>&nbsp;&nbsp;</h4>
    </div>
  </div>
  
  
  <div data-role="page" id="resConsOrc">
    <div data-role="header">

          
            <div class="ui-grid-c">
            <div class="ui-block-a"><br><br>Buscar Pedido</div>
            <div class="ui-block-b"><br><br>Operador: <?php echo $_SESSION ["usu_login"]; ?></div>
            <div class="ui-block-c">&nbsp;&nbsp;</div>
            <div class="ui-block-d"><br><br><a href="#welcome"> <img src="home.png" title="Voltar para o menu principal"/></a></div>
          </div>

    </div>
    <div data-role="content" id="resConsulta">
    
    </div>


    <div data-role="footer">
      <h4>&nbsp;&nbsp;</h4>
    </div>
  </div>

  <div data-role="page" id="ItensOrcCons">
    <div data-role="header">

          
            <div class="ui-grid-c">
            <div class="ui-block-a"><br><br>Busca Pedido</div>
            <div class="ui-block-b"><br><br>Operador: <?php echo $_SESSION ["usu_login"]; ?></div>
            <div class="ui-block-c">&nbsp;&nbsp;</div>
            <div class="ui-block-d"><br><br><a href="#welcome"> <img src="home.png" title="Voltar para o menu principal"/></a></div>
            </div>

    </div>
    <div data-role="content" id="ItensView">
    
    
    </div>
    <div data-role="footer">
      <h4>&nbsp;</h4>
    </div>
  </div>
  
  
  <div data-role="page" id="consCliente">
    <div data-role="header">

          
            <div class="ui-grid-c">
            <div class="ui-block-a"><br><br>Procurar Cliente&nbsp;&nbsp;&nbsp;&nbsp; <a href="#" onClick="VisualizarClientes();"> <img src="addcli.png" title="Voltar para o menu principal"/></a></div>
            <div class="ui-block-b"><br><br>Operador: <?php echo $_SESSION ["usu_login"]; ?></div>
            <div class="ui-block-c">&nbsp;&nbsp;</div>
            <div class="ui-block-d"><br><br><a href="#welcome"> <img src="home.png" title="Voltar para o menu principal"/></a></div>
            </div>

    </div>
    <div data-role="content" id="consClientResult">
    
    
    </div>
    <div data-role="footer">
      <h4>&nbsp;</h4>
    </div>
  </div>
  

  <div data-role="page" id="ArquitetoCad">
    <div data-role="header">

          
            <div class="ui-grid-c">
            <div class="ui-block-a"><br><br>Cadastro de Arquiteto</div>
            <div class="ui-block-b"><br><br>Operador: <?php echo $_SESSION ["usu_login"]; ?></div>
            <div class="ui-block-c">&nbsp;&nbsp;</div>
            <div class="ui-block-d"><br><br><a href="#welcome"> <img src="home.png" title="Voltar para o menu principal"/></a></div>
            </div>

    </div>
    <div data-role="content">
      <div data-role="fieldcontain">
        <label for="documento"><b>CPF:</b></label>
        <input type="number" name="documento" id="documento" value=""  />
      </div>
      
      <div data-role="fieldcontain">
        <label for="nomeArq"><b>Nome:</b></label>
        <input type="text" name="nomeArq" id="nomeArq" value=""  />
      </div>
      
      <div data-role="fieldcontain">
        <label for="foneArq"><b>Fone:</b></label>
        <input type="text" name="foneArq" id="foneArq" onKeyPress="Mascara(this);" maxlength="13" value=""   />
      </div>
      
      <div data-role="fieldcontain">
        <label for="emailArq"><b>Email:</b></label>
        <input type="email" name="emailArq" id="emailArq" value=""  />
      </div>
      
      
      <a href="#" data-role="button" onClick="CadastrarArquiteto();">Salvar </a>
      
    
    
    </div>
    <div data-role="footer">
      <h4>&nbsp;</h4>
    </div>
  </div>


  <div data-role="page" id="VerEstoque">
    <div data-role="header">

      
            <div class="ui-grid-c">
            <div class="ui-block-a"><br><br>Estoques</div>
            <div class="ui-block-b"><br><br>Operador: <?php echo $_SESSION ["usu_login"]; ?></div>
            <div class="ui-block-c">&nbsp;&nbsp;</div>
            <div class="ui-block-d"><br><br><a href="#welcome"> <img src="home.png" title="Voltar para o menu principal"/></a></div>
            </div>

    </div>
    <div data-role="content" id="viewestoque">
    
    </div>
    <div data-role="footer">
      <h4>&nbsp;&nbsp;&nbsp;</h4>
    </div>
  </div>



  <div data-role="page" id="AcessoLoja">
    <div data-role="header">

          
            <div class="ui-grid-c">
            <div class="ui-block-a"><br><br>Cadastro de Arquiteto</div>
            <div class="ui-block-b"><br><br>Operador: <?php echo $_SESSION ["usu_login"]; ?></div>
            <div class="ui-block-c">&nbsp;&nbsp;</div>
            <div class="ui-block-d"><br><br><a href="#welcome"> <img src="home.png" title="Voltar para o menu principal"/></a></div>       
            
            </div>

    </div>
    <div data-role="content" id="ContaCli">
      <div data-role="controlgroup">
      <a href="#" data-role="button" data-theme="b" onClick="ContarCliente('M');">Masculino</a>
      <a href="#" data-role="button" data-theme="e" onClick="ContarCliente('F');">Feminino</a></div>
      <div id="msn"> </div>
    
    
    </div>
    <div data-role="footer">
      <h4></h4>
    </div>
  </div>

  <div data-role="page" id="Vencidos">
    <div data-role="header">

          
            <div class="ui-grid-c">
            <div class="ui-block-a"><br><br>Clientes Vencidos</div>
            <div class="ui-block-b"><br><br>Operador: <?php echo $_SESSION ["usu_login"]; ?></div>
            <div class="ui-block-c">&nbsp;&nbsp;</div>
            <div class="ui-block-d"><br><br><a href="#welcome"> <img src="home.png" title="Voltar para o menu principal"/></a></div>       
            
            </div>

    </div>
    <div data-role="content" id="VencidosItem">
    
    
    </div>
    <div data-role="footer">
      <h4></h4>
    </div>
  </div>



  </body>
</html>
  
