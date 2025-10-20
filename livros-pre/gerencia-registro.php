<?PHP
	include 'conectBD.php'; //inclue conexao com BD
	
	//Verificação da ação do formulário
	if($_REQUEST["acao"]=="adicionar"){
		
		//Dados enviados no formulario
		
		
		//Cria expressão sql de inserção
		

		//Executa a expressão SQL no servidor, e armazena o resultado
		
		
		//Verifica o sucesso da operação
		
		
	}

	else if($_REQUEST["acao"] == "alterar"){
		
		//Cria expressão sql de alteração
		
		//Executa a expressão SQL no servidor, e armazena o resultado
		
		//Verifica o sucesso da operação
		

	}

	else if($_REQUEST["acao"] == "excluir"){

		
		
		//cria expressão sql de exclusão
		
		
		//Executa a expressão SQL no servidor, e armazena o resultado
		
		
		//Verifica o sucesso da operação
		
		

	}

	else echo "<script>window.history.back();</script>"; //retorna para página anterior
?>