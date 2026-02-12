<?php
session_start();
	//Abilita apenas para aparecer os erros da aplicação.
	error_reporting(E_ERROR); 
	
	//Chama a função btnValidar()
//	btnValidar();
   $caminho = "http://dafontece.uniquesistemas.srv.br:9945/datasnap/rest/TDMServerM/";

	function CarregarDados($metodo,$parametro)
	{
		//Caminho do servidor de aplicação./*
//		define("servidor", "http://25.136.167.88:9421/datasnap/rest/");
		define("servidor", "http://dafontece.uniquesistemas.srv.br:9945/datasnap/rest/");		
		
		//Método que será consumido.
//		define("metodo", "TDMServerM/GetJSONProdutoDescricao/");
        define("metodo", "TDMServerM/".$metodo);

		
		//Parametros do método.
		//$parametro = '{84BDF8D5-9140-450D-9394-3D17E25FE7C7}/1';
		
		//URL que será processada.
		$url = sprintf("%s%s%s", servidor, metodo, $parametro);
        //echo $url; 
        //exit;
		//$pagina;

		try
		{
			//Faz a requisição a url montada acima.
			$pagina = httpGet($url);
		}
		catch (Exception $e)
		{
			//Sai do método e apresenta a mensagem de erro
			//para ser capturada pela função sucess do jQuery.
			die($e->getMessage());
		}
		//print_r(json2array(json_decode($pagina[0]))); 
		//Lê os dados de retorno do servidor passando para JSON.
		return json_decode($pagina[0], true);


	}
		
	function httpGet($url)
	{
		//Faz a requisição a url montada acima.
		$result = file($url);
	/*	if ($result == NULL)
			throw new Exception("sem registro!");*/
		
		return $result;
	}



    //  function removerItem($valor) {
    //     foreach($_SESSION["itens"] as $chave => $item) {
    //          	foreach ($item as $v2) {	
	// 				 if($v2==$valor){
	// 					  unset($_SESSION["itens"][$chave]);
						  
	// 				  }
	// 		}
	// 	  }
	// 	}

	// function removerItem($valor) {
	// 	foreach ($_SESSION["itens"] as $key => $item) {
	// 		if ($item['Index'] == $valor) {
	// 			unset($_SESSION["itens"][$key]);
	// 			break; // Para o loop depois de remover o item
	// 		}
	// 	}
	// 	//$_SESSION["itens"] = array_values($_SESSION["itens"]);	
	// }

	function removerItem($valor) {
		foreach ($_SESSION["itens"] as $key => $item) {
			if ($item['Index'] == $valor) {
				unset($_SESSION["itens"][$key]);
				$_SESSION["itens"] = array_values($_SESSION["itens"]); // Reindexa o array
				break; // Para o loop depois de remover o item
			}
		}
	}
	


     function removerItemCopa($valor) {
        foreach($_SESSION["copa"] as $chave => $item) {
             	foreach ($item as $v2) {	
					 if($v2==$valor){
						  unset($_SESSION["copa"][$chave]);
						  
					  }
			}
		  }
		}

function retira_acentos($texto){
    return strtr($texto, "áàãâéêíóôõúüçÁÀÃÂÉÊÍÓÔÕÚÜÇ", "aaaaeeiooouucAAAAEEIOOOUUC");
}


function limparString($a) {

 return str_replace('/', '-',strtolower(html_entity_decode(preg_replace('/&([a-zA-Z])(uml|acute|grave|circ|tilde|cedil|ring);/', '$1', htmlentities($a)))));
}

function moeda($get_valor) {
$source = array('.', ',');
$replace = array('', '.');
$valor = str_replace($source, $replace, $get_valor); //remove os pontos e substitui a virgula pelo ponto
return $valor; //retorna o valor formatado para gravar no banco
}


  function clearId($id){
     $LetraProibi = Array("/",",",".","'","\"","&","|","!","#","$","¨","*","`","´","<",">",";","=","+","§","{","}","[","]","^","~","?","%");
     $special = Array('Á','È','ô','Ç','á','è','Ò','ç','Â','Ë','ò','â','ë','Ø','Ñ','À','Ð','ø','ñ','à','ð','Õ','Å','õ','Ý','å','Í','Ö','ý','Ã','í','ö','ã',
        'Î','Ä','î','Ú','ä','Ì','ú','Æ','ì','Û','æ','Ï','û','ï','Ù','®','É','ù','©','é','Ó','Ü','Þ','Ê','ó','ü','þ','ê','Ô','ß','‘','’','‚','“','”','„');
     $clearspc = Array('a','e','o','c','a','e','o','c','a','e','o','a','e','o','n','a','d','o','n','a','o','o','a','o','y','a','i','o','y','a','i','o','a',
        'i','a','i','u','a','i','u','a','i','u','a','i','u','i','u','','e','u','c','e','o','u','p','e','o','u','b','e','o','b','','','','','','');
     $newId = str_replace($special, $clearspc, $id);
     $newId = str_replace($LetraProibi, "", trim($newId));
     return strtoupper($newId);
  }
  function getImagemBase64($caminho, $codigo) {
    // Faz a requisição para obter o JSON
    $json = file_get_contents($caminho . "GetImagemProduto/" . $codigo);
    
    // Decodifica o JSON
    $data = json_decode($json, true);
    
    // Verifica se há resultados
    if(isset($data['result']) && count($data['result']) > 0) {
        // Itera sobre os resultados
        foreach($data['result'] as $result) {
            foreach($result as $imagem) {
                // Verifica se a imagem é principal
                if(isset($imagem['FLAG_PRINCIPAL']) && $imagem['FLAG_PRINCIPAL'] == "1") {
                    // Retorna a imagem em base64
                    return $imagem['IMG'];
                }
            }
        }
    }
    
    // Retorna vazio se não encontrar nenhuma imagem principal
    return "";
}
?>