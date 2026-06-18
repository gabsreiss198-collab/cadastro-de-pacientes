<?php
include 'conexao.php';
include 'config.php';

$id = $_GET['id'];

$stmt = $conexao->prepare("DELETE FROM usuarios WHERE id = ?");
$stmt->bind_param("i", $id);

$sucesso = $stmt->execute();
$stmt->close();
?>

<?php include 'header.php'; ?>

<h2>Excluir Usuário</h2>

<?php if ($sucesso): ?>
    <div class="alert alert-success">Usuário excluído com sucesso!</div>
    <a href="list.php" class="btn btn-tema">Voltar à lista</a>
<?php else: ?>
    <div class="alert alert-danger">Erro ao excluir usuário. Tente novamente.</div>
    <a href="list.php" class="btn btn-secondary">Voltar à lista</a>
<?php endif; ?>

<?php include 'footer.php'; ?>
<?php $conexao->close(); ?>
