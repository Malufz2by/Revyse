<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Planos</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --color-primary: #1EA0FF;
            --color-secondary: #444;
            --color-light: #eaf4ff;
            --color-dark: #000;
            --color-gray: #555;
            --color-white: #fff;
            --border-radius: 16px;
            --shadow: 0 15px 30px rgba(0,0,0,0.12);
        }
        
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background: var(--color-white);
            color: var(--color-dark);
            text-align: center;
            padding: 20px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        /* Botão de fechar simplificado */
        .close-btn {
            position: absolute;
            top: 30px;
            right: 30px;
            cursor: pointer;
            font-size: 28px;
            font-weight: 300;
            z-index: 10;
            text-decoration: none;
            color: #999;
            transition: color 0.2s;
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .close-btn:hover {
            color: #333;
        }

        /* Título principal */
        h1 {
            font-size: 32px;
            margin: 20px 0 40px;
            font-weight: 800;
            color: #222;
        }

        /* Contêiner de planos */
        .planos {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 20px;
            max-width: 1400px;
            margin: 0 auto 60px;
            flex-wrap: wrap;
            padding: 0 20px;
        }

        /* Card base */
        .card {
            position: relative;
            flex: 1;
            min-width: 380px;
            max-width: 420px;
            background: var(--color-white);
            border: 2px solid #E5E5E5;
            border-radius: var(--border-radius);
            padding: 35px 30px 100px;
            box-sizing: border-box;
            text-align: left;
            transition: transform 0.3s, box-shadow 0.3s;
            display: flex;
            flex-direction: column;
            height: 650px; /* Altura fixa para todos os cards */
        }

        .card:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow);
        }

        /* Card do meio destacado e maior */
        .card--essencial {
            min-width: 420px;
            max-width: 460px;
            background: var(--color-light);
            border: 2px solid var(--color-primary);
            z-index: 2;
            box-shadow: var(--shadow);
            padding: 45px 35px 110px;
            height: 700px; /* Card mais alto */
            margin: 0 -5px;
        }

        /* Badge de destaque */
        .badge {
            position: absolute;
            top: -12px;
            right: 20px;
            background: var(--color-primary);
            color: var(--color-white);
            padding: 8px 20px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 700;
            box-shadow: 0 4px 10px rgba(30, 160, 255, 0.3);
        }

        /* Títulos e preços */
        .card h3 {
            margin: 0 0 15px 0;
            font-size: 26px;
            font-weight: 800;
            color: var(--color-dark);
        }

        .card--essencial h3 {
            font-size: 28px; /* Título maior no card essencial */
        }

        .card .price {
            font-size: 28px;
            font-weight: 800;
            margin-bottom: 30px;
            color: var(--color-dark);
        }

        .card--essencial .price {
            font-size: 32px; /* Preço maior no card essencial */
        }

        .card .price span {
            font-size: 16px;
            font-weight: 500;
            color: #666;
        }

        /* Lista de recursos */
        .card ul {
            list-style: none;
            padding: 0;
            margin: 0 0 25px 0;
            flex-grow: 1;
        }

        .card ul li {
            margin-bottom: 15px;
            padding-left: 32px;
            position: relative;
            font-size: 16px;
            line-height: 1.5;
        }

        .card--essencial ul li {
            font-size: 17px; /* Texto ligeiramente maior no card essencial */
        }

        .card ul li::before {
            content: "✓";
            position: absolute;
            left: 0;
            color: var(--color-primary);
            font-weight: bold;
            font-size: 18px;
        }

        /* Botão */
        .card .cta {
            position: absolute;
            bottom: 30px;
            left: 30px;
            right: 30px;
            text-align: center;
            padding: 16px 0;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 700;
            color: var(--color-white);
            transition: all 0.3s;
            border: none;
            cursor: pointer;
            font-size: 17px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }

        .card--essencial .cta {
            padding: 18px 0; /* Botão maior no card essencial */
            font-size: 18px;
        }

        .card .cta:hover {
            opacity: 0.92;
            transform: translateY(-3px);
            box-shadow: 0 6px 15px rgba(0,0,0,0.2);
        }

        /* Cores específicas dos botões */
        .card--gratis .cta {
            background: var(--color-gray);
        }

        .card--essencial .cta {
            background: var(--color-primary);
        }

        .card--plus .cta {
            background: var(--color-secondary);
        }

        /* Destaques visuais */
        .card--essencial h3,
        .card--essencial .price {
            color: var(--color-primary);
        }

        /* Responsividade */
        @media (max-width: 1200px) {
            .planos {
                flex-direction: column;
                align-items: center;
                gap: 30px;
            }

            .card {
                width: 100%;
                max-width: 600px;
                margin: 0 !important;
                height: auto; /* Altura automática em mobile */
                min-height: 650px;
            }

            .card--essencial {
                min-width: unset;
                width: 100%;
                max-width: 650px;
                margin: 0 !important;
                order: -1;
                height: auto;
                min-height: 700px;
            }
        }

        @media (max-width: 680px) {
            .card {
                min-width: unset;
                width: 100%;
                padding: 25px 20px 90px;
                min-height: 600px;
            }
            
            .card--essencial {
                padding: 35px 25px 100px;
                min-height: 650px;
            }
            
            .card h3 {
                font-size: 22px;
            }
            
            .card--essencial h3 {
                font-size: 24px;
            }
            
            .card .price {
                font-size: 24px;
            }
            
            .card--essencial .price {
                font-size: 26px;
            }
            
            .card ul li {
                font-size: 15px;
            }
            
            .card--essencial ul li {
                font-size: 16px;
            }
            
            .card .cta {
                left: 20px;
                right: 20px;
                bottom: 25px;
            }
            
            .close-btn {
                top: 15px;
                right: 15px;
                font-size: 24px;
            }
        }
    </style>
