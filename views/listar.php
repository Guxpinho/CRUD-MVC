<link rel="stylesheet" href="style.css">
<h2>Usuários</h2>

<a href="index.php?acao=criar">Novo Usuário</a>

<ul>
<?php foreach ($usuarios as $usuario): ?>
    <table>
        <tr>
            <th><?php echo $usuario['nome']; ?> (<?php echo $usuario['email']; ?>)</th>
        </tr>
        <tr>
            <td>
                <a href="index.php?acao=editar&id=<?php echo $usuario['id']; ?>">Editar</a>
                <a href="index.php?acao=excluir&id=<?php echo $usuario['id']; ?>" onclick="return confirm('Tem certeza que deseja excluir este usuário?')">Excluir</a>
            </td>
        </tr>
    </table>
<?php endforeach; ?>
</ul>

