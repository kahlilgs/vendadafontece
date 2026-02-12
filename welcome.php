<?php
header('Content-Type: text/html; charset=UTF-8');
include('funcao.php');

if ($_SESSION["usu_login"] == "") {
  header("location: index.php");
}
// include('conexao.php');
//var_dump($_SESSION["itens"]); 

?>

<!DOCTYPE html>
<html>

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="initial-scale=1.0, user-scalable=no">
  <title>Venda</title>
  <script type="text/javascript" src="jsp/carregar.js"></script>
  <script type="text/javascript" src="jsp/script.js"></script>
  <link rel="shortcut icon" type="image/x-icon" href="favicon.ico">

  <link href="css/bootstrap.css" rel="stylesheet">
  <link href="css/tabelas.css" rel="stylesheet">



  <link rel="stylesheet" href="themes/unique.min.css" />
  <link rel="stylesheet" href="themes/jquery.mobile.icons.min.css" />
  <link rel="stylesheet" href="jquery.mobile.structure-1.4.5.min.css" />

  <script src="jquery-1.11.1.min.js"></script>
  <script src="jquery.mobile-1.4.5.min.js"></script>

  <link rel="stylesheet" href="interna.css" />

  <script src="jquery-ui.js"></script>

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css"
    integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
  <link href="https://cdn.jsdelivr.net/npm/swiffy-slider@1.6.0/dist/css/swiffy-slider.min.css" rel="stylesheet"
    crossorigin="anonymous">


  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js"
    integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q"
    crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js"
    integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl"
    crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/swiffy-slider@1.6.0/dist/js/swiffy-slider.min.js" crossorigin="anonymous"
    defer></script>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

 




  <script type="text/javascript">
document.addEventListener('DOMContentLoaded', () => {


  // Novo código: se “disableCnpj=1” na URL, desabilitar #cnpj
  let hiddenField = document.getElementById("disableFlag"); // Campo oculto
  let cnpjField   = document.getElementById("cnpj");        // Campo principal

  if (hiddenField && cnpjField) {
    if (hiddenField.value === "1") {
      cnpjField.disabled = true;
      console.log("CNPJ desabilitado automaticamente (disableFlag=1).");
    } else {
      cnpjField.disabled = false; 
      console.log("CNPJ habilitado (disableFlag != 1).");
    }
  }
});


    function ValidaEmail() {
      var obj = eval("document.forms[0].Email");
      var txt = obj.value;
      if ((txt.length != 0) && ((txt.indexOf("@") < 1) || (txt.indexOf('.') < 7))) {
        alert('Email incorreto');
        obj.focus();
      }
    }

    function float2moeda(num) {

      x = 0;

      if (num < 0) {
        num = Math.abs(num);
        x = 1;
      }

      if (isNaN(num)) num = "0";
      cents = Math.floor((num * 100 + 0.5) % 100);

      num = Math.floor((num * 100 + 0.5) / 100).toString();

      if (cents < 10) cents = "0" + cents;
      for (var i = 0; i < Math.floor((num.length - (1 + i)) / 3); i++)
        num = num.substring(0, num.length - (4 * i + 3)) + '.'
          + num.substring(num.length - (4 * i + 3));

      ret = num + ',' + cents;
      if (x == 1) ret = ' - ' + ret; return ret;

    }

    function removeSpecialCharSimple(strToReplace) {
      strSChar = "áàãâäéèêëíìîïóòõôöúùûüçÁÀÃÂÄÉÈÊËÍÌÎÏÓÒÕÖÔÚÙÛÜÇ";
      strNoSChars = "aaaaaeeeeiiiiooooouuuucAAAAAEEEEIIIIOOOOOUUUUC";
      var newStr = "";
      for (var i = 0; i < strToReplace.length; i++) {
        if (strSChar.indexOf(strToReplace.charAt(i)) != -1) {
          newStr += strNoSChars.substr(strSChar.search(strToReplace.substr(i, 1)), 1);
        } else {
          newStr += strToReplace.substr(i, 1);
        }
      }
      return newStr;
    }


    function getEndereco() {
    // Se o campo CEP não estiver vazio
    if ($.trim($("#cep").val()) != "") {
        // Faz a requisição para a API do ViaCEP
        $.getJSON("https://viacep.com.br/ws/" + $("#cep").val() + "/json/", function(data) {
            // Verifica se a API retornou um erro
            if (!("erro" in data)) {
                // Preenche os campos com os dados retornados
                $("#logradouro").val(removeSpecialCharSimple(data.logradouro));
                $("#bairro").val(removeSpecialCharSimple(data.bairro));
                $("#cidade").val(removeSpecialCharSimple(data.localidade));

                // Atualiza o campo <select> de UF com a UF retornada pela API
                $("#uf option").each(function() {
                    if ($(this).val() == data.uf) {
                        $(this).prop("selected", true);
                    } else {
                        $(this).prop("selected", false);
                    }
                });
            } else {
                alert("Endereço não encontrado");
            }
        }).fail(function() {
            alert("Erro ao consultar o CEP. Por favor, tente novamente.");
        });
    }
}

function removeSpecialCharSimple(strToReplace) {
    const strSChar = "áàãâäéèêëíìîïóòõôöúùûüçÁÀÃÂÄÉÈÊËÍÌÎÏÓÒÕÖÔÚÙÛÜÇ";
    const strNoSChars = "aaaaaeeeeiiiiooooouuuucAAAAAEEEEIIIIOOOOOUUUUC";
    let newStr = "";
    for (let i = 0; i < strToReplace.length; i++) {
        const char = strToReplace.charAt(i);
        const index = strSChar.indexOf(char);
        newStr += index !== -1 ? strNoSChars.charAt(index) : char;
    }
    return newStr;
}




    // $(document).ready(function () {

    //   $('#cidade').autocomplete(
    //     {
    //       source: "cidades.php",
    //       minLength: 3
    //     });
    // });

    // $(document).ready(function () {

    //   $('#bairro').autocomplete(
    //     {
    //       source: "bairros.php",
    //       minLength: 3
    //     });
    // });


  // $('#idempresaprod').on('onblur', function() {
  //   console.log('Evento de mudança acionado!');
  // var empresaId = $(this).val();
  // var codigo = document.getElementById("codigo").value;
  // //alert('erro');
  // $.ajax({
  //   url: 'http://localhost:9421/datasnap/rest/TDMServerM/GetSaldoEstoqueDisponivel/7/'+ empresaId,
  //   dataType: 'json',

  //   success: function(data) {
  //     // atualiza o valor do campo de estoque com a resposta da solicitação AJAX      
  //     var resultado = JSON.parse(data).result
  //     console.log(resultado);
  //     $('input[name="valor"]').val(resultado[0]);
  //   },
  //   error: function(jqXHR, textStatus, errorThrown) {
  //     // lida com erros na solicitação AJAX
  //     console.error(textStatus, errorThrown);
  //   }

  //   // success: function(data) {
  //   //   alert(data);
  //   //   $('input[name="qtdestq"]').val(data); // Atualiza o valor do campo hidden com o valor da propriedade "quantidade" do objeto JSON retornado pelo servidor
  //   // }
    
  // });
  // });


  </script>



  <script type="text/javascript">

function CadastrarNovoCliente() {
      const fields = [
    'cnpj', 'nome', 'razao', 'cep', 'logradouro', 'numero',
    'complemento', 'bairro', 'cidade', 'fone', 'celular',
    'email', 'RG', 'dataNasc', 'instagram', 'roteiro', 'obscliente','disableFlag'
  ];
   
  // Limpa cada campo
  fields.forEach(function(fieldId) {
    let el = document.getElementById(fieldId);
    if (el) {
      el.value = "";  // Zera o valor do input ou textarea
    }
  });

  // Se houver <select> para UF, podemos setar para índice 0
  let ufSelect = document.getElementById("uf");
  if (ufSelect) {
    ufSelect.selectedIndex = 0; // ou defina o que for padrão
  }

  // Agora, redireciona
       window.location.href = 'welcome.php#ClientCad';
}

    var tipo = "0";

    function trim(str) {
      return str.replace(/^\s+|\s+$/g, "");
    }

    function SetTipo(Valor) {
      tipo = Valor;
    }

    $(document).ready(function() {
     
      var idEmpresaProdElem = document.getElementById("idempresaprod");
      if (idEmpresaProdElem) {
        idEmpresaProdElem.addEventListener("change", limparSelecaoLotes);
      }

  function limparSelecaoLotes() {
    var lotesSelectWrapper = document.getElementById("lotesSelect-button");
    var spanElement = lotesSelectWrapper.querySelector("span");

    if (spanElement) {
      lotesSelectWrapper.removeChild(spanElement);
    }
  }

  // Resto do código...

  $("#cnpj").on("blur", function() {
  var cpfVal = $(this).val().trim();
  if (cpfVal !== "") {
    // Mostra o loading
    $("#loadingIndicator").show();

    $.ajax({
      url: 'consultacpf.php',
      type: 'GET',
      data: { cpf: cpfVal },
      dataType: 'json',
      success: function(response) {
        // Lógica de sucesso
        if (response && response.result && response.result[0]) {
          var dados = response.result[0];
          if (dados.length > 0) {
            alert("CPF/CNPJ já foi cadastrado favor verifique os dados :\n" +
             "Cliente: " + dados[0].NOMEFANTASIA);
            
             setTimeout(function(){
              window.location.href = "welcome.php#cadcliente";
            }, 10);
          } 
          // else {
          //   alert("Nenhum resultado encontrado para este CPF/CNPJ.");
          // }
        } else if (response && response.error) {
          alert("Erro na busca: " + response.error);
        } else {
          alert("Estrutura de retorno inesperada.");
        }
      },
      error: function(xhr, status, error) {
        alert("Erro ao verificar CPF/CNPJ:\n" + error);
      },
      complete: function() {
        // Sempre esconde o loading, seja sucesso ou erro
        $("#loadingIndicator").hide();
      }
    });
  }
});

});


// function handleChange() {
//   if ($("#requisitarCompra").is(":checked")) {
//     carregaEmpresaFab(); // Chama a função para carregar as opções do select
//   } else {
//     $("#idempresaprod").val("-1");
//     $("#idempresaprod").change(); 
//     carregarComEstoque();

//   }
// }

function handleChange() {
  // if ($("#requisitarCompra").is(":checked")) {
    
  //   $("#idempresaprod-button span").text("Seleciona Empresa");
  
  //   // Define o valor do select de volta para -1
  //   $("#idempresaprod").val("-1");
  //   $("#lotesSelect").empty();

  //   $("#lotesSelect").val("-1");
  //   $("#lotesSelect-button span").text("");
  //   //$("#lotesSelect").empty();


  //   carregaEmpresaFab(); // Chama a função para carregar as opções do select
  //  // carregarLotesFab();

  // } else {
    // Altera o texto dentro do <span>
    $("#idempresaprod-button span").text("Seleciona Empresa");
  
    // Define o valor do select de volta para -1
    $("#idempresaprod").val("-1");
    
    $("#lotesSelect").val("-1");
    $("#lotesSelect-button span").text("Escolha a Opção de Estoque");
    
    carregarComEstoque();
  //}
}




function VerificaDisponibilidade() {
    var dataInformada = new Date(document.getElementById('dtpreventrega').value);
    var dismaximo = document.getElementById('diasmax').value;
    var diasmin = document.getElementById('diasmim').value;
    var diaSemana = dataInformada.getDay();
    var dias = document.getElementById('diassemanas').value;
    var dataAtualSemHora = new Date();
    dataAtualSemHora.setHours(0, 0, 0, 0);
    var dataInformadaSemHora = new Date(dataInformada);
    dataInformadaSemHora.setHours(0, 0, 0, 0);
  
    var diferencaMilissegundos = dataInformadaSemHora - dataAtualSemHora;
    var diferencaDias = Math.ceil(diferencaMilissegundos / (1000 * 60 * 60 * 24));

    var itens = <?php echo json_encode($_SESSION['itens']); ?>;
    var fabricaUm = false;

    for (var i = 0; i < itens.length; i++) {
        var fabrica = parseInt(itens[i].fabrica);
        if (fabrica === 1) {
            fabricaUm = true;
        }
    }

    if (!fabricaUm) {
        if (!dias || dias.trim() === '') {
            alert('O sistema não encontrou a rota!\nInformar ao admin da loja!\nData escolhida será liberada, favor informar o deposito!');
            return;
        }

        if (dias.indexOf(diaSemana.toString()) == -1) {
            alert('Data informada não está no dia da semana configurada para essa área! Favor escolher outra data!');
            document.getElementById('dtpreventrega').value = '';
            return;
        }

        if (diferencaDias < 0) {
            alert('Data Inválida!');
            document.getElementById('dtpreventrega').value = '';
            return;
        }

        if (diferencaDias > dismaximo) {
            alert('A data informanda ultrapassou o limite máximo de\n' + dismaximo + ' dias!');
            document.getElementById('dtpreventrega').value = '';
            return;
        }

        if (diferencaDias < diasmin) {
            alert('A data informanda está abaixo do mínimo permitido de\n' + diasmin + ' dias!');
            document.getElementById('dtpreventrega').value = '';
            return;
        }

        ValidarCapacidadeEntrega().then(capacidadeValida => {
            if (!capacidadeValida) {
                alert('Capacidade de entrega insuficiente para a data escolhida.');
                document.getElementById('dtpreventrega').value = '';
            }
        }).catch(error => {
            console.error('Erro ao validar capacidade de entrega:', error);
            alert('Erro ao verificar capacidade de entrega. Tente novamente.');
        });
    }
}



