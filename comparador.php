<?php
session_start();
include('includes/conexao.php');
include('includes/empresa_utils.php');
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Comparador de Preços - Portal de Viagens</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php include('includes/header.php'); ?>

<main>
    <section class="welcome-section">
        <h2>💰 Comparador Inteligente de Preços</h2>
        <p>Encontre as melhores ofertas entre as maiores empresas de viagem do Brasil e do mundo</p>
    </section>

    <!-- Filtro de busca -->
    <section class="companies-section">
        <h3>🔍 Buscar por Destino</h3>
        <form method="GET" action="comparador.php" style="max-width: 100%;">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                <input type="text" name="destino" placeholder="Digite o destino (ex: Rio de Janeiro)" value="<?php echo isset($_GET['destino']) ? htmlspecialchars($_GET['destino']) : ''; ?>">
                <button type="submit">Buscar</button>
            </div>
        </form>
    </section>

    <!-- Resultados -->
    <section class="prices-section">
        <h3>📊 Resultados da Comparação</h3>

        <?php
        if(isset($_GET['destino']) && !empty($_GET['destino'])) {
            $destino = $con->real_escape_string($_GET['destino']);
            $result = $con->query("SELECT * FROM empresas WHERE cidade LIKE '%$destino%' ORDER BY preco_base ASC");
            
            if($result && $result->num_rows > 0) {
                $cheapest_price = null;
                $row_count = $result->num_rows;
                
                echo "<p style='color: #666; margin-bottom: 20px;'>🎯 Encontradas <strong>$row_count</strong> empresa(s) com pacotes para <strong>" . htmlspecialchars($destino) . "</strong></p>";
                
                echo "<table class='price-table'>";
                echo "<thead>";
                echo "<tr>";
                echo "<th>Ranking</th>";
                echo "<th>Empresa</th>";
                echo "<th>Clientes</th>";
                echo "<th>Preço</th>";
                echo "<th>Economia</th>";
                echo "<th>Ação</th>";
                echo "</tr>";
                echo "</thead>";
                echo "<tbody>";
                
                $rank = 1;
                $first = true;
                
                while($row = $result->fetch_assoc()) {
                    if($first) {
                        $cheapest_price = $row['preco_base'];
                        $first = false;
                    }
                    
                    $economia = $cheapest_price > 0 ? $row['preco_base'] - $cheapest_price : 0;
                    $is_cheapest = ($row['preco_base'] == $cheapest_price);
                    
                    echo "<tr>";
                    echo "<td><strong>🏆 #" . $rank . "</strong></td>";
                    echo "<td><strong>" . htmlspecialchars($row['nome']) . "</strong></td>";
                    echo "<td>" . number_format($row['clientes']) . "</td>";
                    echo "<td>";
                    
                    if($is_cheapest) {
                        echo "<span class='best-price'>✓ R$ " . number_format($row['preco_base'], 2, ',', '.') . "</span>";
                    } else {
                        echo "R$ " . number_format($row['preco_base'], 2, ',', '.');
                    }
                    
                    echo "</td>";
                    echo "<td>";
                    
                    if($economia > 0) {
                        echo "<span style='color: #27ae60; font-weight: 600;'>Economize R$ " . number_format($economia, 2, ',', '.') . "</span>";
                    } else if($economia < 0) {
                        echo "<span style='color: #e74c3c;'>+ R$ " . number_format(abs($economia), 2, ',', '.') . "</span>";
                    } else {
                        echo "<span style='color: #27ae60;'>Melhor Preço!</span>";
                    }
                    
                    echo "</td>";
                    echo "</tr>";
                    
                    $rank++;
                }
                
                echo "</tbody>";
                echo "</table>";
                    echo "<td>";

                    if($economia > 0) {
                        echo "<span style='color: #27ae60; font-weight: 600;'>Economize R$ " . number_format($economia, 2, ',', '.') . "</span>";
                    } else if($economia < 0) {
                        echo "<span style='color: #e74c3c;'>+ R$ " . number_format(abs($economia), 2, ',', '.') . "</span>";
                    } else {
                        echo "<span style='color: #27ae60;'>Melhor Preço!</span>";
                    }
                    
                    echo "</td>";

                    // Ação: link para site oficial (passa pelo redirect para registrar clique)
                    $safeId = intval($row['id']);
                    echo "<td><a class='btn' href='redirect_company.php?id=" . $safeId . "' target='_blank' rel='noopener'>Ir ao site oficial</a></td>";
    <!-- Top 10 empresas por ranking -->
    <section class="companies-section">
        <h3>⭐ Top 10 - Melhores Empresas do Mercado</h3>
        <p style="color: #666; margin-bottom: 25px;">Classificadas pelo número de clientes satisfeitos</p>
        
        <div class="companies-grid">
            <?php
            $top_companies = getCompaniesByCustomers($con, 10);
            $rank = 1;
            
            foreach($top_companies as $company) {
                echo "<div class='company-card'>";
                echo "<div class='badge'>🏆 #" . $rank . " Ranking</div>";
                echo "<h4>" . htmlspecialchars($company['nome']) . "</h4>";
                echo "<p style='color: #999; margin-bottom: 10px;'>📍 " . htmlspecialchars($company['cidade']) . "</p>";
                echo "<div class='customers'>👥 " . number_format($company['clientes']) . " clientes</div>";
                echo "<div class='price'>R$ " . number_format($company['preco_base'], 2, ',', '.') . "</div>";
                echo "<p>Empresa oficial certificada com excelentes avaliações.</p>";
                echo "</div>";
                $rank++;
            }
            ?>
        </div>
    </section>

</main>

<footer>
    <p>&copy; 2025 Portal Premium de Viagens - Comparação de preços em tempo real</p>
</footer>

</body>
</html>
