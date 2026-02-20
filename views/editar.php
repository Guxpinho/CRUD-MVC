<link rel="stylesheet" href="style.css">
<h2>Editar Usuário</h2>

<form method="post" action="index.php?acao=atualizar">
    <input type="hidden" name="id" value="<?php echo $usuario['id']; ?>">
    
    Nome: <input type="text" id="nome" name="nome" value="<?php echo $usuario['nome']; ?>" required><br><br>
  Email: <input type="email" id="email" name="email" value="<?php echo $usuario['email']; ?>" required><br><br>

    <button type="submit">Atualizar</button>
</form>