function carregarFreteMontagem(TipoEntrega){
  var idsubgrupo = document.getElementById("idsubgrupos").value;

  document.getElementById("loadingIndicator").style.display = "block";

 $.ajax({
  url: 'DadosFreteMontagem.php',
  method: 'GET',
  data: {tipoentrega: TipoEntrega },
  dataType: 'json',

  success: function (data) {
    if (data.success) {
      var dados = data.valores[0][0];
     //document.getElementById("vlfrete").disabled = false; 
      document.getElementById("loadingIndicator").style.display = "none";
      
      
      document.getElementById("dtpreventrega").value = dados.PREV_DTENTREGA;      
      document.getElementById("vlfrete").value = dados.VALOR_FRETE;
      // document.getElementById("vlrMontagem").value = dados.VALOR_MONTAGEM;
      document.getElementById("diassemanas").value = dados.DIAS_SEMANAS;
      document.getElementById("diasmim").value = dados.DIASMIN;
      document.getElementById("diasmax").value = dados.DIASMAX;
      document.getElementById("capacidadeentrega").value = dados.CAPACID_ENTREGA;
      
      if (TipoEntrega == 2){
        document.getElementById("vlfrete").disabled = true; 
        document.getElementById("percfrete").disabled = true; 
      }
      else{
        document.getElementById("vlfrete").disabled = false; 
        document.getElementById("percfrete").disabled = false; 
      }


      
    } else {
      document.getElementById("loadingIndicator").style.display = "none";
      document.getElementById("vlfrete").disabled = true;
      
      
    }
  },

  error: function (jqXHR, textStatus, errorThrown) {
    document.getElementById("loadingIndicator").style.display = "none";
    alert('Problema em consultar os valores de entrega, montagem e prev. de entrega!');
  }
});
}



function carregarLotes() {
  var codigo = document.getElementById("codigo").value;
  var lotesSelect = document.getElementById("lotesSelect");
  var idempresa = document.getElementById("idempresaprod").value;
  var select = document.getElementById("lotesSelect");
  var lotesSelectButton = document.getElementById("lotesSelect-button");
  var lotesLabel = document.querySelector('label[for="lotesSelect"]');

  while (select.options.length > 0) {
    select.options.remove(0);
  }

  document.getElementById("loadingIndicator").style.display = "block";

  $.ajax({
    url: 'EstoqueLote.php',
    method: 'GET',
    data: { codigo: codigo, empresa: idempresa },
    dataType: 'json',

    success: function(data) {
      document.getElementById("loadingIndicator").style.display = "none";
      if (data.success) {
        var lotes = data.lotes;
        lotesSelect.innerHTML = "";

        if (lotes.length > 0) {
          lotesSelect.style.display = ""; // mostra o select
          if (lotesSelectButton) lotesSelectButton.style.display = ""; // mostra o wrapper
          if (lotesLabel) lotesLabel.style.display = ""; // mostra o label

          var option = document.createElement("option");
          option.value = "-1";
          option.textContent = "Selecione uma empresa primeiro";
          option.selected = true;
          lotesSelect.appendChild(option);

          for (var i = 0; i < lotes.length; i++) {
            var lote = lotes[i];
            var descLote = lote.DESC_LOTE;
            var qtdeLote = lote.QTDE;
            var idLote = lote.IDLOTE;

            var option = document.createElement("option");
            option.value = idLote + "|" + qtdeLote;
            option.textContent = descLote + " - " + qtdeLote;

            lotesSelect.appendChild(option);
          }
          lotesSelect.selectedIndex = 0;
        } else {
          lotesSelect.style.display = "none"; // oculta o select
          if (lotesSelectButton) lotesSelectButton.style.display = "none"; // oculta o wrapper
          if (lotesLabel) lotesLabel.style.display = "none"; // oculta o label
        }
      } else {
        lotesSelect.style.display = "none"; // oculta o select
        if (lotesSelectButton) lotesSelectButton.style.display = "none"; // oculta o wrapper
        if (lotesLabel) lotesLabel.style.display = "none"; // oculta o label
      }
    },

    error: function(jqXHR, textStatus, errorThrown) {
      document.getElementById("loadingIndicator").style.display = "none";
      lotesSelect.style.display = "none"; // oculta o select em caso de erro
      var lotesSelectButton = document.getElementById("lotesSelect-button");
      var lotesLabel = document.querySelector('label[for="lotesSelect"]');
      if (lotesSelectButton) lotesSelectButton.style.display = "none"; // oculta o wrapper em caso de erro
      if (lotesLabel) lotesLabel.style.display = "none"; // oculta o label em caso de erro
      alert('Problema em consultar o estoque lote!');
    }
  });
}


function carregarLotesFab() {
  var codigo = document.getElementById("codigo").value;
  var lotesSelect = document.getElementById("lotesSelect");
  var idempresa = document.getElementById("idempresaprod").value;
  
  document.getElementById("loadingIndicator").style.display = "block";

  $.ajax({
    url: 'EstoqueLoteFab.php',
    method: 'GET',
    data: { codigo: codigo, empresa: idempresa },
    dataType: 'json',

    success: function(data) {
      if (data.success) {
        var lotes = data.lotes;
        
        lotesSelect.innerHTML = "";
    
    var option = document.createElement("option");
    option.value = "-1";
    option.textContent = "Selecione uma empresa primeiro";
    option.selected = true; // Opção selecionada
    lotesSelect.appendChild(option);
    
    

    document.getElementById("loadingIndicator").style.display = "none";


   
        if (lotes.length > 0) {
          for (var i = 0; i < lotes.length; i++) {
            var lote = lotes[i];
            var descLote = lote.DESC_LOTE;
            var qtdeLote = lote.QTDE;
            var idLote = lote.IDLOTE;

            if (descLote.startsWith("DEP")) {
            var option = document.createElement("option");
            option.value = idLote + "|" + qtdeLote;
            option.textContent = descLote + " - " + qtdeLote;

            lotesSelect.appendChild(option);
           }
          }
          lotesSelect.selectedIndex = 0;
        } else {
          document.getElementById("loadingIndicator").style.display = "none";
          var option = document.createElement("option");
          option.textContent = "Não há lotes disponíveis";
          lotesSelect.appendChild(option);
          lotesSelect.selectedIndex = 0;
        }
      } else {
        document.getElementById("loadingIndicator").style.display = "none";
        var option = document.createElement("option");
        option.textContent = "Nenhum lote ou grade encontrado";
        lotesSelect.appendChild(option);
      }
    },

    error: function(jqXHR, textStatus, errorThrown) {
      document.getElementById("loadingIndicator").style.display = "none";
      alert('Problema em consultar o estoque lote!');
    }
  });
}


function carregaEmpresaFab() { 
    $.ajax({
      url: "empresafabrica.php", 
      type: "GET",
      dataType: "json",
      success: function(data) {
        var options = "<option value='-1' selected>Selecione Empresa</option>";
        $.each(data.result[0], function(index, empresa) {
          options += "<option value='" + empresa.IDPESSOA + "'>" + empresa.NOMEFANTASIA + "</option>";
        });
        $("#idempresaprod").html(options);
      },
      error: function(xhr, status, error) {
        console.error(error);
      }
    });
}


function carregarComEstoque() {
  var codigo = $("#codigo").val();

$.ajax({
    url: "empresaestoque.php",
    type: "GET",
    data: { codigo: codigo },
    dataType: "json",
    success: function(data) {
        if (data.result && data.result[0] && data.result[0].length > 0) {
            var options = "<option value='-1' selected>Selecione Empresa</option>";
            $.each(data.result[0], function(index, empresa) {
                options += "<option value='" + empresa.IDPESSOA + "'>" + empresa.NOMEFANTASIA + "</option>";
            });
            $("#idempresaprod").html(options);
        } else {
          //carregaEmpresaFab(); // Chamar a outra função aqui
        }
    },
    error: function(xhr, status, error) {
        console.error(error);
        //carregaEmpresaFab(); // Chamar a outra função em caso de erro
    }
  });
  }

function GetValorMontagem(){
  var idsubgrupo =  document.getElementById("idsubgrupos").value; 

  if (trim(idsubgrupo) != ''){
    $.ajax({
    url: 'GetMontagemValor.php?idsubgrupo='+idsubgrupo,
    dataType: 'json',

    success: function(data) {

      $('input[name="valorMont"]').val(data).parseFloat;     

    },
    error: function(jqXHR, textStatus,errorThrown) {
      // lida com erros na solicitação AJAX
      alert('Problema em consultar o valor de montagem!');
      //console.error(textStatus, errorThrown);
    }

    
    
  });

  }

}

function carregarestoque (Geral){
var codigo =  document.getElementById("codigo").value; 
var empresa = document.getElementById("idempresaprod").value; 
//var chkfabrica = document.getElementById("requisitarCompra");

var label = $("#estoqueLabel");
if (Geral == 1) {
  empresa = '0';
  label.html("<b>Estoque Geral</b>");  
}
else {  
  label.html("<b>Estoque Loja</b>");
}

    
document.getElementById("lotesSelect").selectedIndex = 0;

  $.ajax({
    url: 'estoqempresa.php?codigo='+codigo+'&empresa='+empresa,
    dataType: 'json',

    success: function(data) {
      // atualiza o valor do campo de estoque com a resposta da solicitação AJAX      
      //var resultado = JSON.parse(data).result
      //console.log(data);
      // var requisitarCompraContainer = $("#requisitarCompraContainer");
      // var requisitarCompraCheckbox = $("#requisitarCompra");


      $('input[name="qtdestq"]').val(data);

      //requisitarCompraContainer.show();     

    //   if (Geral == 1) {        
    //   if (data == 0 ){

    //     requisitarCompraContainer.show();   
    //   }
    //   else{

    //     requisitarCompraContainer.hide();
    //   }
    //  }
      // if (chkfabrica.checked  && empresa !== -1){
      //   carregarLotesFab();
      // }
      // else {

      if (empresa != -1 ){
        carregarLotes();
      }
    
      
      
      
    },
    error: function(jqXHR, textStatus,errorThrown) {
      // lida com erros na solicitação AJAX
      alert('Problema em consultar o estoque!');
      //console.error(textStatus, errorThrown);
    }

    // success: function(data) {
    //   alert(data);
    //   $('input[name="qtdestq"]').val(data); // Atualiza o valor do campo hidden com o valor da propriedade "quantidade" do objeto JSON retornado pelo servidor
    // }
    
  });

}


    function verificaCliente() {
      var dados = document.getElementById("valorcliente").value;
      var ok = true;

      if (dados.length < 1) {
        alert('Informe o pelo menos 3 caracteres');
        ok = false;
      }
      if (ok) {
        enviar('ListaClientes.php?dados=' + dados, 'GET', 'consClientResult', 'welcome.php#consCliente');
      } else {
        redirecionar('welcome.php#cadcliente');
      }
      //  if (cpfcpj!=""){ 
      //       enviar('verificarCliente.php?cpfcnpj='+cpfcpj,'GET','clientedados', 'welcome.php#cadclientecad');	     
      //   }
    }


    function VisualizarClientes(idpessoa) {
      redirecionar('verificarCliente.php?idpessoa=' + idpessoa);

    }

    function FinanceiroAberto(idpessoa, nome) {
      enviar('financeiroaberto.php?idcliente=' + idpessoa + '&cliente=' + nome, 'GET', 'clientedados', 'welcome.php#cadclientecad');

    }


    function VisualizarEstoque(codigo) {

      enviar('estoque.php?codigo=' + codigo, 'GET', 'viewestoque', 'welcome.php#VerEstoque');

    }

    function fechar() {
      document.getElementById('msn').style.display = 'none';

    }


    function abrir() {
      document.getElementById('msn').style.display = 'block';
      setTimeout("fechar()", 2200);
    }

    function ContarCliente(sexo) {
      // alert(sexo);
      //  document.getElementById("msn").style.visibility="visible";
      enviar('GravaContadorCliente.php?sexo=' + sexo, 'GET', 'msn', 'welcome.php#AcessoLoja');
      abrir();
      //  document.getElementById("msn").style.visibility="hidden";
    }


    function BuscarOrcamento() {
      var valor = document.getElementById("valorbusca").value;
      var empresa = document.getElementById("idemppesq").value;
      var tipodata = document.getElementById("tipodata").value;
      var ok = true;

      if (tipodata == 4 && trim(valor) == "") {
        alert('Informe o valor de pesquisa, quando for GERAL');
        ok = false;
      }
      if (ok) {
        enviar('ConsultaOrcamento.php?valor=' + valor + '&empresa=' + empresa + '&tipodata=' + tipodata, 'GET', 'resConsulta', 'welcome.php#resConsOrc');
      }
    }

    function VisualizarItens(idvenda, numorc, nome, formapag) {

      enviar('ItensOrcamentoView.php?idvenda=' + idvenda + '&codorc=' + numorc + '&nome=' + nome + '&formapag=' + formapag, 'GET', 'ItensView', 'welcome.php#ItensOrcCons');
    }

    function isNumber(n) {
      return !isNaN(parseFloat(n)) && isFinite(n);
    }

function normalizarData(dataString) {
    let partes = [];

    if (dataString.includes("/")) {
        // Formato DD/MM/YYYY ou MM/DD/YYYY
        partes = dataString.split("/");
    } else if (dataString.includes("-")) {
        // Formato YYYY-MM-DD ou DD-MM-YYYY
        partes = dataString.split("-");
    } else {
        throw new Error("Formato de data não reconhecido.");
    }

    // Determinar formato com base no número de caracteres
    if (partes[0].length === 4) {
        // Assume formato YYYY-MM-DD
        return `${partes[0]}-${partes[1].padStart(2, '0')}-${partes[2].padStart(2, '0')}`;
    } else if (partes[2].length === 4) {
        // Assume formato DD-MM-YYYY ou DD/MM/YYYY
        return `${partes[2]}-${partes[1].padStart(2, '0')}-${partes[0].padStart(2, '0')}`;
    } else {
        throw new Error("Formato de data não reconhecido.");
    }
}

