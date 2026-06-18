<?php
include 'conexao.php';
include 'config.php';

// Total de usuários
$total = $conexao->query("SELECT COUNT(*) AS total FROM usuarios")->fetch_assoc()['total'];

// Usuários com telefone
$comTelefone = $conexao->query("SELECT COUNT(*) AS total FROM usuarios WHERE telefone IS NOT NULL AND telefone <> ''")->fetch_assoc()['total'];

// Usuários por ano de nascimento
$anos = $conexao->query("SELECT YEAR(data_nascimento) AS ano, COUNT(*) AS total FROM usuarios GROUP BY ano ORDER BY ano");
$dadosAnos = [];
while($row = $anos->fetch_assoc()) {
    $dadosAnos[$row['ano']] = $row['total'];
}
?>

<?php include 'header.php'; ?>

<h2>Relatórios e Estatísticas</h2>

<div class="card mb-4">
    <div class="card-body">
        <h5 class="card-title">Resumo</h5>
        <p>Total de usuários: <strong><?php echo $total; ?></strong></p>
        <p>Usuários com telefone: <strong><?php echo $comTelefone; ?></strong></p>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <h5 class="card-title">Usuários por Ano de Nascimento</h5>
        <canvas id="graficoAnos"></canvas>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('graficoAnos').getContext('2d');
const graficoAnos = new Chart(ctx, {
    type: 'bar',
    data: {
        labels: <?php echo json_encode(array_keys($dadosAnos)); ?>,
        datasets: [{
            label: 'Usuários',
            data: <?php echo json_encode(array_values($dadosAnos)); ?>,
            backgroundColor: 'rgba(13, 110, 253, 0.7)'
        }]
    }
});
</script>

<?php include 'footer.php'; ?>
<?php $conexao->close(); ?>
