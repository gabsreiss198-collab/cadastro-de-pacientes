<?php
include 'conexao.php';
include 'config.php';

// Usando prepared statement para segurança
$stmt = $conexao->prepare("SELECT id, nome, email, telefone, data_nascimento FROM usuarios");
$stmt->execute();
$result = $stmt->get_result();
?>

<?php include 'header.php'; ?>

<h2>Lista de Usuários</h2>

<?php if ($result->num_rows === 0): ?>
    <!-- Feedback quando não há registros -->
    <div class="alert alert-warning">
        <i class="bi bi-exclamation-triangle"></i> Nenhum usuário encontrado.
    </div>
<?php else: ?>
    <table class="table table-striped table-bordered">
        <thead class="table-light">
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>Email</th>
                <th>Telefone</th>
                <th>Data Nasc.</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $result->fetch_assoc()) { ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo htmlspecialchars($row['nome']); ?></td>
                    <td><?php echo htmlspecialchars($row['email']); ?></td>
                    <td><?php echo htmlspecialchars($row['telefone']); ?></td>
                    <td><?php echo $row['data_nascimento']; ?></td>
                    <td>
                        <a href="update.php?id=<?php echo $row['id']; ?>" 
                           class="btn btn-warning btn-sm">
                            <i class="bi bi-pencil"></i> Editar
                        </a>
                        <a href="delete.php?id=<?php echo $row['id']; ?>" 
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('Tem certeza que deseja excluir este usuário?')">
                            <i class="bi bi-trash"></i> Excluir
                        </a>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
<?php endif; ?>

<a href="../index.php" class="btn btn-secondary">
    <i class="bi bi-arrow-left-circle"></i> Voltar ao cadastro
</a>

<?php include 'footer.php'; ?>

<?php
$stmt->close();
$conexao->close();
?>

