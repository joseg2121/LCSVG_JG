<?php
session_start();
include('includes/conexao.php');
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dicas de Viagem - Portal Premium</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .tips-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
            margin: 30px 0;
        }
        .tip-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.15);
            transition: all 0.3s ease;
        }
        .tip-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.25);
        }
        .tip-card .icon {
            font-size: 40px;
            margin-bottom: 15px;
            display: block;
        }
        .tip-card h3 {
            margin-bottom: 15px;
            font-size: 20px;
        }
        .tip-card p {
            line-height: 1.6;
            margin-bottom: 10px;
        }
        .destination-card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
            border-left: 5px solid #667eea;
        }
        .destination-card h4 {
            color: #667eea;
            margin-bottom: 10px;
            font-size: 18px;
        }
        .destination-card .details {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            margin-top: 15px;
        }
        .destination-card .detail-item {
            background: #f9f9f9;
            padding: 12px;
            border-radius: 8px;
        }
        .destination-card .detail-item strong {
            color: #667eea;
        }
    </style>
</head>
<body>
<?php include('includes/header.php'); ?>

<main>
    <!-- Seção de Introdução -->
    <section class="welcome-section">
        <h2>✈️ Dicas e Guias de Viagem</h2>
        <p>Tudo que você precisa saber para planejar a viagem perfeita. Dicas práticas, recomendações e guias completos para destinos incríveis.</p>
    </section>

    <!-- Dicas Principais -->
    <section class="companies-section">
        <h3>💡 Dicas Essenciais para Viajantes</h3>
        
        <div class="tips-grid">
            <div class="tip-card">
                <span class="icon">📅</span>
                <h3>Planeje com Antecedência</h3>
                <p>Reserve voos e hospedagem com 2-3 meses de antecedência para obter melhores preços e maior variedade de opções.</p>
            </div>

            <div class="tip-card">
                <span class="icon">🎒</span>
                <h3>Arrumar a Mala Inteligentemente</h3>
                <p>Leve apenas o essencial e escolha roupas versáteis que combinam entre si. Use listas de embalagem para não esquecer nada importante.</p>
            </div>

            <div class="tip-card">
                <span class="icon">🌡️</span>
                <h3>Verifique o Clima</h3>
                <p>Pesquise sobre o clima do seu destino e leve roupas apropriadas. Verifique a melhor época para visitar cada lugar.</p>
            </div>

            <div class="tip-card">
                <span class="icon">📄</span>
                <h3>Documentação</h3>
                <p>Certifique-se de que seu passaporte está válido, obtenha vistos se necessário e faça cópias dos documentos importantes.</p>
            </div>

            <div class="tip-card">
                <span class="icon">💰</span>
                <h3>Controle de Gastos</h3>
                <p>Defina um orçamento realista, use cartões de débito/crédito seguros e mantenha algum dinheiro de emergência em espécie.</p>
            </div>

            <div class="tip-card">
                <span class="icon">🏥</span>
                <h3>Saúde e Seguro</h3>
                <p>Verifique se você precisa de vacinas, contrate seguro viagem e leve medicamentos básicos em uma bolsa de primeiros socorros.</p>
            </div>

            <div class="tip-card">
                <span class="icon">📱</span>
                <h3>Conectividade</h3>
                <p>Considere um plano internacional de dados, faça download de mapas offline e compartilhe sua localização com amigos.</p>
            </div>

            <div class="tip-card">
                <span class="icon">🗺️</span>
                <h3>Pesquisa de Destino</h3>
                <p>Leia guias de viagem, veja fotos e vídeos, verifique avaliações de hotéis e restaurantes antes de sua viagem.</p>
            </div>

            <div class="tip-card">
                <span class="icon">🎫</span>
                <h3>Compre Ingressos com Antecedência</h3>
                <p>Reserve ingressos para atrações populares online para pular filas e frequentemente obter descontos especiais.</p>
            </div>
        </div>
    </section>

    <!-- Guias de Destinos -->
    <section class="prices-section">
        <h3>🌴 Guias por Destino</h3>
        <p style="color: #666; margin-bottom: 25px;">Informações específicas sobre os destinos mais populares</p>

        <div class="destination-card">
            <h4>🏖️ Rio de Janeiro</h4>
            <p>A cidade maravilhosa oferece praias incríveis, montanhas e vida noturna vibrante. Não deixe de visitar o Cristo Redentor, Pão de Açúcar e as praias de Copacabana e Ipanema.</p>
            <div class="details">
                <div class="detail-item">
                    <strong>Melhor Época:</strong> Abril a Junho (Outono)
                </div>
                <div class="detail-item">
                    <strong>Transporte:</strong> Metrô, ônibus, táxis
                </div>
                <div class="detail-item">
                    <strong>Moeda:</strong> Real Brasileiro (R$)
                </div>
                <div class="detail-item">
                    <strong>Idioma:</strong> Português Brasileiro
                </div>
            </div>
        </div>

        <div class="destination-card">
            <h4>🌴 Bahia - Destinos Paradisíacos</h4>
            <p>Com as mais belas praias do país, Bahia oferece clima tropical, água quente o ano todo, comida deliciosa e cultura vibrante.</p>
            <div class="details">
                <div class="detail-item">
                    <strong>Melhor Época:</strong> Setembro a Março
                </div>
                <div class="detail-item">
                    <strong>Praias:</strong> Porto Seguro, Maragipe, Tinhare
                </div>
                <div class="detail-item">
                    <strong>Moeda:</strong> Real Brasileiro (R$)
                </div>
                <div class="detail-item">
                    <strong>Dica:</strong> Experimente comida baiana
                </div>
            </div>
        </div>

        <div class="destination-card">
            <h4>🌳 Amazonas - Ecoturismo</h4>
            <p>A maior floresta tropical do mundo oferece aventura, biodiversidade única e experiências na natureza. Visite Manaus e explore os rios.</p>
            <div class="details">
                <div class="detail-item">
                    <strong>Melhor Época:</strong> Junho a Dezembro (Seco)
                </div>
                <div class="detail-item">
                    <strong>Principal Cidade:</strong> Manaus
                </div>
                <div class="detail-item">
                    <strong>Atividades:</strong> Cruzeiros fluviais
                </div>
                <div class="detail-item">
                    <strong>Flora/Fauna:</strong> Diversidade única
                </div>
            </div>
        </div>

        <div class="destination-card">
            <h4>🏔️ Sul do Brasil - Aventura</h4>
            <p>Montanhas, cânions, vinhedos e cidades coloniais. Perfeito para trilhas, esportes radicais e gastronomia.</p>
            <div class="details">
                <div class="detail-item">
                    <strong>Melhor Época:</strong> Outubro a Abril
                </div>
                <div class="detail-item">
                    <strong>Cidades Principais:</strong> Porto Alegre, Florianópolis
                </div>
                <div class="detail-item">
                    <strong>Atrações:</strong> Cânion, praias, vinhedos
                </div>
                <div class="detail-item">
                    <strong>Gastronomia:</strong> Churrasco, vinhos
                </div>
            </div>
        </div>

        <div class="destination-card">
            <h4>🏛️ Minas Gerais - Histórico e Cultural</h4>
            <p>Cidades coloniais preservadas, ricas em história, arte e gastronomia. Ouro Preto é patrimônio da humanidade.</p>
            <div class="details">
                <div class="detail-item">
                    <strong>Melhor Época:</strong> Abril a Setembro
                </div>
                <div class="detail-item">
                    <strong>Cidades Históricas:</strong> Ouro Preto, Tiradentes
                </div>
                <div class="detail-item">
                    <strong>Atrações:</strong> Igrejas, museus, teatros
                </div>
                <div class="detail-item">
                    <strong>Gastronomia:</strong> Comida mineira tradicional
                </div>
            </div>
        </div>
    </section>

    <!-- Dicas Adicionais -->
    <section class="companies-section">
        <h3>🎯 Dicas Avançadas</h3>
        <p style="color: #666; margin-bottom: 25px;">Para viajantes experientes que querem economizar e aproveitar ao máximo</p>

        <div class="stats-section">
            <div class="stat-card">
                <div class="number">30%</div>
                <div class="label">Economia com Reserva Antecipada</div>
            </div>
            <div class="stat-card">
                <div class="number">24hrs</div>
                <div class="label">Melhor Momento para Buscar Voos</div>
            </div>
            <div class="stat-card">
                <div class="number">3-4</div>
                <div class="label">Meses para Planejar</div>
            </div>
            <div class="stat-card">
                <div class="number">100+</div>
                <div class="label">Destinos Disponíveis</div>
            </div>
        </div>
    </section>

</main>

<footer>
    <p>&copy; 2025 Portal Premium de Viagens - Dicas e Guias Completos</p>
</footer>

</body>
</html>
