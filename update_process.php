<?php
include 'conexao.php';
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $telefone = $_POST['telefone'];
    $data_nascimento = $_POST['data_nascimento'];

    // Prepared statement para segurança
    $stmt = $conexao->prepare("UPDATE usuarios SET nome = ?, email = ?, telefone = ?, data_nascimento = ? WHERE id = ?");
    $stmt->bind_param("ssssi", $nome, $email, $telefone, $data_nascimento, $id);

    $sucesso = $stmt->execute();
    $stmt->close();
}
?>

<?php include 'header.php'; ?>

<h2>Atualização de Usuário</h2>

<?php if (isset($sucesso) && $sucesso): ?>
    <div class="alert alert-success">Usuário atualizado com sucesso!</div>
    <a href="list.php" class="btn btn-tema">
        <i class="bi bi-people"></i> Voltar à lista
    </a>
<?php else: ?>
    <div class="alert alert-danger">Erro ao atualizar usuário. Tente novamente.</div>
    <a href="list.php" class="btn btn-secondary">
        <i class="bi bi-arrow-left-circle"></i> Voltar à lista
    </a>
<?php endif; ?>

<?php include 'footer.php'; ?>

<?php $conexao->close(); ?>