function ValidarCapacidadeEntrega() {
    return new Promise((resolve, reject) => {
        var CapEntrega = document.getElementById("capacidadeentrega").value;
        var dtentergaprev = document.getElementById("dtpreventrega").value;

        if (!CapEntrega || !dtentergaprev) {
            return reject(new Error("Capacidade de entrega e data de previsão são obrigatórios."));
        }

        let formattedDate;
        try {
            formattedDate = normalizarData(dtentergaprev);
        } catch (error) {
            return reject(error);
        }

        fetch(`capentrega.php?dtentrega=${encodeURIComponent(formattedDate)}`)
            .then(response => {
                if (!response.ok) {
                    throw new Error(`Erro na requisição: ${response.statusText}`);
                }
                return response.json();
            })
            .then(data => {
                if (!data.result || data.result.length === 0) {
                    throw new Error("Resposta inválida do servidor.");
                }
                var Capacidade = data.result[0];
                resolve(Capacidade >= CapEntrega);
            })
            .catch(error => {
                console.error('Erro:', error);
                reject(error);
            });
    });
}






  function validarFabrica() {
    var fabricaZero = false;
    var fabricaUm = false;
    var itens = <?php echo json_encode($_SESSION['itens']); ?>;
    
    
    for (var i = 0; i < itens.length; i++) {
        var fabrica = parseInt(itens[i].fabrica);
        
        if (fabrica === 0 && fabricaZero === false) {
            fabricaZero = true;
    
        } else if (fabrica === 1 && fabricaUm === false) {
            fabricaUm = true;
    
        }
    }

    if (fabricaZero === true && fabricaUm === true) {
        return true; // Ambos os valores 0 e 1 foram encontrados
    } else {
        return false; // Pelo menos um valor está faltando
    }
}

function buscarDadosEmpresaPorCNPJ() {
  const cnpjInput = document.getElementById("cnpj");
  let cnpj = cnpjInput.value.replace(/\D/g, "");
  if (cnpj.length !== 14) {
    // Não precisa de alerta aqui, pois o evento é 'blur', podemos deixar a validação no PHP
    return;
  }

  // MUDANÇA PRINCIPAL: A URL agora aponta para o seu script PHP local
  fetch(`consulta_cnpj.php?cnpj=${cnpj}`)
    .then(response => {
      if (!response.ok) {
        throw new Error("Erro na resposta do seu servidor local");
      }
      return response.json();
    })
    .then(data => {
      // A validação de erro agora pode checar a mensagem do nosso script PHP
      if (data.status === "ERROR") {
        alert(data.message || "CNPJ não encontrado ou inválido.");
        return;
      }
      // O restante do código para preencher os campos continua igual
      document.getElementById("nome").value = data.fantasia || data.nome || "";
      document.getElementById("razao").value = data.nome || "";
      document.getElementById("cep").value = data.cep ? data.cep.replace(/\D/g, "") : "";
      document.getElementById("logradouro").value = data.logradouro || "";
      document.getElementById("numero").value = data.numero || "";
      document.getElementById("complemento").value = data.complemento || "";
      document.getElementById("bairro").value = data.bairro || "";
      document.getElementById("cidade").value = data.municipio || "";
      document.getElementById("uf").value = data.uf || "";
      document.getElementById("fone").value = data.telefone ? data.telefone.replace(/\D/g, "") : "";
      document.getElementById("email").value = data.email || "";
      
      // Limpar campos que não vêm da API
      document.getElementById("celular").value = "";
      document.getElementById("RG").value = "";
      document.getElementById("dataNasc").value = "";
      document.getElementById("instagram").value = "";
      document.getElementById("roteiro").value = "";
      document.getElementById("obscliente").value = "";
    })
    .catch((error) => {
      alert("Erro ao consultar dados da empresa. Tente novamente.\n" + error.message);
    });
}

// O código para adicionar o evento 'blur' continua o mesmo
document.addEventListener("DOMContentLoaded", function() {
  const cnpjInput = document.getElementById("cnpj");
  if (cnpjInput) {
    cnpjInput.addEventListener("blur", buscarDadosEmpresaPorCNPJ);
  }
});

// 18/07 - INÍCIO DA ALTERAÇÃO: Função FecharOrcamento ajustada para múltiplos pagamentos.
// Substitua a função inteira no seu arquivo welcome2.php

// Substitua a função inteira no seu arquivo welcome.php
async function FecharOrcamento() {
    // Coleta de todos os dados do formulário
    var obs = document.getElementById("ObsOrc") ? document.getElementById("ObsOrc").value : '';
    var desct = document.getElementById("desconto") ? document.getElementById("desconto").value : '0';
    var vlfrete = document.getElementById("vlfrete") ? document.getElementById("vlfrete").value : '0';
    var vlrMontagem = document.getElementById("vlrMontagem") ? document.getElementById("vlrMontagem").value : '0';
    var tipoentrega = document.getElementById("tipoentrega") ? document.getElementById("tipoentrega").value : -1;
    var nomecliente = document.getElementById("txtnome") ? document.getElementById("txtnome").value : '';
    var midia = document.getElementById("midia") ? document.getElementById("midia").value : '16';
    
    var ok = true;
    console.log("18/07 - Iniciando FecharOrcamento...");

    // Validações dos pagamentos (mantidas como estavam)
    let valorTotalLiq = parseFloat(document.getElementById('totalLiqOrc').value.replace(/\./g, '').replace(',', '.'));
    let pagamentos = JSON.parse(localStorage.getItem('pagamentos')) || [];
    let totalPago = 0;

    if (pagamentos.length === 0) {
        alert('Nenhum pagamento foi adicionado!');
        ok = false;
    }

    pagamentos.forEach(p => {
        // CORREÇÃO: Usar a chave 'valor' que ajustamos anteriormente
        totalPago += p.valor; 
    });

    if (Math.abs(valorTotalLiq - totalPago) > 0.01) {
        alert('O valor total dos pagamentos deve ser igual ao valor líquido do pedido!');
        ok = false;
    }

    if (tipoentrega == -1){
        alert('Informe o tipo de entrega!');
        ok = false;
    }

    // --- INÍCIO DA GRANDE MUDANÇA ---
    if (ok) {
        console.log("18/07 - Validações OK. Preparando para enviar via Fetch.");
        let pagamentoData = JSON.stringify(pagamentos);
        
        // Constrói a URL com todos os parâmetros
        let url = `fechaOrc.php?obs=${encodeURIComponent(obs)}&desconto=${desct}&vlfrete=${vlfrete}&vlrMontagem=${vlrMontagem}&midia=${midia}&nomecli=${encodeURIComponent(nomecliente)}&tipoentrega=${tipoentrega}&pagamentos=${encodeURIComponent(pagamentoData)}`;
        
        console.log("18/07 - URL da requisição Fetch:", url);
        
        // Substitui o redirecionamento por uma chamada Fetch
        fetch(url)
            .then(response => {
                if (!response.ok) {
                    throw new Error('Erro de rede ou servidor: ' + response.statusText);
                }
                return response.json(); // Converte a resposta em JSON
            })
            .then(data => {
                // 'data' é o objeto JSON retornado pelo PHP
                if (data.error === false) {
                    // Se a venda foi um sucesso
                    alert(data.message); // Exibe a mensagem de sucesso (Ex: "Venda 18679 Gerada com Sucesso!")
                    limparPagamentos(); // Limpa os dados de pagamento do navegador
                    redirecionar('sairCliente.php'); // Redireciona para a página final
                } else {
                    // Se o PHP retornou um erro
                    alert('Erro ao fechar o pedido: ' + data.message);
                }
            })
            .catch(error => {
                // Se ocorrer um erro de rede ou na conversão do JSON
                console.error('Erro na requisição Fetch:', error);
                alert('Ocorreu um erro de comunicação. Por favor, tente novamente.');
            });
        
    } else {
        console.log("18/07 - Validação falhou. O formulário não foi enviado.");
    }
    // --- FIM DA GRANDE MUDANÇA ---
}

    function Mascara(objeto) {
      if (objeto.value.length == 0)
        objeto.value = '(' + objeto.value;

      if (objeto.value.length == 3)
        objeto.value = objeto.value + ')';

      if (objeto.value.length == 9)
        objeto.value = objeto.value + '-';
    }

    function limitarTamanho(input, maxDigits) {
      if (input.value.length > maxDigits) {
       input.value = input.value.slice(0, maxDigits);
     }
    }

    function retirarAcento(palavra) {
      com_acento = 'áàãâäéèêëíìîïóòõôöúùûüçÁÀÃÂÄÉÈÊËÍÌÎÏÓÒÕÖÔÚÙÛÜÇ';
      sem_acento = 'aaaaaeeeeiiiiooooouuuucAAAAAEEEEIIIIOOOOOUUUUC';
      nova = '';
      for (i = 0; i < palavra.length; i++) {
        if (com_acento.search(palavra.substr(i, 1)) >= 0) {
          nova += sem_acento.substr(com_acento.search(palavra.substr(i, 1)), 1);
        }
        else {
          nova += palavra.substr(i, 1);
        }
      }
      return nova;
    }

    function Calculaustomizado() {
      var tabela = document.getElementById("tabela").value;
      var fator = document.getElementById("fator").value;
      var qtde = document.getElementById("qtde").value;
      if (tabela != "" && fator != "") {

        document.getElementById("valor").value = (parseFloat(tabela) * parseFloat(fator)) * parseFloat(qtde);
      }
    }

    function ConfirmaItemCard(tipo) {
      var descCard = document.getElementById("carddesc").value;
      var qtdeCard = document.getElementById("qtdcard").value;
      var ok = true;

      if (qtdeCard == "") {
        alert('Informe a Quandidade!');
        ok = false;

      }

      if (ok) {
        if (tipo == 0) {
          redirecionar('additemCard.php?descard=' + descCard + '&qtdcard=' + qtdeCard);
        }
        else {
          enviar('additemCard.php?descard=' + descCard + '&qtdcard=' + qtdeCard, 'GET', '', '');
          enviar('itensCopa.php', 'GET', 'copadados', 'welcome.php#copaFecha');
        }

      }

    }



    function ConfirmaItem(tipo) {
      var codigo = document.getElementById("codigo").value;
      var desc = document.getElementById("descricao").value;
      var tabela = document.getElementById("tabela").value;
      var fator = document.getElementById("fator").value;
      var valor = document.getElementById("valor").value;
      var qtde = document.getElementById("qtde").value;
      var div = document.getElementById("customizado");
      var flag = document.getElementById("flag").value;
      var flagfoto = document.getElementById("flagfoto").value;
      var qtdEmb = document.getElementById("qtdEmb").value;
      var sIdempresa = document.getElementById("idempresaprod").value;
      var Estoque  = document.getElementById("qtdestq").value; 
      var SelnomeEmpresa = document.getElementById("idempresaprod");
      var nomeEmpresa = SelnomeEmpresa.options[SelnomeEmpresa.selectedIndex].text;
      var lotesSelect = document.getElementById("lotesSelect");
      var valorSelecionado = lotesSelect.value;
      var flagDinheiro = document.getElementById("flagtabdinheiro").value;

      var selectedOption = "";
      var ValordesLote = "";

      // Só alimenta se o select estiver visível
      if (lotesSelect && lotesSelect.style.display !== "none") {
        selectedOption = lotesSelect.options[lotesSelect.selectedIndex].value;
        ValordesLote = lotesSelect.options[lotesSelect.selectedIndex].text;
      }
      
      var sidsubrupo =  document.getElementById("idsubgrupos").value;
      var ValorMontagem = document.getElementById("valorMont").value; 

      var values = selectedOption.split("|");
      var idLote = values[0];
      var qtdeLote = values[1];

      var ValorDescLote = ValordesLote.split("-");
      var DescLote = ValorDescLote[0];
    //  var requisitarCompraCheckbox = $("#requisitarCompra");
      var fabrica = 0;

     //alert(sidsubrupo);
      var ok = false;

      ok = true;
      if (codigo == "") {

        alert('Codigo nao existe!');
        ok = false;
        document.getElementById("codigo").focus();

      }

      if (desc == "") {
        alert('informe descrição do produto!');
        ok = false;
        document.getElementById("descricao").focus();

      }



    //  if (!idLote || !qtdeLote || qtdeLote === '0,000') {
    //      alert("Selecione um opção válida."+ valorSelecionado + ' - '+ qtdeLote);
    //      ok = false;

    // }

      if (flag == '1') {
        if (tabela == "") {

          alert('informe tabela!');
          ok = false;
          document.getElementById("tabela").focus();

        }


        if (document.getElementById("descust").value == document.getElementById("descricao").value) {

          ok = false;
          alert("produto customizado informe outra descricao!");
          document.getElementById("descricao").focus();

        }

        if (fator == "") {

          alert('informe fator!');
          ok = false;
          document.getElementById("fator").focus();

        }
      }
      if (valor == "") {

        alert('Produto sem preço de venda!');
        ok = false;

      }


      if (qtde == "") {

        alert('informe a quantidade!');
        document.getElementById("qtde").focus();
        ok = false;

      }

      if (qtde == "0") {

        alert('informe a quantidade!');
        document.getElementById("qtde").focus();
        ok = false;

      }

      if (sIdempresa == "-1") {

          alert('informe a Empresa!');
          document.getElementById("idempresaprod").focus();
          ok = false;
      }
     
     
   // if (!requisitarCompraCheckbox.prop("checked")) {
    
       fabrica = 0;

      
    // Só valida se o lotesSelect estiver visível
    var lotesSelectElem = document.getElementById("lotesSelect");
    if (lotesSelectElem && lotesSelectElem.style.display !== "none") {
      if (valorSelecionado === "" || valorSelecionado === "-1") {
        // Campo está vazio ou com valor -1
        alert('Selecione uma opção de estoque');
        ok = false;
      }

      if (parseFloat(qtde) > parseFloat(qtdeLote)) {
        alert('Estoque insuficiente para empresa e opção de estoque selecionada!');
        document.getElementById("idempresaprod").focus();
        ok = false;
      }
    } else {
      if (parseFloat(qtde) > parseFloat(Estoque)) {
        alert('Estoque geral insuficiente para atender este cliente!');
        document.getElementById("qtde").focus();
        ok = false;
      }
    }

  


    //}
    // else
    // {      
    //   fabrica = 1;
    //   //nomeEmpresa = 'FABRICA';
    //   DescLote = 'FABRICA';
      

    //   if (valorSelecionado === "" || valorSelecionado === "-1") {
    //      // Campo está vazio ou com valor -1
    //       alert('Selecione um opção de estoque');
    //       ok = false;
    //     }

    // }


      if (fator != "" && tabela != "") {
        valor = parseFloat(qtde) * (parseFloat(tabela) * parseFloat(fator));
      }
      else {
        valor = ((parseFloat(qtdEmb) * parseFloat(valor)) * parseFloat(qtde));
      }

     
      if (trim(ValorMontagem) === ''){
        ValorMontagem = 0;
      } 




      if (ok) {
        if (tipo == 0) {
          redirecionar('additem.php?codigo=' + codigo + '&descricao=' + desc + '&qtde=' + qtde + '&tabela=' + tabela + '&fator=' + fator + '&valor=' + valor + '&custom=' + flag + '&ok=0&sidempresa='+sIdempresa+'&nomeEmpresa='+nomeEmpresa+'&idlote='+idLote+'&DescLote='+DescLote+'&idsubgrupo='+sidsubrupo+'&flagfoto='+flagfoto+'&fabrica='+fabrica+'&ValorMontagem=' +ValorMontagem+ '&flagdinheiro=' + flagDinheiro);
          document.getElementById("qtde").value = 1;
        }
        else {
          //        redirecionar('additem.php?codigo='+codigo+'&descricao='+desc+'&qtde='+qtde+'&tabela='+tabela+'&fator='+fator+'&valor='+valor+'&custom='+flag+'&ok=1');	
          redirecionar('additem.php?codigo=' + codigo + '&descricao=' + desc + '&qtde=' + qtde + '&tabela=' + tabela + '&fator=' + fator + '&valor=' + valor + '&custom=' + flag + '&ok=1&sidempresa='+sIdempresa+'&nomeEmpresa='+nomeEmpresa+'&idlote='+idLote+'&DescLote='+DescLote+'&idsubgrupo='+sidsubrupo+'&flagfoto='+flagfoto+'&fabrica='+fabrica+'&ValorMontagem=' +ValorMontagem+ '&flagdinheiro=' + flagDinheiro);

          //      enviar('itemorcamento.php','GET','dadosorc','welcome.php#orcamento');
          document.getElementById("qtde").value = 1;

        }

      }

    }

    function CalculaDesc(Valor) {
      var TotalLiq = document.getElementById("totalLiqOrc");
      var desconto = document.getElementById("desconto").value;
      var TotalBruto = document.getElementById("totalgeral").value;
      var descPerc = document.getElementById("descPerc").value;
	  var descontoPerc = (desconto / TotalBruto) * 100;
	  var percVendedor =  "<?php echo $_SESSION['percDescUser']; ?>";
	   percVendedor = parseFloat(percVendedor.replace(",", "."));
	  
      var Valida = 99.00;
      if (desconto == '') { desconto = 0; desconto.value = 0; document.getElementById("desconto").value = 0; }
      if (Valor == 0) {
        Valor = TotalBruto;
      }

	  




 	  if (percVendedor === 0 && Valor > 0) {
		alert('Percentual do Vendedor não foi definido!');
        exit;		
	  }
	  
	  if (descontoPerc > percVendedor )
	  {
		alert('Desconto acima do permitido para esse vendedor!' + ' Percentual do vendedor: '+ percVendedor);
		document.getElementById("desconto").value = 0;
        exit;  
	  } 


      Valida = (Valor - parseFloat(desconto));
      TotalLiq.value = float2moeda((Valor - parseFloat(desconto)));
      // if (Valida == 0 || Valida < 0){		  
      //   alert('Valor desconto acima do permitido!');
      //   TotalLiq.value = float2moeda(TotalBruto);
      //   document.getElementById("desconto").value = 0;	
      // } 
       RecalcularTotalLiquido();

    }

 /**
 * 18/07/2025 - Função RecalcularTotalLiquido corrigida com a nova lógica de frete.
 * A função agora recebe qual campo foi editado ('percentual' ou 'valor').
 */
