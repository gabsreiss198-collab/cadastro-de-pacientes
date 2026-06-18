<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>

<?php include 'header.php'; ?>

<h2>Cadastro de Usuários</h2>

<form action="php/insert.php" method="POST" onsubmit="return validarFormulario()">
    <div class="row mb-3">
        <div class="col-md-6">
            <label for="nome" class="form-label">Nome</label>
            <input type="text" name="nome" class="form-control">
        </div>
        <div class="col-md-6">
            <label for="email" class="form-label">Email</label>
            <input type="email" name="email" class="form-control">
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-md-6">
            <label for="telefone" class="form-label">Telefone</label>
            <input type="text" name="telefone" class="form-control">
        </div>
        <div class="col-md-6">
            <label for="data_nascimento" class="form-label">Data de Nascimento</label>
            <input type="date" name="data_nascimento" class="form-control">
        </div>
    </div>

    <button type="submit" class="btn btn-tema">
        <i class="bi bi-save"></i> Salvar
    </button>
</form>

<?php include 'footer.php'; ?>
