<?php
session_start();
include('includes/conexao.php');
include('includes/empresa_utils.php');

// Verificar se é admin (você pode expandir esta lógica)
$is_admin = isset($_SESSION['admin']) && $_SESSION['admin'] == true;

if(!$is_admin) {
    // Permitir acesso para demonstração
    // Na produção, isso deve ser restrito
}

// Processar atualização de preço
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['atualizar_preco'])) {
    $empresa_id = intval($_POST['empresa_id']);
    $novo_preco = floatval($_POST['novo_preco']);
    
    if(updateCompanyPrice($con, $empresa_id, $novo_preco)) {
        $mensagem_sucesso = "Preço atualizado com sucesso!";
    }
}

// Buscar todas as empresas
$empresas = array();
$result = $con->query("SELECT * FROM empresas ORDER BY clientes DESC");
if($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $empresas[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel Administrativo - Gerenciar Empresas</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .admin-panel {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            margin: 30px auto;
            max-width: 1200px;
        }
        .admin-panel h2 {
            color: #667eea;
            margin-bottom: 25px;
            border-bottom: 3px solid #667eea;
            padding-bottom: 15px;
        }
        .edit-form {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
            padding: 20px;
            background: #f9f9f9;
            border-radius: 10px;
        }
        .form-group {
            display: flex;
            flex-direction: column;
        }
        .form-group label {
            margin-bottom: 5px;
            font-weight: 600;
            color: #333;
        }
        .form-group input, .form-group select {
            padding: 10px;
            border: 2px solid #eee;
            border-radius: 8px;
            font-size: 14px;
        }
        .form-group input:focus, .form-group select:focus {
            border-color: #667eea;
            outline: none;
        }
        .companies-admin-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 30px;
        }
        .companies-admin-table thead {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        .companies-admin-table th {
            padding: 15px;
            text-align: left;
            font-weight: 600;
        }
        .companies-admin-table td {
            padding: 12px 15px;
            border-bottom: 1px solid #eee;
        }
        .companies-admin-table tbody tr:hover {
            background: #f9f9f9;
        }
        .action-buttons {
            display: flex;
            gap: 10px;
        }
        .btn-edit {
            background: #667eea;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 600;
        }
        .btn-edit:hover {
            background: #764ba2;
        }
        .modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            justify-content: center;
            align-items: center;
        }
        .modal-overlay.active {
            display: flex;
        }
        .modal-content {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
            max-width: 500px;
            width: 90%;
        }
        .modal-content h3 {
            color: #667eea;
            margin-bottom: 20px;
        }
        .modal-content .close {
            float: right;
            font-size: 24px;
            cursor: pointer;
            color: #999;
        }
        .modal-content .close:hover {
            color: #333;
        }
    </style>
</head>
<body>
<?php include('includes/header.php'); ?>

<main>
    <div class="admin-panel">
        <h2>⚙️ Painel Administrativo - Gerenciar Empresas e Preços</h2>

        <?php if(isset($mensagem_sucesso)): ?>
            <div class="success-message">✓ <?php echo $mensagem_sucesso; ?></div>
        <?php endif; ?>

        <div style="background: #e3f2fd; padding: 15px; border-radius: 8px; margin-bottom: 25px; border-left: 4px solid #667eea;">
            <strong>ℹ️ Informação:</strong> Este painel permite atualizar os preços das empresas em tempo real. Os preços são sincronizados automaticamente no comparador de preços.
        </div>

        <h3>📊 Todas as Empresas Cadastradas</h3>

        <?php if(count($empresas) > 0): ?>
        <div style="overflow-x: auto;">
            <table class="companies-admin-table">
                <thead>
                    <tr>
                        <th>Ranking</th>
                        <th>Nome da Empresa</th>
                        <th>Cidade</th>
                        <th>Clientes</th>
                        <th>Preço Atual</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $rank = 1;
                    foreach($empresas as $empresa):
                    ?>
                        <tr>
                            <td><strong>#<?php echo $rank; ?></strong></td>
                            <td><?php echo htmlspecialchars($empresa['nome']); ?></td>
                            <td><?php echo htmlspecialchars($empresa['cidade']); ?></td>
                            <td><?php echo number_format($empresa['clientes']); ?></td>
                            <td>
                                <strong>R$ <?php echo number_format($empresa['preco_base'], 2, ',', '.'); ?></strong>
                            </td>
                            <td>
                                <button class="btn-edit" onclick="openEditModal(<?php echo $empresa['id']; ?>, '<?php echo htmlspecialchars($empresa['nome']); ?>', <?php echo $empresa['preco_base']; ?>)">
                                    ✏️ Editar Preço
                                </button>
                            </td>
                        </tr>
                    <?php
                    $rank++;
                    endforeach;
                    ?>
                </tbody>
            </table>
        </div>
        <?php else: ?>
            <div class="error-message">❌ Nenhuma empresa encontrada. Importe os dados usando o script SQL.</div>
        <?php endif; ?>
    </div>

    <!-- Modal de Edição -->
    <div id="editModal" class="modal-overlay">
        <div class="modal-content">
            <span class="close" onclick="closeEditModal()">&times;</span>
            <h3>✏️ Atualizar Preço da Empresa</h3>
            
            <form method="POST" action="admin.php">
                <div class="form-group">
                    <label>Nome da Empresa:</label>
                    <input type="text" id="modalNomeEmpresa" readonly style="background: #f0f0f0;">
                </div>

                <div class="form-group">
                    <label>Novo Preço (R$):</label>
                    <input type="number" id="modalNovoPreco" name="novo_preco" step="0.01" min="0" required>
                </div>

                <input type="hidden" name="empresa_id" id="modalEmpresaId">
                <input type="hidden" name="atualizar_preco" value="1">

                <button type="submit" style="width: 100%; margin-top: 20px;">Confirmar Atualização</button>
                <button type="button" onclick="closeEditModal()" style="background: #999; width: 100%; margin-top: 10px;">Cancelar</button>
            </form>
        </div>
    </div>

    <script>
        function openEditModal(id, nome, preco) {
            document.getElementById('modalEmpresaId').value = id;
            document.getElementById('modalNomeEmpresa').value = nome;
            document.getElementById('modalNovoPreco').value = preco;
            document.getElementById('editModal').classList.add('active');
        }

        function closeEditModal() {
            document.getElementById('editModal').classList.remove('active');
        }

        window.onclick = function(event) {
            const modal = document.getElementById('editModal');
            if(event.target == modal) {
                modal.classList.remove('active');
            }
        }
    </script>
</main>

<footer>
    <p>&copy; 2025 Portal Premium de Viagens - Painel Administrativo</p>
</footer>

</body>
</html>
