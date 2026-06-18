<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title><?php echo $sistema_titulo; ?></title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <!-- CSS global -->
    <link rel="stylesheet" href="css/theme.css">
    <!-- Fonte Google -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto&display=swap" rel="stylesheet">
</head>
<body class="container mt-5">

<!-- Cabeçalho -->
<header class="mb-4">
    <h1><?php echo $hospital_nome; ?></h1>
    <p><?php echo $sistema_titulo; ?></p>
    <button id="toggleTema" class="btn btn-light btn-sm">Alternar Tema</button>
</header>

<!-- Menu de navegação -->
<nav class="navbar navbar-expand-lg navbar-light bg-light mb-4">
    <div class="container-fluid">
        <a class="navbar-brand" href="index.php">Início</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" 
                data-bs-target="#navbarNav" aria-controls="navbarNav" 
                aria-expanded="false" aria-label="Alternar navegação">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" href="index.php">Cadastro</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="list.php">Lista de Usuários</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="report.php">Relatórios</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
