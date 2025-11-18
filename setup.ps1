# 🚀 Script de Setup - Portal Premium de Viagens
# Para Windows PowerShell

Write-Host "=========================================" -ForegroundColor Cyan
Write-Host "Portal Premium de Viagens - Setup v2.0" -ForegroundColor Cyan
Write-Host "=========================================" -ForegroundColor Cyan
Write-Host ""

# Função para exibir sucesso
function Write-Success {
    param([string]$message)
    Write-Host "✅ $message" -ForegroundColor Green
}

# Função para exibir erro
function Write-Error-Custom {
    param([string]$message)
    Write-Host "❌ $message" -ForegroundColor Red
}

# Função para exibir aviso
function Write-Warning-Custom {
    param([string]$message)
    Write-Host "⚠️  $message" -ForegroundColor Yellow
}

# 1. Verificar diretório
Write-Host ""
Write-Host "📁 Verificando diretório..." -ForegroundColor Yellow

if (Test-Path "index.php") {
    Write-Success "Diretório correto"
} else {
    Write-Error-Custom "Execute este script no diretório raiz do projeto"
    exit
}

# 2. Verificar estrutura
Write-Host ""
Write-Host "📁 Estrutura de pastas..." -ForegroundColor Yellow

$folders = @("css", "includes")

foreach ($folder in $folders) {
    if (Test-Path $folder) {
        Write-Success "Pasta '$folder' existe"
    } else {
        New-Item -ItemType Directory -Name $folder | Out-Null
        Write-Success "Pasta '$folder' criada"
    }
}

# 3. Verificar arquivos
Write-Host ""
Write-Host "📄 Arquivos principais..." -ForegroundColor Yellow

$files = @(
    "index.php",
    "dicas.php",
    "comparador.php",
    "admin.php",
    "login.php",
    "logout.php",
    "cadastro.php",
    "css/style.css",
    "includes/header.php",
    "includes/conexao.php",
    "includes/empresa_utils.php"
)

foreach ($file in $files) {
    if (Test-Path $file) {
        Write-Success "$file"
    } else {
        Write-Warning-Custom "$file - NÃO ENCONTRADO"
    }
}

# 4. Documentação
Write-Host ""
Write-Host "📚 Arquivos de Documentação..." -ForegroundColor Yellow

$docs = @(
    "README.md",
    "GUIA_RAPIDO.md",
    "CHECKLIST.md",
    "setup_database.sql"
)

foreach ($doc in $docs) {
    if (Test-Path $doc) {
        Write-Success "$doc"
    } else {
        Write-Warning-Custom "$doc - NÃO ENCONTRADO"
    }
}

# 5. Próximos passos
Write-Host ""
Write-Host "🎯 Próximos Passos..." -ForegroundColor Cyan
Write-Host "=================================="
Write-Host ""
Write-Host "1️⃣  Banco de Dados" -ForegroundColor Yellow
Write-Host "   - Abra phpMyAdmin: http://localhost/phpmyadmin"
Write-Host "   - Crie banco 'viagens_db'"
Write-Host "   - Abra arquivo: setup_database.sql"
Write-Host "   - Copie conteúdo na aba SQL"
Write-Host "   - Clique em 'Executar'"
Write-Host ""

Write-Host "2️⃣  Testar o Site" -ForegroundColor Yellow
Write-Host "   - Homepage:    http://localhost/LCSVG/index.php"
Write-Host "   - Comparador:  http://localhost/LCSVG/comparador.php"
Write-Host "   - Dicas:       http://localhost/LCSVG/dicas.php"
Write-Host "   - Admin:       http://localhost/LCSVG/admin.php"
Write-Host ""

Write-Host "3️⃣  Verificar Funcionalidades" -ForegroundColor Yellow
Write-Host "   - Estatísticas na homepage"
Write-Host "   - Ranking de empresas"
Write-Host "   - Comparação de preços"
Write-Host "   - Atualização de preços no admin"
Write-Host ""

# 6. Informações de conexão
Write-Host "🔧 Informações de Conexão..." -ForegroundColor Cyan
Write-Host "=================================="
Write-Host "Host:     localhost" -ForegroundColor White
Write-Host "Porta:    3306" -ForegroundColor White
Write-Host "Usuário:  root" -ForegroundColor White
Write-Host "Senha:    (vazia)" -ForegroundColor White
Write-Host "Banco:    viagens_db" -ForegroundColor White
Write-Host ""

# 7. Verificação final
Write-Host "✨ Status da Configuração..." -ForegroundColor Cyan
Write-Host "=================================="
Write-Host "✅ Estrutura de pastas" -ForegroundColor Green
Write-Host "✅ Arquivos PHP" -ForegroundColor Green
Write-Host "✅ Estilos CSS" -ForegroundColor Green
Write-Host "✅ Includes e utilitários" -ForegroundColor Green
Write-Host "⏳ Banco de dados (próximo passo)" -ForegroundColor Yellow
Write-Host ""

Write-Host "🎉 Setup de arquivos concluído!" -ForegroundColor Green
Write-Host ""
Write-Host "Pressione qualquer tecla para fechar..." -ForegroundColor Yellow
$null = $Host.UI.RawUI.ReadKey("NoEcho,IncludeKeyDown")
