<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Revyse - Sistema de Manutenção Preventiva Veicular</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter&display=swap">
    <style>
        :root {
            --color-primary: #1EA0FF;
            --color-primary-dark: #0d8de0;
            --color-secondary: #444;
            --color-light: #eaf4ff;
            --color-dark: #222;
            --color-gray: #555;
            --color-white: #fff;
            --border-radius: 12px;
            --shadow: 0 10px 25px rgba(0,0,0,0.1);
            --transition: all 0.3s ease;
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
            line-height: 1.6;
        }

                
        .navbar-container {
        display: flex;
        align-items: center;
        justify-content: space-around;
        padding: 10px 5%;
        flex-wrap: wrap;
        font-weight: bolder;
        font-size: large;
        background-color: #ffffff;
        }

        .logo img {
        height: clamp(40px, 5vw, 50px);
        width: auto;
        display: flex;
        }

        .nav-links {
        display: flex;
        list-style: none;
        gap: clamp(10px, 2vw, 20px);
        }

        .nav-links li a {
        text-decoration: none;
        color: black;
        font-size: clamp(0.9rem, 1.5vw, 1rem);
        }

        .nav-actions {
        display: flex;
        align-items: center;
        gap: clamp(5px, 1.5vw, 10px);
        }

        .index-cadastro-button {
        padding: clamp(8px, 1vw, 10px);
        color: black;
        text-decoration: none;
        font-size: clamp(0.9rem, 1.5vw, 1rem);
        }

        .index-login-button {
        padding: clamp(4px, 0.8vw, 5px) clamp(8px, 1.5vw, 10px);
        color: black;
        text-decoration: none;
        border-radius: 10px;
        background-color: transparent;
        border: 3px solid #0379b7;
        font-size: clamp(0.9rem, 1.5vw, 1rem);
        }


        /* Hero Section */
        .hero {
            padding: 150px 5% 100px;
            text-align: center;
            background: linear-gradient(135deg, #f5f9ff 0%, #e1efff 100%);
        }
        
        .hero h1 {
            font-size: 48px;
            font-weight: 800;
            margin-bottom: 20px;
            color: var(--color-dark);
        }
        
        .hero p {
            font-size: 20px;
            max-width: 700px;
            margin: 0 auto 40px;
            color: var(--color-gray);
        }
        
        .hero-buttons {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 30px;
        }
        
        .btn-secondary {
            background: transparent;
            color: var(--color-primary);
            border: 2px solid var(--color-primary);
        }
        
        .btn-secondary:hover {
            background: var(--color-primary);
            color: var(--color-white);
        }

        /* Sobre Section */
        .section {
            padding: 100px 5%;
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .section-title {
            text-align: center;
            margin-bottom: 60px;
        }
        
        .section-title h2 {
            font-size: 36px;
            font-weight: 700;
            color: var(--color-dark);
            margin-bottom: 15px;
        }
        
        .section-title p {
            font-size: 18px;
            color: var(--color-gray);
            max-width: 700px;
            margin: 0 auto;
        }
        
        .about-content {
            display: flex;
            align-items: center;
            gap: 50px;
        }
        
        .about-text {
            flex: 1;
        }
        
        .about-image {
            flex: 1;
            text-align: center;
        }
        
        .about-image img {
            max-width: 100%;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
        }
        
        .feature-list {
            margin-top: 30px;
        }
        
        .feature-list li {
            margin-bottom: 15px;
            display: flex;
            align-items: flex-start;
        }
        
        .feature-list i {
            color: var(--color-primary);
            margin-right: 15px;
            font-size: 20px;
            margin-top: 3px;
        }

        /* Recursos Section */
        .features {
            background: #f8fbff;
        }
        
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
        }
        
        .feature-card {
            background: var(--color-white);
            padding: 30px;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            transition: var(--transition);
        }
        
        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.1);
        }
        
        .feature-icon {
            width: 60px;
            height: 60px;
            background: var(--color-light);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
            color: var(--color-primary);
            font-size: 24px;
        }
        
        .feature-card h3 {
            font-size: 20px;
            margin-bottom: 15px;
            color: var(--color-dark);
        }
        
        .feature-card p {
            color: var(--color-gray);
        }

        /* Como Funciona Section */
        .how-works {
            text-align: center;
        }
        
        .steps {
            display: flex;
            justify-content: space-between;
            max-width: 1000px;
            margin: 0 auto;
            position: relative;
        }
        
        .steps::before {
            content: '';
            position: absolute;
            top: 40px;
            left: 0;
            right: 0;
            height: 2px;
            background: #e0e0e0;
            z-index: 1;
        }
        
        .step {
            position: relative;
            z-index: 2;
            background: var(--color-white);
            padding: 20px;
            width: 30%;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
        }
        
        .step-number {
            width: 40px;
            height: 40px;
            background: var(--color-primary);
            color: var(--color-white);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            font-weight: 700;
        }
        
        .step h3 {
            margin-bottom: 10px;
            font-size: 18px;
        }
        
        .step p {
            color: var(--color-gray);
            font-size: 14px;
        }

        /* Footer */
        footer {
            background: var(--color-dark);
            color: var(--color-white);
            padding: 60px 5% 30px;
            text-align: center;
        }
        
        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 40px;
            text-align: left;
        }
        
        .footer-column h3 {
            font-size: 18px;
            margin-bottom: 20px;
            color: var(--color-white);
        }
        
        .footer-column p, .footer-column a {
            color: #bbb;
            margin-bottom: 10px;
            display: block;
            text-decoration: none;
            transition: var(--transition);
        }
        
        .footer-column a:hover {
            color: var(--color-primary);
        }
        
        .social-links {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }
        
        .social-links a {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #333;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--color-white);
            transition: var(--transition);
        }
        
        .social-links a:hover {
            background: var(--color-primary);
            transform: translateY(-3px);
        }
        
        .copyright {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #444;
            color: #999;
            font-size: 14px;
        }

        /* Responsividade */
        @media (max-width: 768px) {
            .navbar {
                flex-direction: column;
                padding: 15px;
            }
            
            .nav-links {
                margin-top: 20px;
                flex-direction: column;
                align-items: center;
            }
            
            .nav-links li {
                margin: 10px 0;
            }
            
            .hero {
                padding: 180px 5% 80px;
            }
            
            .hero h1 {
                font-size: 36px;
            }
            
            .hero p {
                font-size: 18px;
            }
            
            .hero-buttons {
                flex-direction: column;
                align-items: center;
            }
            
            .about-content {
                flex-direction: column;
            }
            
            .steps {
                flex-direction: column;
                align-items: center;
            }
            
            .steps::before {
                display: none;
            }
            
            .step {
                width: 100%;
                margin-bottom: 30px;
            }
            
            .footer-content {
                text-align: center;
            }
            
            .social-links {
                justify-content: center;
            }
        }
    </style>
