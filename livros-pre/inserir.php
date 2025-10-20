<html>
	<head>
		<title>Gerenciando Registros</title>
	</head>
	<body>
		<h2>Preencha os campos abaixo:</h2>
		
		<form method="POST" action="gerencia-registro.php?acao=adicionar">
			<table>
				<tr>
					<td>Nome do Livro: </td>
					<td><input type="text" name="FormNomeLivro" required maxlength="64" /></td>
				</tr>
				<tr>
					<td>Nome do Autor:</td>
					<td><input type="text" name="FormNomeAutor" required maxlength="32" /></td>
				</tr>
				<tr>
					<td>Nome da Editora: </td>
					<td><input type="text" name="FormNomeEditora" required maxlength="16" /></td>
				</tr>
				<tr>
					<td colspan=2 align=right >
						<input type="reset" value="Limpar" />
						<input type="submit" value = "Cadastrar" />
					</td>
					
				</tr>
			</table>
		</form>
	</body>

</html>