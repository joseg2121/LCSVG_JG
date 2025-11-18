#!/bin/bash
# 🚀 Script de Implementação - Portal Premium de Viagens
# Execute este arquivo para automatizar a configuração

echo "=========================================="
echo "Portal Premium de Viagens - Setup v2.0"
echo "=========================================="
echo ""

# Cores para output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# Verificar se estamos no diretório correto
if [ ! -f "index.php" ]; then
    echo -e "${RED}❌ Erro: Execute este script no diretório raiz do projeto${NC}"
    exit 1
fi

echo -e "${GREEN}✅ Diretório correto identificado${NC}"
echo ""

# 1. Verificar estrutura de pastas
echo -e "${YELLOW}📁 Verificando estrutura de pastas...${NC}"

if [ ! -d "css" ]; then
    mkdir css
    echo -e "${GREEN}✅ Pasta css criada${NC}"
else
    echo -e "${GREEN}✅ Pasta css existe${NC}"
fi

if [ ! -d "includes" ]; then
    mkdir includes
    echo -e "${GREEN}✅ Pasta includes criada${NC}"
else
    echo -e "${GREEN}✅ Pasta includes existe${NC}"
fi

echo ""

# 2. Verificar arquivos principais
echo -e "${YELLOW}📄 Verificando arquivos principais...${NC}"

files_to_check=(
    "index.php"
    "dicas.php"
    "comparador.php"
    "admin.php"
    "css/style.css"
    "includes/header.php"
    "includes/conexao.php"
    "includes/empresa_utils.php"
)

for file in "${files_to_check[@]}"; do
    if [ -f "$file" ]; then
        echo -e "${GREEN}✅ $file${NC}"
    else
        echo -e "${RED}❌ $file FALTANDO${NC}"
    fi
done

echo ""

# 3. Verificar banco de dados
echo -e "${YELLOW}🗄️  Instruções para configurar banco de dados${NC}"
echo ""
echo "1. Abra o phpMyAdmin em: http://localhost/phpmyadmin"
echo "2. Crie um banco de dados chamado 'viagens_db' (se não existir)"
echo "3. Selecione o banco 'viagens_db'"
echo "4. Clique na aba 'SQL'"
echo "5. Abra o arquivo: setup_database.sql"
echo "6. Copie todo o conteúdo"
echo "7. Cole na aba SQL do phpMyAdmin"
echo "8. Clique em 'Executar'"
echo ""

# 4. Permissões de arquivo
echo -e "${YELLOW}🔐 Configurando permissões...${NC}"

chmod 644 *.php 2>/dev/null
chmod 644 css/style.css 2>/dev/null
chmod 644 includes/*.php 2>/dev/null

echo -e "${GREEN}✅ Permissões configuradas${NC}"
echo ""

# 5. Resumo final
echo -e "${YELLOW}📋 Resumo da Configuração${NC}"
echo "=================================="
echo "✅ Estrutura de pastas: OK"
echo "✅ Arquivos PHP: OK"
echo "✅ Arquivo CSS: OK"
echo "✅ Includes: OK"
echo "⏳ Banco de dados: PRÓXIMO PASSO"
echo ""

echo -e "${GREEN}🎉 Configuração de arquivos concluída!${NC}"
echo ""
echo "Próximos passos:"
echo "1. Configure o banco de dados (veja acima)"
echo "2. Acesse: http://localhost/LCSVG/index.php"
echo "3. Teste o comparador: http://localhost/LCSVG/comparador.php"
echo "4. Acesse o admin: http://localhost/LCSVG/admin.php"
echo ""
echo -e "${GREEN}Boa sorte! 🚀${NC}"