</head>
<body>

<nav>
  <div class="navbar-container">
    <div class="logo">
      <a href="index.php">
        <img src="img/index/REVYSE.jpg" alt="REVYSE">
      </a>
    </div>
    <ul class="nav-links">
      <li><a href="recursos.php">Recursos</a></li>
      <li><a href="planos.php">Planos</a></li>
      <li><a href="suporte.php">Suporte</a></li>
    </ul>
    <div class="nav-actions">
      <a href="cadastro.php" class="index-cadastro-button">Cadastro</a>
      <a href="login.php" class="index-login-button">Login</a>
    </div>
  </div>
</nav>

    <!-- Hero Section -->
    <section class="hero">
        <h1>Cuide do seu carro com inteligência</h1>
        <p>O Revyse é seu assistente pessoal para manutenção preventiva veicular, alertando você sobre tudo que seu carro precisa, no momento certo.</p>
        <div class="hero-buttons">
            <a href="planos.php" class="btn">Começar Agora</a>
            <a href="#sobre" class="btn btn-secondary">Saiba Mais</a>
        </div>
    </section>

    <!-- Sobre Section -->
    <section id="sobre" class="section">
        <div class="section-title">
            <h2>O que é o Revyse?</h2>
            <p>Um projeto inovador desenvolvido como TCC do 3º ano do Ensino Médio</p>
        </div>
        <div class="about-content">
            <div class="about-text">
                <p>O Revyse é um sistema inteligente de gestão de manutenção preventiva para veículos. Desenvolvido como projeto de TCC, nossa plataforma ajuda proprietários de carros a manterem seus veículos em perfeito estado, evitando surpresas desagradáveis e gastos desnecessários.</p>
                
                <p>Através de um cadastro simples onde você informa os dados do seu veículo, o Revyse calcula automaticamente quando serão necessárias as próximas manutenções, baseando-se nas especificações do fabricante e nas condições de uso do seu carro.</p>
                
                <ul class="feature-list">
                    <li><i class="fas fa-check-circle"></i> Sistema de alertas para manutenções preventivas</li>
                    <li><i class="fas fa-check-circle"></i> Controle completo do histórico do veículo</li>
                    <li><i class="fas fa-check-circle"></i> Recomendações personalizadas para seu carro</li>
                    <li><i class="fas fa-check-circle"></i> Lembretes para troca de óleo, pneus, pastilhas e muito mais</li>
                </ul>
            </div>
            <div class="about-image">
                <img src="https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1w