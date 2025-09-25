<?php
session_start();

// Se o usuário não estiver logado, redireciona para login
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

// Pega nome do usuário (se você estiver salvando isso na sessão ao logar)
$nomeUsuario = $_SESSION['nome_usuario'] ?? "Usuário";
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Bem-vindo - Revyse</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            background-color: #f5f7fa;
            color: #333;
            line-height: 1.6;
        }

        nav {
            background-color: #fff;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .navbar-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1200px;
            margin: 0 auto;
            padding: 15px 20px;
        }

        .logo img {
            height: 40px;
        }

        .nav-links {
            display: flex;
            list-style: none;
        }

        .nav-links li {
            margin: 0 15px;
        }

        .nav-links a {
            text-decoration: none;
            color: #333;
            font-weight: 500;
            transition: color 0.3s;
        }

        .nav-links a:hover {
            color: #000;
        }

        .nav-actions a {
            text-decoration: none;
            background-color: #000;
            color: white;
            padding: 10px 20px;
            border-radius: 5px;
            font-weight: 500;
            transition: background-color 0.3s;
        }

        .nav-actions a:hover {
            background-color: #333;
        }

        .hero {
            position: relative;
            padding: 80px 20px;
            overflow: hidden;
        }

        .hero-video-bg {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            overflow: hidden;
        }

        .hero-video-bg video {
            width: 100%;
            height: 100%;
            object-fit: cover;
            opacity: 0.15;
        }

        .hero-container {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
        }

        .hero-text {
            flex: 1;
            min-width: 300px;
            padding: 20px;
        }

        .hero-text h1 {
            font-size: 2.5rem;
            margin-bottom: 20px;
            color: #000;
        }

        .hero-description {
            font-size: 1.2rem;
            margin-bottom: 30px;
            color: #444;
        }

        .hero-button {
            display: inline-block;
            background-color: #000;
            color: white;
            padding: 12px 25px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: 500;
            transition: background-color 0.3s;
        }

        .hero-button:hover {
            background-color: #333;
        }

        .hero-image {
            flex: 1;
            min-width: 300px;
            text-align: center;
            padding: 20px;
        }

        .hero-image img {
            max-width: 100%;
            height: auto;
        }

        /* Seção Recursos */
        .features-section {
            padding: 60px 20px;
            background-color: #fff;
        }

        .features-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .features-title {
            text-align: center;
            margin-bottom: 50px;
            font-size: 2rem;
            color: #000;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
        }

        .feature-box {
            background: white;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            transition: transform 0.3s, box-shadow 0.3s;
            text-align: center;
        }

        .feature-box:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.12);
        }

        .feature-icon {
            font-size: 2.5rem;
            margin-bottom: 20px;
            color: #000; /* AGORA PRETO */
        }

        .feature-title {
            font-size: 1.4rem;
            margin-bottom: 15px;
            color: #333;
        }

        .feature-description {
            color: #666;
            margin-bottom: 20px;
        }

        .feature-link {
            display: inline-block;
            color: #000;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s;
        }

        .feature-link:hover {
            color: #444;
        }

        @media (max-width: 768px) {
            .navbar-container {
                flex-direction: column;
            }
            
            .nav-links {
                margin: 15px 0;
            }
            
            .hero-container {
                flex-direction: column;
            }
            
            .features-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

<nav>
  <div class="navbar-container">
    <div class="logo">
      <img src="img/index/REVYSE.jpg" alt="REVYSE">
    </div>

    <ul class="nav-links">
      <li><a href="index.php">Página Inicial</a></li>
      <li><a href="#recursos">Recursos</a></li>
      <li><a href="#planos">Planos</a></li>
      <li><a href="#suporte">Suporte</a></li>
    </ul>

    <div class="nav-actions">
      <a href="logout.php" class="index-login-button">Sair</a>
    </div>
  </div>
</nav>

<section class="hero"> 
  <div class="hero-video-bg">
    <video autoplay muted loop playsinline>
      <source src="background/fundo principal.mp4" type="video/mp4">
    </video>
  </div>

  <div class="hero-container">
    <div class="hero-text">
      <h1>Bem-vindo, <?= htmlspecialchars($nomeUsuario) ?>!</h1>
      <p class="hero-description">
        Você agora faz parte do projeto <b>Revyse</b>.<br>
        Aproveite os recursos exclusivos para manter seu carro sempre seguro e monitorado.
      </p>
      <div style="margin-top: 20px;">
        <a href="index.php" class="hero-button">Ir para Página Inicial</a>
      </div>
    </div>   
    <div class="hero-image">
      <img src="img/index/lampada certa.png">
    </div>
  </div>
</section>

<section class="features-section" id="recursos">
  <div class="features-container">
    <h2 class="features-title">Nossos Recursos Exclusivos</h2>
    
    <div class="features-grid">
      <div class="feature-box"><div class="feature-icon"><i class="fas fa-shield-alt"></i></div><h3 class="feature-title">Segurança Preventiva</h3><p class="feature-description">Diagnósticos inteligentes que identificam falhas antes mesmo de acontecerem.</p></div>
      <div class="feature-box"><div class="feature-icon"><i class="fas fa-chart-line"></i></div><h3 class="feature-title">Confiabilidade Total</h3><p class="feature-description">Dados precisos e manutenção preventiva que garantem mais confiança ao dirigir.</p></div>
      <div class="feature-box"><div class="feature-icon"><i class="fas fa-calendar-check"></i></div><h3 class="feature-title">Praticidade no Dia a Dia</h3><p class="feature-description">Tudo em uma única plataforma para você cuidar do carro sem preocupações.</p></div>
      <div class="feature-box"><div class="feature-icon"><i class="fas fa-bell"></i></div><h3 class="feature-title">Alertas Inteligentes</h3><p class="feature-description">Notificações em tempo real sobre condições do veículo que exigem atenção.</p></div>
      <div class="feature-box"><div class="feature-icon"><i class="fas fa-map-marker-alt"></i></div><h3 class="feature-title">Rastreamento Avançado</h3><p class="feature-description">Monitore a localização do seu veículo em tempo real com precisão.</p></div>
      <div class="feature-box"><div class="feature-icon"><i class="fas fa-history"></i></div><h3 class="feature-title">Histórico Detalhado</h3><p class="feature-description">Acesse todo o histórico de manutenções e diagnósticos do seu veículo.</p></div>
      <div class="feature-box"><div class="feature-icon"><i class="fas fa-tools"></i></div><h3 class="feature-title">Manutenção Preditiva</h3><p class="feature-description">Sistema avançado que prevê quando seu veículo precisará de manutenção.</p></div>
      <div class="feature-box"><div class="feature-icon"><i class="fas fa-gas-pump"></i></div><h3 class="feature-title">Otimização de Combustível</h3><p class="feature-description">Analise e melhore o consumo de combustível do seu veículo.</p></div>
      <div class="feature-box"><div class="feature-icon"><i class="fas fa-lock"></i></div><h3 class="feature-title">Proteção Contra Roubo</h3><p class="feature-description">Recursos avançados de segurança para proteger seu veículo contra furtos.</p></div>
    </div>
  </div>
</section>

</body>
</html>
