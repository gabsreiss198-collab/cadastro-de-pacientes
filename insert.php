<?php
include 'conexao.php';
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $telefone = $_POST['telefone'];
    $data_nascimento = $_POST['data_nascimento'];

    $stmt = $conexao->prepare("INSERT INTO usuarios (nome, email, telefone, data_nascimento) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $nome, $email, $telefone, $data_nascimento);

    $sucesso = $stmt->execute();
    $stmt->close();
}
?>

<?php include 'header.php'; ?>

<h2>Cadastro de Usuário</h2>

<?php if (isset($sucesso) && $sucesso): ?>
    <div class="alert alert-success">Usuário cadastrado com sucesso!</div>
    <a href="list.php" class="btn btn-tema">Ver lista de usuários</a>
<?php else: ?>
    <div class="alert alert-danger">Erro ao cadastrar usuário. Tente novamente.</div>
    <a href="../index.php" class="btn btn-secondary">Voltar ao formulário</a>
<?php endif; ?>

<?php include 'footer.php'; ?>
<?php $conexao->close(); ?>
