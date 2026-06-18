<?php
include 'conexao.php';
include 'config.php';

$id = $_GET['id'];

// Prepared statement para buscar o usuário
$stmt = $conexao->prepare("SELECT * FROM usuarios WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$stmt->close();
?>

<?php include 'header.php'; ?>

<h2>Atualizar Usuário</h2>

<form action="update_process.php" method="POST" onsubmit="return validarFormulario()">
    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

    <div class="mb-3">
        <label for="nome" class="form-label">Nome</label>
        <input type="text" name="nome" class="form-control" 
               value="<?php echo htmlspecialchars($row['nome']); ?>">
    </div>

    <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="email" name="email" class="form-control" 
               value="<?php echo htmlspecialchars($row['email']); ?>">
    </div>

    <div class="mb-3">
        <label for="telefone" class="form-label">Telefone</label>
        <input type="text" name="telefone" class="form-control" 
               value="<?php echo htmlspecialchars($row['telefone']); ?>">
    </div>

    <div class="mb-3">
        <label for="data_nascimento" class="form-label">Data de Nascimento</label>
        <input type="date" name="data_nascimento" class="form-control" 
               value="<?php echo $row['data_nascimento']; ?>">
    </div>

    <button type="submit" class="btn btn-tema">
        <i class="bi bi-save"></i> Salvar Alterações
    </button>
    <a href="list.php" class="btn btn-secondary">
        <i class="bi bi-arrow-left-circle"></i> Cancelar
    </a>
</form>

<?php include 'footer.php'; ?>

<?php $conexao->close(); ?>
