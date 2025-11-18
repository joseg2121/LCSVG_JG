<?php
session_start();
include('includes/conexao.php');

// Buscar estatísticas
$stats = array(
    'total_companies' => 0,
    'total_customers' => 0,
    'destinations' => 0
);

// Contar empresas
$result = $con->query("SELECT COUNT(*) as count FROM empresas");
if($result) {
    $row = $result->fetch_assoc();
    $stats['total_companies'] = $row['count'];
}

// Contar clientes
$result = $con->query("SELECT SUM(clientes) as total FROM empresas");
if($result) {
    $row = $result->fetch_assoc();
    $stats['total_customers'] = $row['total'] ?? 0;
}

$stats['destinations'] = 45; // Exemplo estático

// Buscar empresas com melhor ranking (mais clientes)
$companies = array();
$result = $con->query("SELECT id, nome, cidade, clientes, preco_base FROM empresas ORDER BY clientes DESC LIMIT 6");
if($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $companies[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Premium de Viagens</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php include('includes/header.php'); ?>

<main>
    <!-- Seção de Boas-vindas -->
    <section class="welcome-section">
        <?php if(isset($_SESSION['nome'])): ?>
            <h2>🌍 Bem-vindo, <?php echo htmlspecialchars($_SESSION['nome']); ?>!</h2>
            <p>Explore os melhores destinos com as melhores ofertas do mercado.</p>
        <?php else: ?>
            <h2>🌴 Descubra Seus Próximos Destinos Incríveis</h2>
            <p>Compare preços entre as melhores empresas de viagem e encontre as ofertas mais competitivas do mercado.</p>
            <div class="auth-links">
                <a href="login.php">Entrar</a>
                <a href="cadastro.php">Criar Conta</a>
            </div>
        <?php endif; ?>
    </section>

    <!-- Seção de Estatísticas -->
    <section class="stats-section">
        <div class="stat-card">
            <div class="number"><?php echo $stats['total_companies']; ?></div>
            <div class="label">Empresas Parceiras</div>
        </div>
        <div class="stat-card">
            <div class="number"><?php echo number_format($stats['total_customers']); ?></div>
            <div class="label">Clientes Satisfeitos</div>
        </div>
        <div class="stat-card">
            <div class="number"><?php echo $stats['destinations']; ?></div>
            <div class="label">Destinos Disponíveis</div>
        </div>
    </section>

    <!-- Seção de Empresas Ranking -->
    <?php if(count($companies) > 0): ?>
    <section class="companies-section">
        <h3>⭐ Empresas Mais Procuradas</h3>
        <p style="color: #666; margin-bottom: 25px;">As melhores empresas classificadas pelo número de clientes satisfeitos</p>
        
        <div class="companies-grid">
            <?php 
            $rank = 1;
            foreach($companies as $company): 
            ?>
                <div class="company-card">
                    <div class="badge">🏆 #<?php echo $rank; ?> Ranking</div>
                    <h4><?php echo htmlspecialchars($company['nome']); ?></h4>
                    <p style="color: #999; margin-bottom: 10px;">📍 <?php echo htmlspecialchars($company['cidade']); ?></p>
                    <div class="customers">👥 <?php echo number_format($company['clientes']); ?> clientes</div>
                    <div class="price">R$ <?php echo number_format($company['preco_base'], 2, ',', '.'); ?></div>
                    <p>Melhor relação custo-benefício para viagens incríveis.</p>
                    <p><a class="btn" href="redirect_company.php?id=<?php echo $company['id']; ?>" target="_blank" rel="noopener">Visitar Site Oficial</a></p>
                </div>
            <?php 
            $rank++;
            endforeach; 
            ?>
        </div>
    </section>
    <?php endif; ?>

    <!-- Seção de Comparação de Preços -->
    <section class="prices-section">
        <h3>💰 Comparador de Preços - Melhores Ofertas</h3>
        <p style="color: #666; margin-bottom: 25px;">Encontre as melhores tarifas entre diferentes empresas</p>
        
        <?php
        // Buscar preços de todas as empresas
        $result = $con->query("SELECT id, nome, cidade, clientes, preco_base FROM empresas ORDER BY preco_base ASC LIMIT 10");
        if($result && $result->num_rows > 0):
        ?>
        <table class="price-table">
            <thead>
                <tr>
                    <th>Empresa</th>
                    <th>Localização</th>
                    <th>Clientes</th>
                    <th>Melhor Preço</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $cheapest = null;
                $first = true;
                while($row = $result->fetch_assoc()): 
                    if($first) {
                        $cheapest = $row['preco_base'];
                        $first = false;
                    }
                ?>
                    <tr>
                        <td><strong><?php echo htmlspecialchars($row['nome']); ?></strong></td>
                        <td><?php echo htmlspecialchars($row['cidade']); ?></td>
                        <td><?php echo number_format($row['clientes']); ?></td>
                        <td>
                            <?php if($row['preco_base'] == $cheapest): ?>
                                <span class="best-price">✓ R$ <?php echo number_format($row['preco_base'], 2, ',', '.'); ?></span>
                            <?php else: ?>
                                R$ <?php echo number_format($row['preco_base'], 2, ',', '.'); ?>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </section>

</main>

<footer>
    <p>&copy; 2025 Portal Premium de Viagens - Todas as empresas são oficialmente certificadas</p>
</footer>

</body>
</html>