</head>
<body>
    <a href="index.php" class="close-btn">×</a>
    
    <h1>Escolha seu plano</h1>
    
    <div class="planos">
        <!-- Plano Grátis -->
        <div class="card card--gratis">
            <h3>Grátis</h3>
            <div class="price">R$0<span>/mês</span></div>
            <ul>
                <li>Cadastro de até 1 veículo</li>
                <li>Diagnóstico preventivo básico</li>
                <li>Cálculo básico de manutenção (óleo, pneus, pastilhas)</li>
                <li>Alertas simples de manutenção</li>
                <li>Histórico básico de manutenções</li>
                <li>Acesso ao suporte via FAQ</li>
            </ul>
            <button class="cta">Começar agora</button>
        </div>
        
        <!-- Plano Essencial -->
        <div class="card card--essencial">
            <div class="badge">POPULAR</div>
            <h3>Essencial</h3>
            <div class="price">R$39,90<span>/mês</span></div>
            <ul>
                <li>Cadastro de até 3 veículos</li>
                <li>Diagnóstico preventivo inteligente</li>
                <li>Cálculo detalhado de manutenção (óleo, pastilhas, pneus, filtros, indicação)</li>
                <li>Alertas automáticas por tipo de manutenção</li>
                <li>Exportação de histórico em PDF ou relatório</li>
                <li>Suporte via formulário ou e-mail</li>
            </ul>
            <button class="cta">Assinar essencial</button>
        </div>
        
        <!-- Plano Plus -->
        <div class="card card--plus">
            <h3>Plus</h3>
            <div class="price">R$59,90<span>/mês</span></div>
            <ul>
                <li>Cadastro ilimitado de veículos</li>
                <li>Diagnóstico preventivo avançado</li>
                <li>Cálculo avançado de manutenção (óleo, pastilhas, pneus, filtros, indicação, correias, velas, amortecedores, bateria, embreagem)</li>
                <li>Alertas e notificações personalizadas</li>
                <li>Gráficos de consumo e custo de manutenção por veículo</li>
                <li>Suporte prioritário 24/7</li>
                <li>Acesso a duas automotivas dentro do app</li>
            </ul>
            <button class="cta">Assinar plus</button>
        </div>
    </div>

    <script>
        // Adicionando interatividade aos botões
        document.querySelectorAll('.cta').forEach(button => {
            button.addEventListener('click', function() {
                const planName = this.closest('.card').querySelector('h3').textContent;
                alert(`Você selecionou o plano ${planName}! Em uma implementação real, isso redirecionaria para o processo de assinatura.`);
            });
        });
    </script>
</body>
</html>