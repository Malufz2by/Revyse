<?php
session_start();
require 'conexao.php';

$mensagem = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $senha = $_POST['password'];

    // Verificar campos vazios
    if (empty($email) || empty($senha)) {
        $mensagem = "Preencha todos os campos.";
    } else {
        // Verificar usuário no banco
        $stmt = $pdo->prepare("SELECT id, senha, nome_completo FROM usuarios WHERE email = ?");
        $stmt->execute([$email]);
        $usuario = $stmt->fetch();

        if ($usuario && password_verify($senha, $usuario['senha'])) {
            // Login bem-sucedido
            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['usuario_nome'] = $usuario['nome_completo'];
            header("Location: bemvindo.php"); // ou redirecione para a dashboard
            exit;
        } else {
            $mensagem = "E-mail ou senha incorretos.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Faça login na Revyse</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter&display=swap">
    <link rel="stylesheet" href="css/login.css">
</head>
<body class="login-page">

<nav>
    <div class="navbar-container">
        <div class="logo">
            <a href="index.php">
                <img src="img/index/REVYSE.jpg" alt="REVYSE">
            </a>
        </div>
    </div>
</nav>

<main>
    <div class="background-login">
        <video autoplay muted loop playsinline>
            <source src="background/fundo principal.mp4" type="video/mp4">
        </video>
    </div>

    <section class="login-container">
        <div class="login-card">
            <h1>Acesse sua conta</h1>

            <?php
            // Mensagem de sucesso da redefinição de senha
            if (!empty($_SESSION['msg_sucesso'])) {
                echo '<p style="color: green; font-weight: 600; margin-bottom: 1rem;">' . htmlspecialchars($_SESSION['msg_sucesso']) . '</p>';
                unset($_SESSION['msg_sucesso']);
            }
            ?>

            <?php if (!empty($mensagem)): ?>
                <p style="color: red;"><?= htmlspecialchars($mensagem) ?></p>
            <?php endif; ?>
            
            <form class="login-form" method="POST" action="">
                <div class="form-group">
                    <label for="email">E-mail</label>
                    <input type="email" id="email" name="email" required>
                </div>
                
                <div class="form-group">
                    <label for="password">Senha</label>
                    <input type="password" id="password" name="password" required>
                    <a href="enviar_token.php" class="forgot-password">Esqueceu sua senha?</a>
                </div>
                
                <button type="submit" class="login-button">Entrar</button>
            </form>
            
            <div class="divider">
                <span>OU</span>
            </div>
            
            <div class="social-login">
                <button class="google">
                    <i class="fab fa-google"></i> Entrar com o Google
                </button>
                <button class="facebook">
                    <i class="fab fa-facebook-f"></i> Entrar com o Facebook
                </button>
            </div>
            
            <div class="signup-link">
                Novo na Revyse? <a href="cadastro.php">Crie uma conta</a>
            </div>
        </div>
    </section>
</main>

</body>
</html>