/**
 * 18/07/2025 - Versão completa e corrigida da função RecalcularTotalLiquido.
 * Inclui a lógica de desconto original e a nova lógica de frete.
 * A função agora recebe qual campo foi editado ('percentual' ou 'valor').
 */
function RecalcularTotalLiquido(campoEditado) {
    console.log(`18/07/2025 - Recalculando totais. Campo editado: ${campoEditado}`);

    var totalBruto = parseFloat(document.getElementById("totalgeral").value) || 0;
    var desconto = parseFloat(document.getElementById("desconto").value) || 0;
    var descPerc = parseFloat(document.getElementById("descPerc").value) || 0;
    var vlfreteEl = document.getElementById("vlfrete");
    var percfreteEl = document.getElementById("percfrete");

    // Lógica de cálculo de DESCONTO (Preservada da sua versão original)
    if (descPerc > 0) {
        desconto = totalBruto * (descPerc / 100);
        document.getElementById("desconto").value = desconto.toFixed(2);
    } else if (desconto > 0 && totalBruto > 0) {
        descPerc = (desconto / totalBruto) * 100;
        document.getElementById("descPerc").value = descPerc.toFixed(2);
    }

    // --- INÍCIO DA NOVA LÓGICA DE FRETE ---
    if (campoEditado === 'valor') {
        // O usuário editou o campo de VALOR (R$)
        let vlfrete = parseFloat(vlfreteEl.value) || 0;
        if (vlfrete === 0) {
            // Se o valor for zerado, ele zera o percentual (regra principal)
            percfreteEl.value = "0";
        } else if (totalBruto > 0) {
            // Se o valor for maior que zero, calcula o percentual correspondente
            let novoPerc = (vlfrete / totalBruto) * 100;
            percfreteEl.value = novoPerc.toFixed(2);
        }
    } 
    else if (campoEditado === 'percentual') {
        // O usuário editou o campo de PERCENTUAL (%)
        let percfrete = parseFloat(percfreteEl.value) || 0;
        if (percfrete > 0) {
             // Se o percentual for maior que zero, calcula o valor correspondente
            let novoValor = totalBruto * (percfrete / 100);
            vlfreteEl.value = novoValor.toFixed(2);
        }
        // Se o percentual for zerado, nada acontece com o campo de valor, conforme solicitado.
    }
    // --- FIM DA NOVA LÓGICA DE FRETE ---

    // Pega os valores finais de desconto e frete após todos os cálculos
    let descontoFinal = parseFloat(document.getElementById("desconto").value) || 0;
    let freteFinal = parseFloat(document.getElementById("vlfrete").value) || 0;
    
    // Calcula o novo total líquido
    var totalLiquido = totalBruto - descontoFinal + freteFinal;

    // Validação contra pagamentos existentes
    let totalPago = 0;
    const pagamentos = JSON.parse(localStorage.getItem('pagamentos')) || [];
    pagamentos.forEach(p => { totalPago += p.valor; }); // Usando a chave 'valor'

    if (totalLiquido < totalPago) {
        alert('O novo total do pedido é menor que o valor já pago. Os pagamentos serão removidos.');
        limparPagamentos();
    }

    // Atualiza o campo Total Líquido na UI
    document.getElementById("totalLiqOrc").value = float2moeda(totalLiquido);

    // Atualiza o campo "Valor Restante"
    calcularRestante();
}



    function CalculaDescPerc(PercMax) {
      var TotalLiq = document.getElementById("totalLiqOrc").value;
      var desconto = document.getElementById("desconto");
      var TotalBruto = document.getElementById("totalgeral").value;
      var descPerc = document.getElementById("descPerc").value;
      var ValorDesc = 0.00;
      var ValorLiqCalc = 0.00;

      if (descPerc > PercMax) {
        alert('Opa, Desconto acima do permitido!');
        document.getElementById("descPerc").value = 0;
        exit;
      };

      if (parseFloat(TotalBruto) > 0 && parseFloat(TotalLiq) > 0) {
        if (descPerc > 0) {
          ValorLiqCalc = parseFloat(TotalBruto) - (parseFloat(TotalBruto) * (parseFloat(descPerc) / 100));
          document.getElementById("totalLiqOrc").value = ValorLiqCalc.toFixed(2);
          ValorDesc = parseFloat(TotalBruto) * (parseFloat(descPerc) / 100);
          desconto.value = ValorDesc.toFixed(2);


        }
        else {
          document.getElementById("totalLiqOrc").value = TotalBruto;
          desconto.value = 0;
        }

      }
      RecalcularTotalLiquido();
    }

    function redrecOramento() {
      //enviar('itemorcamento.php','GET','dadosorc','welcome.php#orcamento');	
      window.location.href = 'welcome.php#orcamento';
    }

    function redrecCopa() {
      enviar('itensCopa.php', 'GET', 'copadados', 'welcome.php#copaFecha');
    }




  function AddItem(cod, desc, preco, custom, dados, qtdEmb, idsubgrupo, flagfoto) {
    var flag = custom;
    var desct = document.getElementById("descricao");
    var div = document.getElementById("customizado");
    var tabelapreco = dados.split("|");
    var i = 0;
    var ValorTipoPreco = new Array();

    document.getElementById("codigo").value = cod;
    document.getElementById("flag").value = custom;
    document.getElementById("qtdEmb").value = qtdEmb;
    document.getElementById("qtdestq").value = '0';
    document.getElementById("idsubgrupos").value = idsubgrupo;
    document.getElementById("flagfoto").value = flagfoto;

    console.log('Dados recebidos: ' + dados);

    desct.value = desc;

    if (flag == '0') {
        div.style.display = 'none';
        desct.readOnly = true;
        document.getElementById("descust").value = '';
    } else {
        div.style.display = 'block';
        desct.readOnly = false;
        document.getElementById("descricao").focus();
        document.getElementById("descust").value = document.getElementById("descricao").value;
    }

    // --- INÍCIO DAS MODIFICAÇÕES ---

    var tipoprecoSelect = document.getElementById("tipopreco");
    var flagDinheiroInput = document.getElementById("flagtabdinheiro");

    // Limpa o select antes de adicionar novas opções
    tipoprecoSelect.innerHTML = "";

    var tabelaCount = 0;
    for (i = 0; i < tabelapreco.length; i++) {
        ValorTipoPreco = tabelapreco[i].split(";");
        if (ValorTipoPreco[0] && ValorTipoPreco[0].trim() !== "") {
            
            var nomeTabela = ValorTipoPreco[0];
            var valorTabela = ValorTipoPreco[1];
            // Pega o quarto elemento, que é o flag (1 ou 0). Se não existir, assume '0'.
            var flagDinheiro = ValorTipoPreco[3] || '0'; 

            // Cria um novo elemento <option>
            var novaOpcao = document.createElement('option');
            novaOpcao.value = valorTabela;
            novaOpcao.textContent = nomeTabela;

            // **[MUDANÇA PRINCIPAL]** Adiciona o flag como um atributo data-*
            novaOpcao.setAttribute('data-flagdinheiro', flagDinheiro);

            // Adiciona a nova opção ao select
            tipoprecoSelect.appendChild(novaOpcao);
            
            console.log(nomeTabela + ' - ' + valorTabela + ' (Flag: ' + flagDinheiro + ')');
            tabelaCount++;
        }
    }
    
    // Adiciona o evento onchange para atualizar os campos quando o usuário selecionar uma opção
    tipoprecoSelect.onchange = function() {
        // Pega a opção atualmente selecionada
        var selectedOption = this.options[this.selectedIndex];
        
        // Atualiza o campo de valor do produto
        document.getElementById("valor").value = selectedOption.value;
        
        // Atualiza o campo oculto com o valor do flag de dinheiro
        flagDinheiroInput.value = selectedOption.getAttribute('data-flagdinheiro');
        
        console.log('Tabela selecionada. Flag de dinheiro definido para: ' + flagDinheiroInput.value);
    };

    // --- FIM DAS MODIFICAÇÕES ---

    // Define os valores iniciais (para a primeira opção da lista)
    if (tabelaCount > 0) {
        tipoprecoSelect.dispatchEvent(new Event('change')); // Simula um evento de mudança para carregar os valores iniciais
    }

    // Lógica para mostrar/esconder e habilitar/desabilitar o select
    if (tabelaCount === 0) {
        document.getElementById("valor").value = preco; // Usa o preço padrão se não houver tabelas
        document.getElementById("tabelatipopreco").style.display = 'none';
        tipoprecoSelect.disabled = true;
    } else if (tabelaCount === 1) {
        document.getElementById("tabelatipopreco").style.display = 'block';
        tipoprecoSelect.disabled = true; // Se só tem uma opção, não precisa deixar o usuário mudar
    } else {
        document.getElementById("tabelatipopreco").style.display = 'block';
        tipoprecoSelect.disabled = false;
    }

    carregarComEstoque();
    carregarestoque(1);
    // GetValorMontagem();
}


    

    function CarregaValorProduto() {
      document.getElementById("valor").value = document.getElementById("tipopreco").value;
    }

    function addOption(valor, sitem) {
      var option = new Option(valor, sitem);
      var select = document.getElementById("parc");
      select.add(option);

    }

    function AlimentaNrParcelas() {
      var Parcela = document.getElementById("formatipo").value;
      var DadosParc = Parcela.split("|");

      document.getElementById("parc").value = DadosParc[2];
      document.getElementById("nrmaxparc").value = DadosParc[2];


    }


    function AddItemCard(desc) {
      var desct = document.getElementById("carddesc");
      desct.value = desc;
      desct.disabled = 1;

    }



    function ValidaDescCustomizado() {
      if (document.getElementById("flag").value == "1") {
        if (document.getElementById("descust").value == document.getElementById("descricao").value) {
          alert('Produto Customizado informe uma nova descricao!');
          document.getElementById("descricao").focus();
        }
      }
    }

    function ValidaCadCliente() {
      var cpfcnpj = document.getElementById("cnpj").value;
      var nome = document.getElementById("nome").value;
      var bairro = document.getElementById("bairro").value;
      var cidade = document.getElementById("cidade").value;
      var fone = document.getElementById("fone").value;
      var logradouro = document.getElementById("logradouro").value;
      var numero = document.getElementById("numero").value;
      var cep = document.getElementById("cep").value;
      var uf = document.getElementById("uf").value;
      var celular = document.getElementById("celular").value;
      var roteiro = document.getElementById("roteiro").value;
      var email = document.getElementById("email").value;
      var razao = document.getElementById("razao").value;
      var dtnasc = document.getElementById("dataNasc").value;
      var instagram = document.getElementById("instagram").value;
      var complemento = document.getElementById("complemento").value; 
     // var RG = document.getElementById("RG").value; 
      instagram = instagram.replace(/[^\w\s]/gi, ''); 
      var ok = true;

      //if (trim(cpfcnpj) == ""){ alert('informe o cnpj ou cpf!'); ok = false; }   
      if (trim(nome) == "") { alert('informe o nome!'); ok = false; }
      if (trim(cpfcnpj) == "") { alert('informe o cpf ou cnpj!'); ok = false; }
      if (trim(bairro) == "") { alert('informe o bairro!'); ok = false; }
      if (trim(cidade) == "") { alert('informe o cidade!'); ok = false; }
      if (trim(fone) == "") { alert('informe o fone!'); ok = false; }
      if (trim(celular) == "") { alert('informe o celular!'); ok = false; }
      if (trim(fone) == trim(celular)) { alert('Informe um fone diferente do celular!'); ok = false; }
      if (trim(logradouro) == "") { alert('informe o logradouro!'); ok = false; }
      if (trim(email) == "") { alert('informe o email!'); ok = false; }
      if (trim(cep) == "") { alert('informe o cep!'); ok = false; }
      if (trim(numero) == "") { alert('informe o numero!'); ok = false; }
      //if (trim(dtnasc) == "") { alert('informe data nascimento!'); ok = false; }
      //if (trim(instagram) == "") { alert('informe o instagram!'); ok = false; }
      if (trim(razao) == "") { razao = nome; }


      if (ok) {
        redirecionar('cadastrarCliente.php?cpfcnpj=' + cpfcnpj + '&nome=' + nome + '&bairro=' + bairro + '&cidade=' + cidade + '&fone=' + fone + '&logradouro=' + logradouro + '&numero=' + numero + '&cep=' + cep + '&uf=' + uf + '&celular=' + celular + '&roteiro=' + roteiro + '&email=' + email + '&razao=' + razao + '&dtnasc='+dtnasc+'&instagram='+instagram+'&complemento='+complemento+'&RG='+RG);
      }
    }



    function redirecionar(url) {
      window.location.href = url;
    }

    function SolicitarCafe() {
      var obs = document.getElementById("obs").value;
      redirecionar('solicitacafe.php?obs=' + obs);

    }


    function menuprinc() { redirecionar('welcome.php'); }

    function ConfirmaCliente() {
      var valor = document.getElementById("obscliente").value;
      //alert('Alerta :' + valor);
      redirecionar('welcome.php');
    }

    function sairCliente() {
      redirecionar('sairCliente.php');
    }

    function ExebirImagem(Codigo, Produto) {
      //alert(Codigo);

      enviar('FotoProduto.php?Codigo=' + Codigo + '&Produto=' + Produto, 'GET', 'foto', 'welcome.php#Fotoprod');
      //$('#exampleModalCenter').modal('show');

    }

    function ExebirImagemVenda(Codigo, Produto) {
      //alert(Codigo);
       
      enviar('FotoProduto.php?Codigo=' + Codigo + '&Produto=' + Produto, 'GET', 'fotovenda', 'welcome.php#FotoprodVenda');
      //$('#exampleModalCenter').modal('show');

    }


    function ConsultarProduto() {
      var valor = document.getElementById("edtvalor").value;
      var tipo = document.getElementById("tipo").value;
      var ok = true;

      if (valor.length < 3 && tipo == 2) {
        alert('Informe o pelo menos 3 caracteres');
        ok = false;
      }

      if (ok) {
        enviar('ConsultaProduto.php?valor=' + valor + '&tipo=' + tipo, 'GET', 'resprod', 'welcome.php#resultprod');
      }
      else {
        redirecionar('welcome.php#consproduto');
      }

    }

    function ConsultaCardapio() {
      var cardapio = document.getElementById("edtcardapio").value;
      enviar('ConsultarCardapio.php?cardapio=' + cardapio, 'GET', 'cardapiores', 'welcome.php#resultCard');
    }

    function RemoveItem(index) {
      redirecionar('itemorcamento.php?index=' + index);

    }


    function RemoveItemCopa(desc) {
      enviar('itensCopa.php?cardapio=' + desc, 'GET', 'copadados', 'welcome.php#copaFecha');

    }

    function Chamapromocao() {

      enviar('promocao.php', 'GET', 'promoprod', 'welcome.php#promocao');

    }
    function Print(Codigo) {
      enviar('print.php?codigo=' + Codigo, 'GET', 'print', 'welcome.php#ItensOrcCons');
    }

    function ChamaDadosFecha(nome) {

      var valor = document.getElementById("totalgeral").value;
      var TotalBruto = document.getElementById("totalOrc");
      var valorPag = document.getElementById("valorPag");

      valorPag.value = valor;


      //CalculaDesc(valor);
      TotalBruto.value = float2moeda(valor);
      //FormataValor(document.getElementById("totalgeral"),28,event,2,'.',',');
      //TotalBruto.value = moeda(valor,2,',','.');;
      if (valor == 0) {
        alert('sem registro no orcamento!');
        redirecionar('welcome.php');
        exit;
      }

      redirecionar('welcome.php#OrcFecha');
    }

    function ClientesVencidos() {
      enviar('ClientesVencidos.php', 'GET', 'VencidosItem', 'welcome.php#Vencidos');
    }


    function CadastrarArquiteto() {
      var doc = document.getElementById("documento").value;
      var nomeArq = document.getElementById("nomeArq").value;
      var foneArq = document.getElementById("foneArq").value;
      var emailArq = document.getElementById("emailArq").value;
      var ok = true;


      if (trim(nomeArq) == "") { ok = false; }
      if (trim(foneArq) == "") { ok = false; }
      if (ok) {
        redirecionar('CadArquiteto.php?doc=' + doc + '&nomeArq=' + nomeArq + '&foneArq=' + foneArq + '&emailArq=' + emailArq);

      }
    }
  </script>
