<?php
// Página de redirecionamento seguro para o site oficial da empresa
// Recebe ?id= e redireciona para empresas.site_oficial, incrementando o contador de clientes
session_start();
include('includes/conexao.php');
include('includes/empresa_utils.php');

if(!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "<p>ID da empresa inválido.</p>";
    exit;
}

$id = intval($_GET['id']);

$stmt = $con->prepare("SELECT site_oficial, nome FROM empresas WHERE id = ? LIMIT 1");
$stmt->bind_param('i', $id);
$stmt->execute();
$res = $stmt->get_result();

if(!$res || $res->num_rows === 0) {
    echo "<p>Empresa não encontrada.</p>";
    exit;
}

$row = $res->fetch_assoc();
$url = trim($row['site_oficial']);
$name = htmlspecialchars($row['nome']);

// Se não houver URL cadastrada, mostra mensagem
if(empty($url)) {
    echo "<p>A empresa <strong>$name</strong> não possui site oficial cadastrado.</p>";
    echo "<p><a href='index.php'>Voltar ao site</a></p>";
    exit;
}

// Validação simples: se não começar com http/https, prefixa http://
if(!preg_match('#^https?://#i', $url)) {
    $url = 'http://' . $url;
}

// Incrementa clientes (registro de clique/encaminhamento)
addCustomer($con, $id);

// Redireciona usando header e fallback HTML
header("Location: " . $url);
echo "<html><head><meta http-equiv=\"refresh\" content=\"0;url=$url\"></head><body>";
echo "<p>Redirecionando para o site oficial de <strong>$name</strong>... <a href=\"$url\">Clique aqui se não for redirecionado</a></p>";
echo "</body></html>";
exit;

?>
