<?php

	include 'conectBD.php';

	if($_REQUEST["acao"] == "editar"){

		

		//CRIA EXPRESSÃO SQL DE CONSULTA
		

		//REALIZA A BUSCA PELOS DADOS
		
		
		//VALIDA SE O REGISTRO EXISTE NO BANCO DE DADOS
		

		//EXIBE MENSAGEM DE ERRO SE NAO EXISTIR
		
		
	}
	else echo "<script>window.history.back();</script>"; //retorna para página anterior
?>

<html>
	<head>
		<title>Gerenciando Registros</title>
	</head>
	<body>
		<h2>Preencha os campos abaixo:</h2>
		
		<form method="POST" action="gerencia-registro.php?acao=alterar">
			<input type="hidden" name="FormCodigoLivro" value="<?php echo $codigo; ?>">
			<table>
				<tr>
					<td>Nome do Livro: </td>
					<td><input type="text" name="FormNomeLivro" required maxlength="64" value="<?php echo $livro; ?>" /></td>
				</tr>
				<tr>
					<td>Nome do Autor:</td>
					<td><input type="text" name="FormNomeAutor" required maxlength="32" value="<?php echo $autor; ?>" /></td>
				</tr>
				<tr>
					<td>Nome da Editora: </td>
					<td><input type="text" name="FormNomeEditora" required maxlength="16" value="<?php echo $editora; ?>" /></td>
				</tr>
				<tr>
					<td colspan=2 align=right >
						<input type="reset" value="Limpar" />
						<input type="submit" value="Alterar" />
					</td>
					
				</tr>
			</table>
		</form>
	</body>

</html>