</head>

<body class="interna">

  <div data-role="page" id="welcome">

    <div data-role="header">

      <h1><img src="unique.png" alt="Unique Sistemas" width="95" height="101" titlte="Unique Sistemas" /></h1>



    </div>

  <div data-role="content">
  <div class="menu-grid"><a href="#"
       data-role="button"
      data-icon="shop"
       onClick="redrecOramento();">
      Pedido
    </a>

    <?php if ($_SESSION["idcliente"] == ""): ?>
    <a href="#cadcliente"
       data-role="button"
      data-icon="user">
      Procurar Cliente
    </a>
    <?php endif; ?>

    <a href="#consproduto"
       data-role="button"
       data-icon="search">
      Consultar Produto
    </a>

    <a href="#promocao"
       data-role="button"
       data-icon="star"
       onClick="Chamapromocao();">
      Promoção
    </a>

    <a href="#"
       data-role="button"
      data-icon="grid">
      Relatório
    </a>


    <?php if ($_SESSION["idcliente"] != ""): ?>
    <a href="#"
       data-role="button"
       data-icon="power"
       onClick="sairCliente();">
      Sair de <?= strtoupper($_SESSION["nomecliente"]) ?>
    </a>
    <?php endif; ?>

    <a href="#"
       data-role="button"
       data-icon="back"
       onClick="redirecionar('logout.php');">
      Trocar Usuário
    </a>

  </div>
