<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Suporte - Revyse</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter&display=swap">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary: #0379b7;
            --primary-dark: #025a87;
            --dark: #181818;
            --light: #f8f9fa;
            --gray: #555;
            --white: #ffffff;
        }

        body {
            font-family: 'Inter', sans-serif;
            color: #333;
            line-height: 1.6;
            background-color: var(--white);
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

        /* Conteúdo da Página de Suporte */
        .suporte-container {
            max-width: 1200px;
            margin: 100px auto 50px;
            padding: 0 20px;
        }

        .suporte-header {
            text-align: center;
            margin-bottom: 50px;
        }

        .suporte-header h1 {
            font-size: 2.8rem;
            color: var(--primary);
            margin-bottom: 15px;
            font-weight: 800;
        }

        .suporte-header p {
            font-size: 1.2rem;
            color: var(--gray);
            max-width: 700px;
            margin: 0 auto;
            line-height: 1.6;
        }

        .suporte-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-bottom: 50px;
        }

        .suporte-card {
            background: var(--white);
            border-radius: 16px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            text-align: center;
            border: 1px solid rgba(0, 0, 0, 0.05);
        }

        .suporte-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.12);
        }

        .suporte-icon {
            width: 70px;
            height: 70px;
            background: var(--primary);
            color: var(--white);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 1.8rem;
        }

        .suporte-card h3 {
            font-size: 1.5rem;
            margin-bottom: 15px;
            color: var(--dark);
            font-weight: 700;
        }

        .suporte-card p {
            color: var(--gray);
            margin-bottom: 20px;
            line-height: 1.6;
        }

        .suporte-card a {
            color: var(--primary);
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .suporte-card a:hover {
            gap: 12px;
        }

        /* FAQ Section */
        .faq-section {
            margin: 60px 0;
        }

        .faq-section h2 {
            text-align: center;
            font-size: 2.2rem;
            color: var(--dark);
            margin-bottom: 40px;
            font-weight: 700;
        }

        .faq-container {
            max-width: 800px;
            margin: 0 auto;
        }

        .faq-item {
            background: var(--white);
            border-radius: 12px;
            margin-bottom: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            overflow: hidden;
        }

        .faq-question {
            padding: 20px;
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--dark);
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: all 0.3s ease;
        }

        .faq-question:hover {
            background: rgba(3, 121, 183, 0.05);
        }

        .faq-answer {
            padding: 0 20px;
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease, padding 0.3s ease;
            color: var(--gray);
            line-height: 1.6;
        }

        .faq-item.active .faq-answer {
            max-height: 300px;
            padding: 0 20px 20px;
        }

        .faq-item.active .faq-question i {
            transform: rotate(180deg);
        }

        /* Formulário de Contato */
        .contato-section {
            background: var(--light);
            padding: 60px 20px;
            border-radius: 16px;
            margin: 50px 0;
        }

        .contato-section h2 {
            text-align: center;
            font-size: 2.2rem;
            color: var(--dark);
            margin-bottom: 40px;
            font-weight: 700;
        }

        .contato-form {
            max-width: 600px;
            margin: 0 auto;
            background: var(--white);
            padding: 40px;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--dark);
        }

        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 1rem;
            font-family: 'Inter', sans-serif;
            transition: all 0.3s ease;
        }

        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(3, 121, 183, 0.2);
        }

        .form-group textarea {
            min-height: 150px;
            resize: vertical;
        }

        .submit-btn {
            background: var(--primary);
            color: var(--white);
            border: none;
            padding: 15px 30px;
            border-radius: 50px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            width: 100%;
            font-size: 1.1rem;
        }

        .submit-btn:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(3, 121, 183, 0.3);
        }

        /* Footer */
        footer {
            background-color: var(--dark);
            color: var(--white);
            padding: 80px 20px 30px;
            margin-top: 50px;
        }
        
        .footer-container {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 50px;
        }
        
        .footer-col h3 {
            font-size: 1.3rem;
            margin-bottom: 25px;
            color: var(--white);
            font-weight: 700;
        }
        
        .footer-col p {
            color: #ccc;
            line-height: 1.6;
            margin-bottom: 20px;
        }
        
        .footer-col ul {
            list-style: none;
        }
        
        .footer-col ul li {
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .footer-col ul li a {
            color: #ccc;
            transition: all 0.3s ease;
        }
        
        .footer-col ul li a:hover {
            color: var(--white);
            padding-left: 5px;
        }
        
        .social-links {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }
        
        .social-links a {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: #333;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            color: var(--white);
            font-size: 1.2rem;
        }
        
        .social-links a:hover {
            background: var(--primary);
            transform: translateY(-3px);
        }
        
        .footer-bottom {
            max-width: 1200px;
            margin: 60px auto 0;
            padding-top: 25px;
            border-top: 1px solid #333;
            text-align: center;
            color: #999;
            font-size: 0.9rem;
        }

        /* Responsividade */
        @media (max-width: 768px) {
            .navbar-container {
                flex-direction: column;
                gap: 15px;
                padding: 15px 20px;
            }
            
            .suporte-header h1 {
                font-size: 2.3rem;
            }
            
            .suporte-content {
                grid-template-columns: 1fr;
            }
            
            .contato-form {
                padding: 30px 20px;
            }
            
            .nav-links {
                gap: 20px;
                flex-wrap: wrap;
                justify-content: center;
            }
        }
        
        @media (max-width: 576px) {
            .nav-actions {
                flex-direction: column;
                width: 100%;
                gap: 10px;
            }
            
            .index-cadastro-button, .index-login-button {
                width: 100%;
                text-align: center;
            }
            
            .suporte-header h1 {
                font-size: 2rem;
            }
            
            .faq-section h2, .contato-section h2 {
                font-size: 1.8rem;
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



<div class="suporte-container">
    <div class="suporte-header">
        <h1>Central de Suporte</h1>
        <p>Estamos aqui para ajudar você a tirar o máximo proveito da Revyse. Encontre respostas para suas perguntas ou entre em contato conosco.</p>
    </div>

    <div class="suporte-content">
        <div class="suporte-card">
            <div class="suporte-icon">
                <i class="fas fa-question-circle"></i>
            </div>
            <h3>Perguntas Frequentes</h3>
            <p>Encontre respostas para as dúvidas mais comuns sobre nossos produtos e serviços.</p>
            <a href="#faq">Ver FAQs <i class="fas fa-arrow-right"></i></a>
        </div>

        <div class="suporte-card">
            <div class="suporte-icon">
                <i class="fas fa-envelope"></i>
            </div>
            <h3>Contato Direto</h3>
            <p>Entre em contato com nossa equipe de suporte para assistência personalizada.</p>
            <a href="#contato">Enviar mensagem <i class="fas fa-arrow-right"></i></a>
        </div>

        <div class="suporte-card">
            <div class="suporte-icon">
                <i class="fas fa-book"></i>
            </div>
            <h3>Documentação</h3>
            <p>Acesse manuais, guias e tutoriais para configurar e usar sua Revyse.</p>
            <a href="#">Acessar documentação <i class="fas fa-arrow-right"></i></a>
        </div>
    </div>

    <div id="faq" class="faq-section">
        <h2>Perguntas Frequentes</h2>
        <div class="faq-container">
            <div class="faq-item">
                <div class="faq-question">
                    Como instalo o dispositivo Revyse no meu veículo?
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer">
                    A instalação do dispositivo Revyse é simples e pode ser feita em poucos minutos. Basta conectar o dispositivo à porta OBD-II do seu veículo, geralmente localizada sob o painel do motorista. Nosso aplicativo guiará você através do processo de configuração.
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question">
                    Quais veículos são compatíveis com a Revyse?
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer">
                    A Revyse é compatível com a maioria dos veículos fabricados após 2008 que possuem porta OBD-II. Consulte nossa lista completa de veículos compatíveis na seção de especificações técnicas.
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question">
                    Como funciona o sistema de alertas preventivos?
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer">
                    Nosso sistema analisa continuamente os dados do seu veículo para identificar padrões que possam indicar problemas futuros. Quando detectamos uma anomalia, enviamos um alerta para seu smartphone com informações detalhadas e recomendações de ação.
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question">
                    Quais são os planos de assinatura disponíveis?
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer">
                    Oferecemos três planos: Básico (monitoramento essencial), Plus (alertas preventivos e relatórios detalhados) e Premium (todas as funcionalidades incluindo suporte prioritário). Todos os planos incluem atualizações gratuitas do software.
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question">
                    Como posso cancelar minha assinatura?
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer">
                    Você pode cancelar sua assinatura a qualquer momento através da seção "Minha Conta" em nosso aplicativo ou website. O cancelamento será efetivo no final do período atual de faturamento.
                </div>
            </div>
        </div>
    </div>

    <div id="contato" class="contato-section">
        <h2>Entre em Contato</h2>
        <form class="contato-form">
            <div class="form-group">
                <label for="nome">Nome completo</label>
                <input type="text" id="nome" name="nome" required>
            </div>

            <div class="form-group">
                <label for="email">E-mail</label>
                <input type="email" id="email" name="email" required>
            </div>

            <div class="form-group">
                <label for="assunto">Assunto</label>
                <select id="assunto" name="assunto" required>
                    <option value="">Selecione um assunto</option>
                    <option value="suporte">Suporte Técnico</option>
                    <option value="vendas">Dúvidas sobre Vendas</option>
                    <option value="faturamento">Problemas com Faturamento</option>
                    <option value="outro">Outro</option>
                </select>
            </div>

            <div class="form-group">
                <label for="mensagem">Mensagem</label>
                <textarea id="mensagem" name="mensagem" required></textarea>
            </div>

            <button type="submit" class="submit-btn">Enviar Mensagem</button>
        </form>
    </div>
</div>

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
        <li><a href="index.html"><i class="fas fa-arrow-right"></i> Início</a></li>
        <li><a href="recursos.php"><i class="fas fa-arrow-right"></i> Recursos</a></li>
        <li><a href="planos.php"><i class="fas fa-arrow-right"></i> Planos</a></li>
        <li><a href="suporte.html"><i class="fas fa-arrow-right"></i> Suporte</a></li>
      </ul>
    </div>
    <div class="footer-col">
      <h3>Suporte</h3>
      <ul>
        <li><a href="#"><i class="fas fa-question-circle"></i> Central de Ajuda</a></li>
        <li><a href="#faq"><i class="fas fa-comments"></i> FAQ</a></li>
        <li><a href="#contato"><i class="fas fa-envelope"></i> Contato</a></li>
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
// JavaScript para o FAQ
document.querySelectorAll('.faq-question').forEach(question => {
    question.addEventListener('click', () => {
        const item = question.parentNode;
        item.classList.toggle('active');
    });
});

// JavaScript para o formulário de contato
document.querySelector('.contato-form').addEventListener('submit', function(e) {
    e.preventDefault();
    alert('Mensagem enviada com sucesso! Entraremos em contato em breve.');
    this.reset();
});
</script>

</body>
</html>