<?php
/*********************************/
/* Classe de Conexao com o Banco */
/*********************************/

class ConexaoFirebird {
	var $user;
	var $host;
	var $pass;
	var $conexao;

	
	
	function Conecbanco() {
		if (! isset ( $conexao )) {
			$this->conexao = ibase_connect ( 'localhost:D:\_Producao\Bancos\Cliente\OFFICINA\UNIQUE.FDB', "SYSDBA", "masterkey" ) or die("Erro na Conexao ".ibase_errmsg());
			return true;
			try {
				$this->conexao = ibase_connect ( 'localhost/3050:OFFICINA', "SYSDBA", "masterkey" ) or die("Erro na Conexao ".ibase_errmsg());
			

			} catch ( Exception $e ) {
				return false;
			}
		}
	}
	
	function queryDB($sql) {
		$query = ibase_query ( $this->conexao, $sql ) or die ( "Erro Query =>" . $sql . " <br>" . ibase_errmsg () );		
		return $query;
		//ibase_free_result ( $query );
		//ibase_close();
	}
	
	function rowsDB($query) {
		return ibase_fetch_assoc ( $query);
	}
	
	function rowsDBObject($query) {
		return ibase_fetch_object ( $query);
	}
	
	function numRws($query) {
		return ibase_fetch_object ( $query);
	}
	
	public function CloseBD() {
		
		return ibase_close ();
	}

}
?>