</div>

    <div class="sign">Unique Sistemas</div>

  </div>

  <div data-role="page" id="orcamento">

    <div data-role="header">
      <h5>Pedido:&nbsp;&nbsp;&nbsp;
        <?php echo strtoupper($_SESSION["nomecliente"]); ?>
      </h5>
      <h5> <a href="#welcome" class="ui-btn-left ui-btn-corner-all ui-btn ui-icon-home ui-btn-icon-notext ui-shadow"
          title=" Home " data-form="ui-icon" data-role="button" role="button"> Home </a> </h5>



    </div>

    <div data-role="content" class="ui-body ui-body-a ui-corner-all">

      <div id="dadosorc">
        <?php
        $valor = 0.00;
        // print_r($_SESSION["itens"]);
        // exit;
        
        foreach ($_SESSION["itens"] as $v1) {
          $i = 0;
          foreach ($v1 as $v2) {
            if ($i == 5) {
              $valorTotal = ($valorTotal + $v2);
            }

            // if ($i == 12) {
            //   if ($sIdsub == '') {
            //     $sIdsub  = $v2;
            //   }
            //   else { $sIdsub  .= ','.$v2; }
        

            // }
        

            $i++;
          }
        }
      
      
      if (isset($_SESSION["itens"]) && is_array($_SESSION["itens"])) {
          $totalitens = count($_SESSION["itens"]);
      } else {
          $totalitens = 0; // ou alguma outra lógica caso não haja itens
      }


        print "<div class='caixa'> ";
        print "<div class='wrap'>";
        print "<header> ";
        print "<h1> ";
        print "Resumo do Pedido";

        print "</h1> ";
        // print "<p>Role para lado para visualizar outras colunas</p>";
        print "</header> ";

        print "<div class='table-responsive'>";
        print "<table class='table table-striped table-bordered table-hover'>";

        print "<thead>
		    <tr>
		      <td>Total</td>  
		      <td>Vendedor</td>  
		      <td>Qtde Itens</th>  
		    </tr>
		  </thead>";

        print "  <tbody>
		  <tr>";
        print "	  <td>" . number_format($valorTotal, 2, ',', '.') . "</td>
		      <td style='white-space: initial; padding: 5px;'>" . $_SESSION["vendedor"] . "</td>";
        print "	  <td align='center'>$totalitens</td>
		  </tr>";

        //   print	"<tfoot>
        //   <tr>
        //     <td colspan='5'>&nbsp;</td>
        //   </tr>
        // </tfoot>";
        

        print "  </tbody>
		</table>";


        print "<hr>";


        print "<table class='table table-striped table-bordered table-hover'>
		  <thead>
		    <tr>
		      <td>Codigo</td>  
		      <td>Descri&ccedil;&atilde;o</td>  
		      <td>Qtde</td>  
  		    <td>Vl. Tot.</th> 
          <td>Empresa</th>   
          <td>Estoque</th>   
  		    <td>Excluir</th>  
          
		    </tr>
		  </thead>
		  
		  <tbody>";
        $list = "";
        $j = 2;
        // foreach ($_SESSION["itens"] as $v1) {
        //   $i = 0;
        
        //   // if ($j % 2) {
        //   //    $trclass = "style='background-color:#ECECDB;'";
        //   //    //$tema = "class='ui-bar ui-bar-c'";
        //   // } else	{
        //   //    $trclass = "style='background-color:#FFFFFF;'";
        //   //    //$tema = "class='ui-bar ui-bar-d'";
        //   // }
        //   // $j++;
        //   print "<tr> ";
        //   foreach ($v1 as $v2) {
        
        //     if ($i == 0) {
        //       $codigo = $v2;
        //       //echo "<div class='ui-block-a'>$v2</div>";
        //       print "<td>$v2</td>";
        //     }
        //     if ($i == 1) {
        //       $desc = $v2;
        //       //echo "<div class='ui-block-b'>$v2</div>";
        //       print "<td  style='white-space: initial; padding: 5px;'>$v2</td>";
        //     }
        //     if ($i == 2) {
        //       $qtde = $v2;
        //       //			echo "<div class='ui-block-c'>$v2</div>"; 
        //       print "<td>$v2</td>";
        //     }
        //     if ($i == 3) {
        
        //       $tabela = $v2;
        //     }
        
        //     if ($i == 4) {
        
        //       $fator = $v2;
        //     }
        //     if ($i == 5) {
        //       $valor = $v2;
        //       // echo "<div class='ui-block-d'>$v2</div>";
        //       print "<td align='center'>" . number_format($v2, 2, ',', '.') . "</td>";
        //     }
        
        //     if ($i == 6) {
        //       $custom = $v2;
        //     }
        
        //     if ($i == 8) {
        //       $empresas = $v2;
        //       print "<td style='white-space: initial; padding: 5px;'>$empresas</td>";
        //     }
        
        //     if ($i == 10) {
        //       $desclote = $v2;
        //       print "<td style='white-space: initial; padding: 5px;'>$desclote</td>";
        //     }
        
        //     if ($i == 11) {
        //       $index = $v2;
        
        //     }
        
        //     //	 echo $v2." ; ";
        //     //	 if ($i == 5){ echo "<br>";}
        //     $i++;
        //   }
        
        //   //print"<a href='#orcamento' data-role='button' data-icon='delete' data-iconpos='notext'></a>";
        //   echo "<td align='center'><img src='delete.png' onClick=\"RemoveItem('" . $index . "')\" ></td>";
        
        //   print "</tr> ";
        //   //$list .= $codigo."|".$desc."|".$qtde."|".$tabela."|".$fator."|".$valor."|".$custom."".chr(13);
        // }
        // print_r($_SESSION["itens"] );
        // exit;
        
        // foreach ($_SESSION["itens"] as $arrayExterno) {
        
        foreach ($_SESSION["itens"] as $valor) {
          print "<tr> ";

          if ($valor['flagfoto'] > 0) {
            print "<td><button type='button' class='btn btn-success btn-sm' style='background-color: green; color: white;'  onClick=\"ExebirImagemVenda('" . $valor['codigo'] . "','" . $valor['descricao'] . "')\" >" . $valor['codigo'] . "</button></td>";
          } else {
            print "<td><button type='button class='btn btn-success btn-sm' style='background-color: red; color: white;'>" . $valor['codigo'] . "</button></td>";
          }

          //print "<td>" . $valor['codigo'] . "</td>";
          print "<td  style='white-space: initial; padding: 5px;'>" . $valor['descricao'] . "</td>";
          print "<td>" . $valor['qtde'] . "</td>";
          print "<td align='center'>" . number_format($valor['valor'], 2, ',', '.') . "</td>";
          print "<td style='white-space: initial; padding: 5px;'>" . $valor['nomeEmpresa'] . "</td>";
          print "<td style='white-space: initial; padding: 5px;'>" . $valor['DescLote'] . "</td>";
          $index = $valor['Index'];
          echo "<td align='center'><img src='delete.png' onClick=\"RemoveItem('" . $index . "')\" ></td>";
          print "</tr> ";
        }

        //}
        
        print " </tbody></table>";

        print "</tbody></table></div></div>";

        print " </div>";

        print "<hr>";

        print "<input type='hidden' name='totalgeral' id='totalgeral' value='" . $valorTotal . "' />";
        print "<input type='hidden' name='allsubgrupo' id='allsubgrupo' value='" . $sIdsub . "' />";

        ?>


      </div>
      <?php

      if ($_SESSION["idcliente"] != "") {

        print "<a href='#OrcFecha' data-role='button' data-icon='check' onClick='ChamaDadosFecha();' data-theme='a' >Fechar Pedido</a>";

      } else {
        print "<a href='#cadcliente' data-role='button' data-icon='check' data-theme='a'>Informar Cliente</a>";
        print "<a href='#' data-theme='e' data-role='button' data-icon='back' onClick='sairCliente();'>Cancelar Pedido</a>";
      }


      ?>


    </div>


  </div>




  <div data-role="page" id="OrcFecha">
    <div data-role="header">

      <h5>Concluir Pedido&nbsp;</h5>
      <h5><a href="#welcome" class="ui-btn-left ui-btn-corner-all ui-btn ui-icon-home ui-btn-icon-notext ui-shadow"
          title=" Home " data-form="ui-icon" data-role="button" role="button"> Home </a> </h5>
    </div>
    <div data-role="content" id="FechaOrc" class="ui-body ui-body-a ui-corner-all">

      <?php

      $Total = 0;
      $TotalMontagem = 0;  
      // foreach ($_SESSION["itens"] as $v1) {
      //   $i = 0;
      //   foreach ($v1 as $v2) {
      //     if ($i == 5) {
      //       $Total = ($Total + $v2);
      //     }

      //     $i++;
      //   }
      // }


      foreach ($_SESSION["itens"] as $valor) {   

        $Total = ($Total + $valor['valor']);
        $TotalMontagem = ($TotalMontagem + $valor['ValorMontagem']); 
      }




      /* $cont2 = 0;
      $arquiteto = array();
      $optArq = "";
      
      $arquiteto = json_decode(file_get_contents($caminho."GetArquiteto/0"),true);
      
      $count = count($arquiteto['result'][0]);
      for ($i = 0; $i < $count; $i++) {
      
      $optArq .="<option value='".$arquiteto['result'][0][$i]['IDPESSOA']."'>".$arquiteto['result'][0][$i]['RAZAOSOCIAL']."</option>"; 
      
      }
      */

      ?>

      <div data-role="fieldcontain">
        <label for="txtnome"><b>Nome Cliente:</b></label>
        <input type="text" name="txtnome" id="txtnome" value="<?php echo strtoupper($_SESSION["nomecliente"]); ?>" />
      </div>

      <div data-role="fieldcontain" style="display:none;">
        <label for="textContato"><b>Contato:</b></label>
        <input type="text" name="textContato" id="textContato" value="" />
      </div>

      <div data-role="fieldcontain"  style="display:none;">
        <label for="textFone"><b>Fone Contato:</b></label>
        <input type="text" name="textFone" id="textFone" onKeyPress="Mascara(this);" maxlength="13" value="" />
      </div>

      <div data-role="fieldcontain">
        <label for="tipoentrega" class="select"><b>Tipo de Entrega:</b></label>
        <select name="tipoentrega" id="tipoentrega" >
        <option value="-1">Selecione Tipo Entrega</option>  
        <option value="2">CLIENTE (RETIRA)</option>
        <option value="1" >EMPRESA</option>
        </select>
      </div>

      <div data-role="fieldcontain"  style="display:none;">
                 <label for="arquiteto" class="select"><b>Arquiteto  / Digital Influencer:</b></label>
                 <select name="arquiteto" id="arquiteto">
                 <option value="null" selected >Selecione Arquiteto  / Influencer</option>
          
          <?php
          // $ArqOpt = array();
          // $ArqOpt = json_decode(file_get_contents($caminho . "GetArquiteto/0"), true);

          // $count = count($ArqOpt['result'][0]);
          // for ($i = 0; $i < $count; $i++) {

          //   $optArq .= "<option value='" . $ArqOpt['result'][0][$i]['IDPESSOA'] . "'>" . $ArqOpt['result'][0][$i]['NOMEFANTASIA'] . "</option>";
          // }
          // echo $optArq;

          ?>

                 </select>
      </div> 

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
          <option value="17">INSTAGRAM</option>
		  <option value="18">FACEBOOK</option>
		  <option value="19">FEIRA</option>
        </select>
      </div>


      <div data-role="fieldcontain">
        <label for="totalOrc"><b>Total Bruto:</b></label>
        <input type="text" name="totalOrc" id="totalOrc" value="<?php echo number_format($Total, 2, ',', '.'); ?>"
          disabled />
      </div>

      <div data-role="fieldcontain">
        <label for="descPerc"><b>Desconto (%):</b></label>
        <input type="number" name="descPerc" id="descPerc" value="0"
          onBlur="CalculaDescPerc(<?php echo $_SESSION["percDescUser"]; ?>);" />
      </div>


      <div data-role="fieldcontain">
        <label for="desconto"><b>Desconto (R$):</b></label>
        <input type="number" name="desconto" id="desconto" value="0" onBlur="CalculaDesc(0);"  />
      </div>


      <div data-role="fieldcontain">
        <label for="percfrete"><b>Frete (%):</b></label>
        <input type="number" name="percfrete" id="percfrete" value="0" onBlur="RecalcularTotalLiquido('percentual');" />
      </div>


      <div data-role="fieldcontain">
        <label for="vlfrete"><b>Frete (R$):</b></label>
        <input type="number" name="vlfrete" id="vlfrete" value="0" onBlur="RecalcularTotalLiquido('valor');" />
      </div>

      <div data-role="fieldcontain" style="display:none;">
        <label for="vlrMontagem"><b>Montagem à Pagar(R$):</b></label>
        <input type="text" name="vlrMontagem" id="vlrMontagem" value="<?php echo number_format($TotalMontagem, 2, ',', '.');  ?>"  readOnly />
      </div>

      <div data-role="fieldcontain" style="display:none;">
        <label for="dtpreventrega"><b>Prev Entrega:</b></label>
        <input type="date" name="dtpreventrega" id="dtpreventrega" value="" onchange="VerificaDisponibilidade()"/>
      </div>

     <input type="hidden" name="diasmim" id="diasmim" value="" />
     <input type="hidden" name="diasmax" id="diasmax" value="" />
     <input type="hidden" name="diassemanas" id="diassemanas" value="" />
     <input type="hidden" name="capacidadeentrega" id="capacidadeentrega" value="" />


      <div data-role="fieldcontain">
        <label for="totalLiqOrc"><b>Total Liquido:</b></label>
        <input type="text" name="totalLiqOrc" id="totalLiqOrc" value="<?php echo number_format($Total, 2, ',', '.'); ?>"
        readOnly />
      </div>

      <div id="pagamentos-container">
              <div data-role="fieldcontain">
                  <label for="formatipo"><b>Tipo Pagamento:</b></label>
                  <select name="formatipo" id="formatipo"  class="custom-input">
                      <option value="-1" selected>Selecione Pagamento</option>
                      <?php
                        // Mantido o PHP original para popular as formas de pagamento
                        $FormaPag = json_decode(file_get_contents($caminho . "GetTabelaFormaPagamento/" . $_SESSION["idcliente"]), true);
                        if (isset($FormaPag['result']) && is_array($FormaPag['result'][0])) {
                            foreach ($FormaPag['result'][0] as $forma) {
                                echo "<option value='" . $forma['ID'] . "|" . $forma['NRPARCELAS'] . "'>" . $forma['DESCFORMA'] . "</option>";
                            }
                        } else {
                            echo "<option value='-1'>Nenhuma forma de pagamento encontrada</option>";
                        }
                      ?>
                  </select>
              </div>

              <div data-role="fieldcontain">
                  <label for="valorPag"><b>Valor:</b></label>
                  <input type="number" name="valorPag" id="valorPag" class="custom-input" step="0.01" onchange="calcularRestante();" />
              </div>

              <div data-role="fieldcontain">
                  <label for="parc"><b>Parcela:</b></label>
                  <input type="number" name="parc" id="parc" class="custom-input" value="1" />
              </div>

              <button type="button" onclick="adicionarPagamento();" style="background-color: #F7991E; color: black;" class="custom-button ui-btn ui-shadow ui-corner-all">Adicionar Pagamento</button>

          
              <table id="listaPagamentos" class="custom-table">
                  <thead>
                      <tr>
                          <th class="custom-th">Tipo</th>
                          <th class="custom-th">Valor</th>
                          <th class="custom-th">Parc.</th>
                          <th class="custom-th">Ação</th>
                      </tr>
                  </thead>
                  <tbody>
                      </tbody>
              </table>
          
              <div data-role="fieldcontain">
                  <label for="valorRestante"><b>Valor Restante:</b></label>
                  <input type="text" name="valorRestante" id="valorRestante" class="custom-input" value="" readonly />
              </div>

              <input name="nrmaxparc" id="nrmaxparc" type="hidden" value="">
      </div>
      <div data-role="fieldcontain" style="display: none;">
        <label for="dtvencimento" class="select"><b>Data Vencimento:</b></label>
        <input data-role="date" type="date" name="dtvencimento" id="dtvencimento" value="" />
      </div>

      <div data-role="fieldcontain">
        <label for="ObsOrc"><b>Observa&ccedil;&atilde;o:</b></label>
        <textarea cols="40" rows="10" name="ObsOrc" id="ObsOrc"></textarea>
      </div>

      <a href="#" data-theme="e" data-role="button" onClick="FecharOrcamento();">Concluir</a>

    </div>


  </div>


  <div data-role="page" id="OrcReusult">
    <div data-role="header">
      <h5> <a href="#MenuVenda" class="ui-btn-left ui-btn-corner-all ui-btn ui-icon-home ui-btn-icon-notext ui-shadow"
          title=" Home " data-form="ui-icon" data-role="button" role="button"> Home </a>

        <div class="ui-grid-c">
          <div class="ui-block-a"><br><br>Concluir Pedido</div>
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
        <div class="ui-block-a"><br><br>Solicitar Copa&nbsp;&nbsp;&nbsp;
          <?php echo strtoupper($_SESSION["nomecliente"]); ?>
        </div>
        <div class="ui-block-b"><br><br>Operador:
          <?php echo $_SESSION["usu_login"]; ?>
        </div>
        <div class="ui-block-c">&nbsp;&nbsp;</div>
        <div class="ui-block-d"><br><br><a href="#welcome"> <img src="home.png"
              title="Voltar para o menu principal" /></a></div>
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

      <h5>Promo&ccedil;&atilde;o</h5>
      <h5> <a href="#welcome" class="ui-btn-left ui-btn-corner-all ui-btn ui-icon-home ui-btn-icon-notext ui-shadow"
          title=" Home " data-form="ui-icon" data-role="button" role="button"> Home </a>
      </h5>


    </div>

    <div data-role="content" id="promoprod" class="ui-body ui-body-a ui-corner-all">

    </div>

  </div>


  <div data-role="page" id="copa">

    <div data-role="header">

      <h5> <a href="#welcome" class="ui-btn-left ui-btn-corner-all ui-btn ui-icon-home ui-btn-icon-notext ui-shadow"
          title=" Home " data-form="ui-icon" data-role="button" role="button"> Home </a>
      </h5>

      <div class="ui-grid-c">
        <div class="ui-block-a"><br><br>Consultar Cardapio;</div>



      </div>


    </div>

    <div data-role="content">

      <div data-role="fieldcontain">
        <label for="edtcardapio"><b>Cardapio:</b></label>
        <input type="text" name="edtcardapio" id="edtcardapio" value="" />
        <a href="#resultCard" data-role="button" data-icon="search" data-theme="a"
          onClick="ConsultaCardapio();">Buscar</a>
      </div>

    </div>

  </div>


  <div data-role="page" id="consproduto">

    <div data-role="header">
      <h5>Consultar Produto</h5>

      <h5> <a href="#welcome" class="ui-btn-left ui-btn-corner-all ui-btn ui-icon-home ui-btn-icon-notext ui-shadow"
          title=" Home " data-form="ui-icon" data-role="button" role="button"> Home </a>

    </div>

    <div data-role="content" class="ui-body ui-body-a ui-corner-all"> <div data-role="fieldcontain">
        <label for="tipo"><b>Filtro :</b></label>
        <select name="tipo" id="tipo" data-role="slider">
          <option value="1" selected >Codigo</option>
          <option value="2">Prod./Gtin/Ref.</option>
        </select>
      </div>



      <div data-role="fieldcontain">
        <label for="edtvalor"><b>C&oacute;digo ou Descri&ccedil;&atilde;o:</b></label>
        <input type="text" name="edtvalor" id="edtvalor" value="" />

      </div>
      <a href="#resultprod" data-role="button" data-icon="search" data-theme="a"
        onClick="ConsultarProduto();">Buscar</a>


    </div>


  </div>


  <div data-role="page" id="Fotoprod">

    <div data-role="header">
      <h5>Imagem do Produto</h5>
      <h5> <a href="#resultprod" class="ui-btn-left ui-btn-corner-all ui-btn ui-icon-back ui-btn-icon-notext ui-shadow"
          title=" voltar " data-form="ui-icon" data-role="button" role="button"> Voltar </a>


    </div>

    <div data-role="content" id="foto" class="ui-body ui-body-a ui-corner-all">

    </div>


  </div>


