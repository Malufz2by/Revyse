<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Revyse</title> 
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter&display=swap">
    <link rel="stylesheet" href="css/index.css">
    <style>

        /* Carrossel de Marcas */
        .carrossel-marcas {
            width: 100%;
            overflow: hidden;
            background: #f8f9fa;
            padding: 20px 0;
            border-top: 1px solid #e9ecef;
            border-bottom: 1px solid #e9ecef;
            position: relative;
        }
        
        .carrossel-container {
            display: flex;
            width: max-content;
            animation: scroll 30s linear infinite;
        }
        
        .marca-item {
            width: 200px;
            height: 100px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0 40px;
            flex-shrink: 0;
        }
        
        .marca-item img {
            max-width: 100%;
            max-height: 70px;
            filter: grayscale(100%);
            opacity: 0.7;
            transition: all 0.3s ease;
        }
        
        .marca-item img:hover {
            filter: grayscale(0%);
            opacity: 1;
            transform: scale(1.05);
        }
        
        @keyframes scroll {
            0% {
                transform: translateX(0);
            }
            100% {
                transform: translateX(-50%);
            }
        }

        /* Seções comuns */
        section {
            padding: 80px 20px;
        }

        .section-title {
            text-align: center;
            margin-bottom: 60px;
        }
        
        .section-title h2 {
            font-size: clamp(1.8rem, 4vw, 2.5rem);
            color: #181818;
            margin-bottom: 15px;
        }
        
        .section-title p {
            font-size: clamp(1rem, 2vw, 1.1rem);
            color: #555;
            max-width: 600px;
            margin: 0 auto;
        }

        /* Destaques */
        .revyse-destaques {
            background-color: #fff;
        }
        
        .destaques-container {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
        }
        
        .destaque-card {
            background: #fff;
            border-radius: 12px;
            padding: 40px 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: space-between;
            text-align: center;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            transition: transform 0.3s ease;
        }
        
        .destaque-card:hover {
            transform: translateY(-5px);
        }
        
        .destaque-card img {
            width: 70px;
            height: 70px;
            margin-bottom: 20px;
        }
        
        .destaque-card h3 {
            font-size: 1.4rem;
            margin-bottom: 15px;
            color: #181818;
        }
        
        .destaque-card p {
            font-size: 1rem;
            color: #555;
            margin-bottom: 20px;
            line-height: 1.6;
        }
        
        .destaque-card a {
            text-decoration: none;
            font-size: 1rem;
            font-weight: bold;
            color: #0379b7;
            transition: color 0.3s ease;
        }
        
        .destaque-card a:hover {
            color: #025a87;
        }

        .highlight-section {
          padding: 80px 10%;
          background: #f9f9f9;
        }

        .highlight-container {
          display: flex;
          align-items: center;
          justify-content: space-between;
          gap: 50px;
          flex-wrap: wrap;
        }

        .highlight-text {
          flex: 1;
          min-width: 300px;
        }

        .highlight-text h2 {
          font-size: 2.2rem;
          color: #222;
          margin-bottom: 20px;
        }

        .highlight-text p {
          font-size: 1.1rem;
          color: #555;
          margin-bottom: 30px;
          line-height: 1.6;
        }

        .highlight-button {
          display: inline-block;
          padding: 12px 24px;
          background: #0077ff;
          color: #fff;
          font-size: 1rem;
          font-weight: bold;
          border-radius: 8px;
          text-decoration: none;
          transition: 0.3s;
        }

        .highlight-button:hover {
          background: #005ec4;
        }

        .highlight-image {
          flex: 1;
          min-width: 300px;
          text-align: center;
        }

        .highlight-image img {
          max-width: 100%;
          border-radius: 12px;
          box-shadow: 0 6px 18px rgba(0, 0, 0, 0.15);
        }


        /* Depoimentos */
        .depoimentos {
            background-color: #fff;
        }
        
        .depoimentos-container {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
        }
        
        .depoimento-card {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }
        
        .depoimento-texto {
            font-style: italic;
            margin-bottom: 20px;
            color: #555;
            line-height: 1.6;
        }
        
        .cliente-info {
            display: flex;
            align-items: center;
        }
        
        .cliente-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            margin-right: 15px;
            background-color: #0379b7;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 1.2rem;
        }
        
        .cliente-nome {
            font-weight: bold;
            color: #181818;
        }

        /* CTA Final */
        .cta-final {
            background: linear-gradient(to right, #0379b7, #025a87);
            color: white;
            text-align: center;
        }
        
        .cta-content {
            max-width: 800px;
            margin: 0 auto;
        }
        
        .cta-content h2 {
            font-size: clamp(1.8rem, 4vw, 2.5rem);
            margin-bottom: 20px;
        }
        
        .cta-content p {
            font-size: clamp(1rem, 2vw, 1.1rem);
            margin-bottom: 30px;
            opacity: 0.9;
        }
        
        .cta-buttons {
            display: flex;
            justify-content: center;
            gap: 20px;
            flex-wrap: wrap;
        }
        
        .cta-button {
            padding: 15px 30px;
            border-radius: 6px;
            font-weight: bold;
            transition: all 0.3s;
        }
        
        .cta-button.primario {
            background-color: white;
            color: #0379b7;
        }
        
        .cta-button.secundario {
            background-color: transparent;
            color: white;
            border: 2px solid white;
        }
        
        .cta-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        /* Footer */
        footer {
            background-color: #181818;
            color: white;
            padding: 60px 20px 30px;
        }
        
        .footer-container {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 40px;
        }
        
        .footer-col h3 {
            font-size: 1.2rem;
            margin-bottom: 20px;
            color: #fff;
        }
        
        .footer-col p, .footer-col ul {
            color: #ccc;
        }
        
        .footer-col ul {
            list-style: none;
        }
        
        .footer-col ul li {
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .footer-col ul li a {
            color: #ccc;
            transition: color 0.3s;
        }
        
        .footer-col ul li a:hover {
            color: white;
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
            transition: background 0.3s;
        }
        
        .social-links a:hover {
            background: #0379b7;
        }
        
        .footer-bottom {
            max-width: 1200px;
            margin: 40px auto 0;
            padding-top: 20px;
            border-top: 1px solid #333;
            text-align: center;
            color: #ccc;
            font-size: 0.9rem;
        }


                .highlight-section {
            padding: 100px 5%;
            background: linear-gradient(135deg, #f9f9f9 0%, #ffffff 100%);
            position: relative;
            overflow: hidden;
        }
        
        .highlight-section::before {
            content: '';
            position: absolute;
            top: -100px;
            right: -100px;
            width: 300px;
            height: 300px;
            background: linear-gradient(135deg, rgba(0, 119, 255, 0.1) 0%, rgba(136, 96, 255, 0.1) 100%);
            border-radius: 50%;
            z-index: 0;
        }
        
        .highlight-section::after {
            content: '';
            position: absolute;
            bottom: -100px;
            left: -100px;
            width: 400px;
            height: 400px;
            background: linear-gradient(135deg, rgba(136, 96, 255, 0.1) 0%, rgba(0, 119, 255, 0.1) 100%);
            border-radius: 50%;
            z-index: 0;
        }
        
        .highlight-container {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 60px;
            flex-wrap: wrap;
            max-width: 1200px;
            margin: 0 auto;
            position: relative;
            z-index: 2;
        }
        
        .highlight-text {
            flex: 1;
            min-width: 300px;
            animation: fadeInUp 0.8s ease-out;
        }
        
        .highlight-text h2 {
            font-size: 2.8rem;
            font-weight: 700;
            color: #222;
            margin-bottom: 25px;
            line-height: 1.2;
            background: linear-gradient(135deg, #0077ff 0%, #3e09deff 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .highlight-text p {
            font-size: 1.2rem;
            color: #555;
            margin-bottom: 40px;
            line-height: 1.7;
            font-weight: 400;
        }
        
        .highlight-button {
            display: inline-block;
            padding: 16px 32px;
            background: linear-gradient(135deg, #0077ff 0%, #4b1bd8ff 100%);
            color: #fff;
            font-size: 1.1rem;
            font-weight: 600;
            border-radius: 12px;
            text-decoration: none;
            transition: all 0.4s ease;
            box-shadow: 0 4px 15px rgba(0, 119, 255, 0.3);
            position: relative;
            overflow: hidden;
        }
        
        .highlight-button::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent);
            transition: all 0.6s ease;
        }
        
        .highlight-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0, 119, 255, 0.4);
        }
        
        .highlight-button:hover::before {
            left: 100%;
        }
        
        .highlight-image {
            flex: 1;
            min-width: 300px;
            text-align: center;
            position: relative;
            animation: fadeInRight 0.8s ease-out;
        }
        
        .highlight-image::before {
            content: '';
            position: absolute;
            top: -20px;
            left: -20px;
            right: 20px;
            bottom: 20px;
            background: linear-gradient(135deg, #0077ff 0%, #3a05d7ff 100%);
            border-radius: 20px;
            z-index: -1;
            opacity: 0.2;
        }
        
        .highlight-image img {
            max-width: 100%;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            transition: all 0.5s ease;
            transform: perspective(1000px) rotateY(-5deg) rotateX(5deg);
        }
        
        .highlight-image:hover img {
            transform: perspective(1000px) rotateY(0) rotateX(0);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes fadeInRight {
            from {
                opacity: 0;
                transform: translateX(30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        
        /* Responsividade */
        @media (max-width: 992px) {
            .highlight-container {
                flex-direction: column;
                text-align: center;
            }
            
            .highlight-text {
                padding: 0 20px;
            }
            
            .highlight-text h2 {
                font-size: 2.4rem;
            }
            
            .highlight-image {
                margin-top: 40px;
            }
            
            .highlight-image img {
                transform: none;
            }
            
            .highlight-image:hover img {
                transform: none;
            }
        }
        
        @media (max-width: 576px) {
            .highlight-section {
                padding: 70px 5%;
            }
            
            .highlight-text h2 {
                font-size: 2rem;
            }
            
            .highlight-text p {
                font-size: 1rem;
            }
        }

        /* Responsividade */
        @media (max-width: 992px) {
            .hero-container {
                flex-direction: column;
                text-align: center;
            }
            
            .hero-text {
                margin-bottom: 40px;
            }
            
            .hero-form {
                justify-content: center;
                margin: 0 auto 40px;
            }
            
            .destaques-container {
                grid-template-columns: 1fr;
            }

            .navbar-container {
                flex-direction: column;
                gap: 15px;
                padding: 15px 5%;
            }
        }
        
        @media (max-width: 768px) {
            .nav-links {
                gap: 15px;
            }
            
            .section-title h2 {
                font-size: 2rem;
            }

            .hero {
                padding: 100px 20px 50px;
                margin-top: 70px;
            }

            .hero-text h1 {
                white-space: normal;
            }
        }
        
        @media (max-width: 576px) {
            .hero {
                height: auto;
            }
            
            .hero-form {
                flex-direction: column;
            }
            
            .hero-form input, .hero-form button {
                width: 100%;
                position: static;
                transform: none;
                border-radius: 6px;
                margin-top: 10px;
            }
            
            .nav-links {
                flex-wrap: wrap;
                justify-content: center;
            }
            
            .cta-buttons {
                flex-direction: column;
            }

            .marca-item {
                width: 150px;
                padding: 0 20px;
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

<section class="hero">
  <div class="hero-video-bg">
    <video autoplay muted loop playsinline>
      <source src="background/fundo principal.mp4" type="video/mp4">
    </video>
  </div>
  <div class="hero-container">
    <div class="hero-text">
      <h1>Não espere o problema chegar.<br>
        A Revyse elimina ameaças antes<br> delas nascerem!</h1>
      <p class="hero-description">Pare de se preocupar com surpresas desagradáveis. Na Revyse, combinamos diagnósticos inteligentes e manutenção preventiva avançada para agir como um sexto sentido do seu carro, neutralizando falhas antes mesmo delas surgirem. Segurança automotiva que você sente no dia a dia!</p>
      <form class="hero-form">
        <input type="email" id="email" name="email" placeholder="E-mail" required>
        <button type="submit">Comece Agora!</button>
      </form>
    </div>   
    <div class="hero-image">
      <img src="img/index/lampada certa.png" alt="Solução inteligente Revyse">
    </div>
  </div>
</section>

<div class="carrossel-marcas">
    <div class="carrossel-container">
        <div class="marca-item"><img src="img/marcas/bmw.png" alt="BMW"></div>
        <div class="marca-item"><img src="img/marcas/ford.png" alt="Ford"></div>
        <div class="marca-item"><img src="img/marcas/audi.png" alt="Audi"></div>
        <div class="marca-item"><img src="img/marcas/mercedes.png" alt="Mercedes-Benz"></div>
        <div class="marca-item"><img src="img/marcas/Volkswagen1.png" alt="Volkswagen"></div>
        <div class="marca-item"><img src="img/marcas/toyota.png" alt="Toyota"></div>
        <div class="marca-item"><img src="img/marcas/honda.png" alt="Honda"></div>
        <div class="marca-item"><img src="img/marcas/nissan.png" alt="nissan"></div>
        <div class="marca-item"><img src="img/marcas/hyundai.png" alt="hyundai"></div>
        <div class="marca-item"><img src="img/marcas/chevrolet.png" alt="chevrolet"></div>
    </div>
</div>

<section class="revyse-destaques">
  <div class="section-title">
    <h2>Por que escolher a Revyse?</h2>
    <p>Oferecemos soluções inteligentes para manter seu veículo sempre seguro e confiável</p>
  </div>
  <div class="destaques-container">
    <div class="destaque-card">
      <img src="img/icones/escudo.png" alt="Segurança Preventiva">
      <h3>Segurança Preventiva</h3>
      <p>Diagnósticos inteligentes que identificam falhas antes mesmo de acontecerem.</p>
      <a href="#recursos">Saiba mais →</a>
    </div>
    <div class="destaque-card">
      <img src="img/icones/garantia.png" alt="Confiabilidade Total">
      <h3>Confiabilidade Total</h3>
      <p>Dados precisos e manutenção preventiva que garantem mais confiança ao dirigir.</p>
      <a href="#planos">Ver planos →</a>
    </div>
    <div class="destaque-card">
      <img src="img/icones/pratica.png" alt="Praticidade no dia a dia">
      <h3>Praticidade no Dia a Dia</h3>
      <p>Tudo em uma única plataforma para você cuidar do carro sem preocupações.</p>
      <a href="#suporte">Começar agora →</a>
    </div>
  </div>
</section>

 <section class="highlight-section">
        <div class="highlight-container">
            <div class="highlight-text">
                <h2>Transforme sua experiência digital</h2>
                <p>
                    Com a REVYSE, você tem acesso a ferramentas incríveis que vão ajudar a
                    organizar, crescer e alcançar seus objetivos de forma prática e moderna.
                </p>
                <a href="planos.php" class="highlight-button">Conheça nossos planos</a>
            </div>
            <div class="highlight-image">
                <img src="img/index/landing-highlight.png" alt="Plataforma REVYSE">
            </div>
        </div>
  </section>

<section class="depoimentos">
  <div class="section-title">
    <h2>O que nossos clientes dizem</h2>
    <p>Confira experiências reais de quem já usa a Revyse</p>
  </div>
  <div class="depoimentos-container">
    <div class="depoimento-card">
      <p class="depoimento-texto">"A Revyse detectou um problema no meu motor que eu nem sabia que existia. Economizei milhares de reais em reparos!"</p>
      <div class="cliente-info">
        <div class="cliente-avatar">M</div>
        <div>
          <div class="cliente-nome">Marcos Silva</div>
          <div>Honda Civic 2020</div>
        </div>
      </div>
    </div>
    <div class="depoimento-card">
      <p class="depoimento-texto">"Finalmente posso viajar com minha família sem me preocupar com imprevistos. A Revyse traz uma paz de espírito incrível!"</p>
      <div class="cliente-info">
        <div class="cliente-avatar">A</div>
        <div>
          <div class="cliente-nome">Ana Costa</div>
          <div>Volkswagen Tiguan 2019</div>
        </div>
      </div>
    </div>
    <div class="depoimento-card">
      <p class="depoimento-texto">"Como mulher, sempre fui enganada em oficinas. Agora tenho informações precisas sobre o que realmente precisa ser feito no meu carro."</p>
      <div class="cliente-info">
        <div class="cliente-avatar">C</div>
        <div>
          <div class="cliente-nome">Carla Mendes</div>
          <div>Ford EcoSport 2021</div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="cta-final">
  <div class="cta-content">
    <h2>Pronto para transformar sua experiência automotiva?</h2>
    <p>Junte-se a milhares de motoristas que já confiam na Revyse para manter seus veículos sempre seguros e confiáveis.</p>
    <div class="cta-buttons">
      <a href="cadastro.php" class="cta-button primario">Começar agora</a>
      <a href="planos.php" class="cta-button secundario">Ver planos</a>
    </div>
  </div>
</section>

<footer>
  <div class="footer-container">
    <div class="footer-col">
      <h3>Revyse</h3>
      <p>Soluções inteligentes para manutenção preventiva automotiva.</p>
      <div class="social-links">
        <a href="#"><i class="fab fa-facebook-f"></i></a>
        <a href="#"><i class="fab fa-instagram"></i></a>
        <a href="#"><i class="fab fa-twitter"></i></a>
        <a href="#"><i class="fab fa-youtube"></i></a>
      </div>
    </div>
    <div class="footer-col">
      <h3>Links Rápidos</h3>
      <ul>
        <li><a href="recursos.php">Recursos</a></li>
        <li><a href="planos.php">Planos</a></li>
        <li><a href="#suporte">Suporte</a></li>
        <li><a href="#">Blog</a></li>
      </ul>
    </div>
    <div class="footer-col">
      <h3>Suporte</h3>
      <ul>
        <li><a href="#">Central de Ajuda</a></li>
        <li><a href="#">FAQ</a></li>
        <li><a href="#">Contato</a></li>
        <li><a href="#">Status do Serviço</a></li>
      </ul>
    </div>
    <div class="footer-col">
      <h3>Contato</h3>
      <ul>
        <li><i class="fas fa-envelope"></i> contato@revyse.com</li>
        <li><i class="fas fa-phone"></i> (11) 9999-9999</li>
        <li><i class="fas fa-map-marker-alt"></i> São Paulo, Brasil</li>
      </ul>
    </div>
  </div>
  <div class="footer-bottom">
    <p>&copy; 2023 Revyse. Todos os direitos reservados.</p>
  </div>
</footer>

<script>
// JavaScript para o carrossel de marcas
document.addEventListener('DOMContentLoaded', function() {
    const container = document.querySelector('.carrossel-container');
    const items = document.querySelectorAll('.marca-item');
    
    if (container && items.length > 0) {
        // Clonar itens para criar efeito contínuo
        items.forEach(item => {
            const clone = item.cloneNode(true);
            container.appendChild(clone);
        });
    }
});

// JavaScript para validação do formulário
document.querySelector('.hero-form').addEventListener('submit', function(e) {
    e.preventDefault();
    const email = document.getElementById('email').value;
    if (email && isValidEmail(email)) {
        alert('Obrigado! Em breve entraremos em contato.');
        this.reset();
    } else {
        alert('Por favor, insira um e-mail válido.');
    }
});

function isValidEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
}
</script>

</body>
</html>