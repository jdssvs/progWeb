<html>

	<head>
		<title>Listagem</title>
	</head>
	<body>

		<table border ="1">
			<tr>
				<td>CODIGO</td>
				<td>LIVRO</td>
				<td>AUTOR</td>
				<td>EDITORA</td>
				<td>EDIÇÃO</td> <!-- ALTERAÇÃO -->
				<td>EXCLUIR</td> <!-- ALTERAÇÃO -->
			</tr>
		<?php

			include 'conectBD.php';
			
			$result = mysqli_query($link, "SELECT * FROM livros");
			while($linha = mysqli_fetch_array($result)){ //('1', 'livro 01', 'autor 01', 'editora 01')
				$codigo = $linha["id"];
				$livro = $linha["livro"];
				$autor = $linha["autor"];
				$editora = $linha["editora"];
				
				echo "<tr>";
				echo "<td>$codigo</td>";
				echo "<td>$livro</td>";
				echo "<td>$autor</td>";
				echo "<td>$editora</td>";

				//TRECHO DE CODIGO PARA EDITAR
				echo "<td>";
				echo "<a href=\"editar.php?acao=editar&buscacodigo=$codigo\">";
				echo "(Editar)</a></td>";

				echo "<td>";
				echo "<a href=\"gerencia-registro.php?acao=excluir&buscacodigo=$codigo\" onclick=\"return confirm('Deseja mesmo Excluir o Registro?');\">";
				echo "(Excluir)</a></td>";


				echo "</tr>";
	
			}
		?>
		</table>

		<a href="inserir.php">Inserir novo registro aqui!</a>
	</body>
</html>