<div data-role="page" id="FotoprodVenda">

<div data-role="header">
  <h5>Imagem do Produto Vendidos</h5>
  <h5> <a href="#orcamento" class="ui-btn-left ui-btn-corner-all ui-btn ui-icon-back ui-btn-icon-notext ui-shadow"
      title=" voltar " data-form="ui-icon" data-role="button" role="button"> Voltar </a>


</div>

<div data-role="content" id="fotovenda" class="ui-body ui-body-a ui-corner-all">

</div>


</div>


  <div data-role="page" id="resultprod">

    <div data-role="header">
      <h5>Resultado da Consulta</h5>
      <h5> <a href="#consproduto" class="ui-btn-left ui-btn-corner-all ui-btn ui-icon-back ui-btn-icon-notext ui-shadow"
          title=" voltar " data-form="ui-icon" data-role="button" role="button"> Voltar </a>


    </div>

    <div data-role="content" id="resprod" class="ui-body ui-body-a ui-corner-all">

    </div>



    </div>


  <div data-role="page" id="resultCard">

    <div data-role="header">

      <h5> <a href="#welcome" class="ui-btn-left ui-btn-corner-all ui-btn ui-icon-back ui-btn-icon-notext ui-shadow"
          title=" voltar " data-form="ui-icon" data-role="button" role="button"> Voltar </a>
        <div class="ui-grid-c">
          <div class="ui-block-a"><br><br>Resultado da Consulta</div>
        </div>

    </div>

    <div data-role="content" id="cardapiores">



    </div>

  </div>



  <div data-role="page" id="itemvenda">

    <div data-role="header">
      <h5> <a href="#resultprod" class="ui-btn-left ui-btn-corner-all ui-btn ui-icon-back ui-btn-icon-notext ui-shadow"
          title=" voltar " data-form="ui-icon" data-role="button" role="button"> Voltar </a>

        <div class="ui-grid-c">
          <div class="ui-block-a"><br><br>Adicionando item</div>
        </div>
    </div>

    <div data-role="content" id="itemadd" class="ui-body ui-body-a ui-corner-all">

      <div data-role="fieldcontain">
        <label for="codigo"><b>C&oacute;digo:</b></label>
        <input type="text" name="codigo" id="codigo" value="" readonly />
      </div>

      <div data-role="fieldcontain">
        <label for="descricao"><b>Descri&ccedil;&atilde;o:</b></label>
        <input type="text" name="descricao" id="descricao" value="0" onBlur="ValidaDescCustomizado();" />
        <input type="hidden" name="descust" id="descust" value="0" />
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
          <input type="number" name="fator" id="fator" value="" onBlur="Calculaustomizado();" />
        </div>
      </div>


      <div data-role="fieldcontain" style="display:block" id="tabelatipopreco">
        <label for="tipopreco" class="select"><b>Tabela:</b></label>
        <select name="tipopreco" id="tipopreco" disabled=true onChange="CarregaValorProduto();">

        </select>
      </div>


      <div data-role="fieldcontain">
        <label for="valor"><b>Valor:</b></label>
        <input type="number" name="valor" id="valor" value="" />
        <input type="hidden" name="flag" id="flag" value="" />
        <input type="hidden" name="qtdEmb" id="qtdEmb" value="" />
        <input type="hidden" name="idsubgrupos" id="idsubgrupos" value="" />
        <input type="hidden" name="flagfoto" id="flagfoto" value="" />
        <input type="hidden" name="flagtabdinheiro" id="flagtabdinheiro" value="" />
      </div>
    
      <div data-role="fieldcontain">
        <label for="idempresaprod" class="select"><b>Empresa:</b></label>
        <select name="idempresaprod" id="idempresaprod" onBlur="carregarestoque(0);">
          <option value="-1" selected>Selecione Empresa</option>
        

          <?php
          // $Empresaitem = array();
          // $Empresaitem = json_decode(file_get_contents($caminho . "GetTabelaEmpresaComEstoque"), true);
          
          // $count = count($Empresaitem['result'][0]);
          // for ($i = 0; $i < $count; $i++) {
          
          //   $optEmpresaprod .= "<option value='" . $Empresaitem['result'][0][$i]['IDPESSOA'] . "'>" . $Empresaitem['result'][0][$i]['NOMEFANTASIA'] . "</option>";
          // }
          // echo $optEmpresaprod;
          
          ?>


        </select>
      </div>

      <div data-role="fieldcontain" >
        <label for="lotesSelect" class="select"><b>Opção Estoque:</b></label>
        <select id="lotesSelect">
            <option value="-1">Selecione uma empresa primeiro</option>
      </select>
      </div>

      <div data-role="fieldcontain">
        <label for="qtdestq" id="estoqueLabel"><b>Estoque Geral:</b></label>
        <input type="number" name="qtdestq" id="qtdestq" value="0" readonly />
      </div>

      <div data-role="fieldcontain" style="display:none;">
        <label for="valorMont"><b>Valor Montagem:</b></label>
        <input type="number" name="valorMont" id="valorMont" value="" />
      </div>


    <div id="loadingIndicator" style="display: none; position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);">
       <img src="ajax-loader.gif" alt="Carregando..." />
      </div>



      

      <div data-role="controlgroup" data-type="horizontal" align="center">
        <a href="#" data-role="button" data-icon="plus" data-theme="a"
          onClick="ConfirmaItem(0);">&nbsp;&nbsp;Adicionar</a>
        <a href="#" data-role="button" data-icon="check" data-theme="b"
          onClick="ConfirmaItem(1);">&nbsp;&nbsp;Concluir</a>
      </div>



    </div>

  </div>



  <div data-role="page" id="itemcardapio">

    <div data-role="header">

      <h5> <a href="#welcome" class="ui-btn-left ui-btn-corner-all ui-btn ui-icon-back ui-btn-icon-notext ui-shadow"
          title=" voltar " data-form="ui-icon" data-role="button" role="button"> Voltar </a>
        <div class="ui-grid-c">
          <div class="ui-block-a"><br><br>Item para Copa</div>
        </div>
    </div>

    <div data-role="content" id="itemaddCard">


      <div data-role="fieldcontain">
        <label for="carddesc"><b>Descri&ccedil;&atilde;o:</b></label>
        <input type="text" name="carddesc" id="carddesc" value="" />
      </div>

      <div data-role="fieldcontain">
        <label for="qtdcard"><b>Quantidade:</b></label>
        <input type="number" name="qtdcard" id="qtdcard" value="1" />
      </div>



      <div data-role="controlgroup" data-type="horizontal" align="center">
        <a href="#copa" data-role="button" data-icon="plus" data-theme="a"
          onClick="ConfirmaItemCard(0);">&nbsp;&nbsp;Adicionar</a>
        <a href="#" data-role="button" data-icon="check" data-theme="b"
          onClick="ConfirmaItemCard(1);">&nbsp;&nbsp;Concluir</a>
      </div>



    </div>

  </div>







  <div data-role="page" id="cadclientecad">

    <div data-role="header">

      <h5> <a href="#consCliente" class="ui-btn-left ui-btn-corner-all ui-btn ui-icon-back ui-btn-icon-notext ui-shadow"
          title=" voltar " data-form="ui-icon" data-role="button" role="button"> Voltar </a>
      </h5>

      <div class="ui-grid-b">
        <div class="ui-block-a"> Detalhe do Cliente</div>
        <div class="ui-block-b"> </div>
        <div class="ui-block-c">
          <a href="#" onClick="ConfirmaCliente();" data-icon="check" data-role="button"
            data-theme="e">&nbsp;&nbsp;&nbsp;Confirma</a>
        </div>


      </div>

    </div>

    <div data-role="content" id="clientedados" class="ui-body ui-body-a ui-corner-all">

    </div>



  </div>

  <div data-role="page" id="cadcliente">

    <div data-role="header">
      <h5>Cadastro de Cliente</h5>
      <h5> <a href="#welcome" class="ui-btn-left ui-btn-corner-all ui-btn ui-icon-home ui-btn-icon-notext ui-shadow"
          title=" Home " data-form="ui-icon" data-role="button" role="button"> Home </a></h5>


    </div>

    <div data-role="content" class="ui-body ui-body-a ui-corner-all">
      <div data-role="fieldcontain">
        <label for="valorcliente"><b>Nome ou CPF/CNPJ ou Código:</b></label>
        <input type="text" name="valorcliente" id="valorcliente" required />
      </div>
      <a href="#" data-role="button" onClick="verificaCliente();">Verificar </a>


    </div>

  </div>

  <div data-role="page" id="ConsOrc">
    <div data-role="header">
      <h5>Consultar Pedido</h5>
      <h5> <a href="#welcome" class="ui-btn-left ui-btn-corner-all ui-btn ui-icon-home ui-btn-icon-notext ui-shadow"
          title=" Home " data-form="ui-icon" data-role="button" role="button"> Home </a>

    </div>

    <div data-role="content" class="ui-body ui-body-a ui-corner-all">


      <div data-role="fieldcontain">
        <label for="valorbusca"><b>Cpf ou Cnpj / Nome:</b></label>
        <input type="text" name="valorbusca" id="valorbusca" value="" />
      </div>

      <div data-role="fieldcontain">
        <label for="idemppesq" class="select"><b>Empresa:</b></label>
        <select name="idemppesq" id="idemppesq">


          <?php echo $optEmpresa; ?>

        </select>
      </div>

      <div data-role="fieldcontain">
        <label for="tipodata" class="select"><b>Per&iacute;odo:</b></label>
        <select name="tipodata" id="tipodata">
          <option value="0" selected>HOJE</option>
          <option value="1">SEMANA ATUAL</option>
          <option value="2">M&Ecirc;S ATUAL</option>
          <option value="4">GERAL</option>
        </select>
      </div>


      <a href="#" data-role="button" onClick="BuscarOrcamento();">Buscar </a>

    </div>


    <div class="sign">Unique Sistemas</div>
  </div>


  <div data-role="page" id="resConsOrc">
    <div data-role="header">

      <h5> <a href="#welcome" class="ui-btn-left ui-btn-corner-all ui-btn ui-icon-back ui-btn-icon-notext ui-shadow"
          title=" voltar " data-form="ui-icon" data-role="button" role="button"> Voltar </a>
        <div class="ui-grid-c">
          <div class="ui-block-a"><br><br>Buscar Pedido</div>

        </div>

    </div>
    <div data-role="content" id="resConsulta" class="ui-body ui-body-a ui-corner-all">

    </div>


    <div class="sign">Unique Sistemas</div>
  </div>

  <div data-role="page" id="ItensOrcCons">
    <div data-role="header">

      <h5> <a href="#resConsOrc" class="ui-btn-left ui-btn-corner-all ui-btn ui-icon-back ui-btn-icon-notext ui-shadow"
          title=" voltar " data-form="ui-icon" data-role="button" role="button"> Voltar </a>
        <div class="ui-grid-c">
          <div class="ui-block-a"><br><br>Busca Pedido</div>
        </div>

    </div>
    <div data-role="content" id="ItensView" class="ui-body ui-body-a ui-corner-all">


    </div>
    <div class="sign">Unique Sistemas</div>
  </div>


  <div data-role="page" id="consCliente">
    <div data-role="header">

      <h5> <a href="#cadcliente" class="ui-btn-left ui-btn-corner-all ui-btn ui-icon-back ui-btn-icon-notext ui-shadow"
          title=" voltar " data-form="ui-icon" data-role="button" role="button"> Voltar </a></h5>

      <p align='center'><img src="addcli.png" onClick="CadastrarNovoCliente();" /> </p>

      <h5>Cliente</h5>

    </div>
    <div data-role="content" id="consClientResult" class="ui-body ui-body-a ui-corner-all">


    </div>
    <div class="sign">Unique Sistemas</div>
  </div>


  <div data-role="page" id="ClientCad">
    <div data-role="header">

      <h5> <a href="#welcome" class="ui-btn-left ui-btn-corner-all ui-btn ui-icon-back ui-btn-icon-notext ui-shadow"
          title=" voltar " data-form="ui-icon" data-role="button" role="button"> Voltar </a>
        <div class="ui-grid-c">
          <div class="ui-block-a"><br>Cadastro de Cliente</div>
        </div>

    </div>
    <div data-role="content" id="DadosCli" class="ui-body ui-body-a ui-corner-all">
      <div data-role="fieldcontain">
        <label for="cnpj"><b>Cpf ou Cnpj:</b></label>
        <input type="number" name="cnpj" id="cnpj" value="<?php echo $_SESSION["ClienteDados"]["CNPJ"]; ?>"   oninput="limitarTamanho(this, 14)" required />
      </div>

      <input type="hidden" id="disableFlag" value="<?php echo $_SESSION["ClienteDados"]["FLAGCPF"]; ?>" />

      <div data-role="fieldcontain">
        <label for="nome"><b>Nome ou Fantasia:</b></label>
        <input type="text" name="nome" id="nome"
          value="<?php echo strtoupper(clearId($_SESSION["ClienteDados"]["NOME"])); ?>" maxlength = "100" required />
      </div>

      <div data-role="fieldcontain">
        <label for="razao"><b>Raz&atilde;o Social:</b></label>
        <input type="text" name="razao" id="razao"
          value="<?php echo strtoupper(clearId($_SESSION["ClienteDados"]["RAZAO"])); ?>"  maxlength = "100" required />
      </div>


      <div data-role="fieldcontain">
        <label for="cep"><b>Cep:</b></label>
        <input type="number" name="cep" id="cep" value="<?php echo $_SESSION["ClienteDados"]["CEP"]; ?>"  oninput="limitarTamanho(this, 8)"
          onBlur="getEndereco()" />
      </div>

      <div data-role="fieldcontain">
        <label for="logradouro"><b>Logradouro:</b></label>
        <input type="text" name="logradouro" id="logradouro"
          value="<?php echo strtoupper($_SESSION["ClienteDados"]["LOGRADOURO"]); ?>" required  maxlength="100" />
      </div>

      <div data-role="fieldcontain">
        <label for="numero"><b>Numero:</b></label>
        <input type="text" name="numero" id="numero"
          value="<?php echo strtoupper($_SESSION["ClienteDados"]["NUMERO"]); ?>"  maxlength = "10" required />
      </div>

      <div data-role="fieldcontain">
        <label for="complemento"><b>Complemento:</b></label>
        <input type="text" name="complemento" id="complemento"
          value="<?php echo strtoupper($_SESSION["ClienteDados"]["COMPLEMENTO"]); ?>" maxlength = "30" required  />
      </div>


      <div data-role="fieldcontain">
        <label for="bairro"><b>Bairro:</b></label>
        <input type="text" name="bairro" id="bairro"
          value="<?php echo strtoupper($_SESSION["ClienteDados"]["BAIRRO"]); ?>" maxlength = "100" required />
      </div>


      <div data-role="fieldcontain">
        <label for="cidade" class="select"><b>Cidade:</b></label>
        <input type="text" name="cidade" id="cidade"
          value="<?php echo strtoupper($_SESSION["ClienteDados"]["CIDADE"]); ?>" maxlength = "100" required />
      </div>


      <div data-role="fieldcontain">
        <label for="uf" class="select"><b>UF:</b></label>
        <select name="uf" id="uf">
          <?php 
          
          $ufs = ["PE", "PB", "PA", "PI", "PR", "SP", "CE", "AM", "AP", "BA", "DF", "ES", "GO", "MA", "MG", "MS", "MT", "RJ", "RN", "RO", "RS", "SC", "SE", "TO", "AC", "AL"];
  
          foreach ($ufs as $ufValue) {
              $selected = ($ufValue == $_SESSION["ClienteDados"]["UF"]) ? "selected" : "";
              echo "<option value=\"$ufValue\" $selected>$ufValue</option>";
          }
          

          ?>
         
        </select>
      </div>



      <div data-role="fieldcontain">
        <label for="fone"><b>Fone:</b></label>
        <input type="tel" name="fone" id="fone" onkeypress="Mascara(this);" maxlength="14"
          value="<?php echo $_SESSION["ClienteDados"]["FONE"]; ?>" required />
      </div>

      <div data-role="fieldcontain">
        <label for="celular"><b>Celular:</b></label>
        <input type="tel" name="celular" id="celular" onkeypress="Mascara(this);" maxlength="14"
          value="<?php echo $_SESSION["ClienteDados"]["CELULAR"]; ?>" />
      </div>

      <div data-role="fieldcontain">
        <label for="email"><b>Email:</b></label>
        <input type="email" name="email" id="email" value="<?php echo $_SESSION["ClienteDados"]["EMAIL"]; ?> " maxlength = "150"/>
      </div>

      <div data-role="fieldcontain" style="display: none;">
        <label for="RG"><b>RG:</b></label>
        <input type="text" name="RG" id="RG" value="<?php echo $_SESSION["ClienteDados"]["RG"]; ?> " maxlength = "30"/>
      </div>


      <div data-role="fieldcontain" style="display: none;">
        <label for="dataNasc" class="select"><b>Data Nasc.:</b></label>
        <input type="date" name="dataNasc" id="dataNasc"
          value="<?php echo $_SESSION["ClienteDados"]["DTNASC"]; ?>" required />
      </div>

      <div data-role="fieldcontain">
        <label for="instagram" class="select"><b>Instagram:</b></label>
        <input type="text" name="instagram" id="instagram"
          value="<?php echo $_SESSION["ClienteDados"]["FACEINSTAGRAM"]; ?>" maxlength = "130" required  />
      </div>

      <div data-role="fieldcontain">
        <label for="roteiro"><b>Roteiro:<br />
          </b></label>
        <textarea cols="40" rows="8" name="roteiro"
          id="roteiro"><?php echo $_SESSION["ClienteDados"]["ROTEIRO"]; ?></textarea>
      </div>

      <div data-role="fieldcontain">

        <label for="obscliente"><b>Observa&ccedil;&atilde;o do Cliente:</b></label>

        <textarea cols="40" rows="15" name="obscliente" id="obscliente"
          disabled="disabled"><?php echo $_SESSION["ClienteDados"]["OBS"]; ?></textarea>

      </div>

      <a href="#" data-role="button" data-icon="plus" onClick="ValidaCadCliente();">Gravar</a>




    </div>
    <div class="sign">Unique Sistemas</div>
  </div>


  <div data-role="page" id="VerEstoque">
    <div data-role="header">


      <div class="ui-grid-c">
        <div class="ui-block-a">&nbsp; &nbsp;Estoques</div>
        <h5> <a href="#resultprod" class="ui-btn-left ui-btn-corner-all ui-btn ui-icon-back ui-btn-icon-notext ui-shadow"
            title=" voltar " data-form="ui-icon" data-role="button" role="button"> Voltar </a>
      </div>

    </div>
    <div data-role="content" id="viewestoque">

    </div>
    <div class="sign">Unique Sistemas</div>

  </div>



  <div data-role="page" id="AcessoLoja">
    <div data-role="header">

      <h5> <a href="#welcome" class="ui-btn-left ui-btn-corner-all ui-btn ui-icon-back ui-btn-icon-notext ui-shadow"
          title=" voltar " data-form="ui-icon" data-role="button" role="button"> Voltar </a>
        <div class="ui-grid-c">
          <div class="ui-block-a"><br><br>Cadastro de Arquiteto</div>

        </div>

    </div>
    <div data-role="content" id="ContaCli">
      <div data-role="controlgroup">
        <a href="#" data-role="button" data-theme="b" onClick="ContarCliente('M');">Masculino</a>
        <a href="#" data-role="button" data-theme="e" onClick="ContarCliente('F');">Feminino</a>
      </div>
      <div id="msn"> </div>


    </div>
    <div data-role="footer">
      <h4></h4>
    </div>
  </div>





  <div data-role="page" id="Vencidos">

    <div data-role="header">

      <h5>Clientes Vencidos</h5>
      <h5> <a href="#welcome" class="ui-btn-left ui-btn-corner-all ui-btn ui-icon-home ui-btn-icon-notext ui-shadow"
          title=" Home " data-form="ui-icon" data-role="button" role="button"> Home </a>
      </h5>


    </div>

    <div data-role="content" id="VencidosItem" class="ui-body ui-body-a ui-corner-all">

    </div>

  </div>

  <script>
    var input = document.getElementById("edtvalor");
    input.addEventListener("keyup", function (event) {
      if (event.keyCode === 13) {
        event.preventDefault();
        ConsultarProduto();
      }
    });
  </script>

<script>
// Inicializa a lista de pagamentos a partir do localStorage ou como um array vazio.
let pagamentos = JSON.parse(localStorage.getItem('pagamentos')) || [];

// Garante que as funções de pagamento sejam carregadas após o DOM.
document.addEventListener('DOMContentLoaded', () => {
    console.log("18/07 - DOM carregado, inicializando funções de pagamento.");
    carregarPagamentos();
    calcularRestante();
    
    // Adiciona listener para recalcular o restante quando o total líquido mudar.
    const totalLiqOrcInput = document.getElementById('totalLiqOrc');
    if(totalLiqOrcInput) {
        // Usando um MutationObserver para detectar mudanças no valor do input, já que é `readonly`.
        const observer = new MutationObserver(function(mutations) {
            mutations.forEach(function(mutation) {
                if (mutation.type === "attributes" && mutation.attributeName === "value") {
                    console.log("18/07 - Total líquido alterado, recalculando restante.");
                    calcularRestante();
                }
            });
        });
        observer.observe(totalLiqOrcInput, { attributes: true });
    }
});

// 18/07/2025 - Função Corrigida para welcome.php
function adicionarPagamento() {
    console.log("18/07/2025 - Função adicionarPagamento chamada.");
    const formatipoSelect = document.getElementById('formatipo');
    const formatipoValue = formatipoSelect.value;
    const valorPag = document.getElementById('valorPag').value;
    const parc = document.getElementById('parc').value;
    const valorRestanteElem = document.getElementById('valorRestante');

    // Validação completa para garantir que todos os campos estão preenchidos
    if (formatipoValue === '-1' || isNaN(parseFloat(valorPag)) || valorPag === '' || parc === '') {
        alert('Por favor, preencha todos os campos do pagamento.');
        console.error("18/07/2025 - Erro de validação: campos de pagamento não preenchidos.");
        return;
    }

    // Processa o valor da forma de pagamento, que tem 3 partes
    const partesValor = formatipoValue.split('|');
    if (partesValor.length < 3) {
        alert('Erro: Formato de pagamento inválido no HTML.');
        console.error("18/07/2025 - Erro: O valor do tipo de pagamento não contém as 3 partes esperadas.", formatipoValue);
        return;
    }

    const guid = partesValor[0];
    const idTipoPagamento = partesValor[1];
    const nrMaxParcelas = partesValor[2];

    // Reconstrói o idForma no formato que o servidor espera ({GUID}|{ID})
    const idFormaCompleto = `${guid}|${idTipoPagamento}`;

    // Validação completa das parcelas
    if (parseInt(parc) > parseInt(nrMaxParcelas)) {
        alert(`O número máximo de parcelas para este tipo de pagamento é ${nrMaxParcelas}.`);
        console.error("18/07/2025 - Erro de validação: número de parcelas excedido.");
        return;
    }

    // Validação completa do valor do pagamento
    let valorRestante = parseFloat(valorRestanteElem.value.replace(/\./g, '').replace(',', '.'));
    const valorPagFloat = parseFloat(valorPag);

 if (isNaN(valorPagFloat) || valorPagFloat <= 0) {
  alert('O valor do pagamento deve ser maior que zero.');
  return;
}

    if (valorPagFloat > valorRestante + 0.01) { // Adiciona margem de erro para floats
        alert('O valor do pagamento não pode ser maior que o valor restante.');
        console.error("18/07/2025 - Erro de validação: valor do pagamento maior que o restante.");
        return;
    }

    const option = formatipoSelect.querySelector(`option[value='${formatipoValue}']`);
    if (!option) {
        alert('Erro ao adicionar pagamento: Tipo de pagamento não encontrado.');
        console.error("18/07/2025 - Erro: Opção de pagamento não encontrada no select.");
        return;
    }
    const descricaoForma = option.textContent;

    // CORREÇÃO: A chave foi alterada de 'valorPag' para 'valor'
    pagamentos.push({ idForma: idFormaCompleto, valor: valorPagFloat, parcela: parc, descricaoForma });
    console.log("18/07/2025 - Pagamento adicionado com a chave 'valor':", pagamentos[pagamentos.length - 1]);

    // Atualiza a interface e salva os dados
    salvarPagamentos();
    atualizarTabelaPagamentos();
    calcularRestante();

    // Limpa os campos do formulário para o próximo lançamento
    document.getElementById('valorPag').value = '';
    document.getElementById('parc').value = '1';
    formatipoSelect.value = '-1';
}

/**
 * Carrega e exibe os pagamentos na tabela.
 * A chave do valor foi alterada para 'pagamento.valor'.
 */
function carregarPagamentos() {
    const tbody = document.querySelector('#listaPagamentos tbody');
    if (!tbody) return;
    tbody.innerHTML = ''; // Limpa a tabela antes de recarregar
    console.log("18/07/2025 - Carregando pagamentos na tabela.");

    pagamentos.forEach((pagamento, index) => {
        const tr = document.createElement('tr');
        tr.classList.add('pagamento-row');
        tr.dataset.index = index;
        
        // CORREÇÃO: Alterada a chave de 'pagamento.valorPag' para 'pagamento.valor'
        tr.innerHTML = `
            <td class="custom-td descricao">${pagamento.descricaoForma}</td>
            <td class="custom-td valor">${pagamento.valor.toFixed(2).replace('.', ',')}</td>
            <td class="custom-td parcela">${pagamento.parcela}</td>
            <td class="custom-td idforma" style="display: none;">${pagamento.idForma}</td>
            <td class="custom-td"><button type="button" class="ui-btn ui-shadow ui-corner-all" style="background-color: #f44336; color: white; margin: 0; padding: 5px;" onclick="removerPagamento(${index});">Del</button></td>
        `;
        tbody.appendChild(tr);
    });
}

function salvarPagamentos() {
    localStorage.setItem('pagamentos', JSON.stringify(pagamentos));
    console.log("18/07 - Pagamentos salvos no localStorage.");
}

function calcularRestante() {
    let totalLiqOrcValue = document.getElementById('totalLiqOrc').value;
    totalLiqOrcValue = totalLiqOrcValue.replace(/\./g, '').replace(',', '.');
    const totalLiqOrc = parseFloat(totalLiqOrcValue) || 0;
    
    let totalPago = 0;
    // CORREÇÃO: Alterada a chave de 'p.valorPag' para 'p.valor'
    pagamentos.forEach(p => { totalPago += p.valor; });

    let valorRestante = totalLiqOrc - totalPago;
    valorRestante = Math.round(valorRestante * 100) / 100; // Arredonda para evitar erros de precisão

    console.log(`18/07/2025 - Calculando restante: Total=${totalLiqOrc}, Pago=${totalPago}, Restante=${valorRestante}`);
    document.getElementById('valorRestante').value = valorRestante.toFixed(2).replace('.', ',');
}
function atualizarTabelaPagamentos() {
    carregarPagamentos();
}

function removerPagamento(index) {
    console.log(`18/07 - Removendo pagamento no índice: ${index}`);
    pagamentos.splice(index, 1);
    salvarPagamentos();
    atualizarTabelaPagamentos();
    calcularRestante();
}

function limparPagamentos() {
    console.log("18/07 - Limpando todos os pagamentos do localStorage e da tabela.");
    pagamentos = [];
    localStorage.removeItem('pagamentos');
    atualizarTabelaPagamentos();
    const totalLiqOrcInput = document.getElementById('totalLiqOrc');
    if(totalLiqOrcInput) {
        document.getElementById('valorRestante').value = totalLiqOrcInput.value;
    }
}
</script>
</body>

</html>
