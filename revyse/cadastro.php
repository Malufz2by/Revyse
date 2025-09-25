<?php
require 'conexao.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $nome_completo = $_POST['username'];
    $senha = $_POST['password'];
    $confirmar_senha = $_POST['confirm-password'];

    if (empty($email) || empty($nome_completo) || empty($senha) || empty($confirmar_senha)) {
        $mensagem = "Preencha todos os campos.";
    } elseif ($senha !== $confirmar_senha) {
        $mensagem = "As senhas não coincidem.";
    } else {
        $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE email = ?");
        $stmt->execute([$email]);

        if ($stmt->rowCount() > 0) {
            $mensagem = "Este e-mail já está cadastrado.";
        } else {
            $senha_hash = password_hash($senha, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO usuarios (email, nome_completo, senha) VALUES (?, ?, ?)");

            if ($stmt->execute([$email, $nome_completo, $senha_hash])) {
                header("Location: index.php");
                exit;

            } else {
                $mensagem = "Erro ao cadastrar usuário.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crie sua conta na Revyse</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/cadastro.css">
</head>
<body class="register-page">

<nav>
    <div class="logo">
        <a href="index.php">
            <img src="img/index/REVYSE.jpg" alt="REVYSE">
        </a>
    </div>
</nav>

<main>
    <section class="register-container">
        <div class="register-info">
            <h2><strong><span class="sublinhado">Revyse</span> </strong></h2>
            <p>Conecte-se ao novo.<br>
            Viva experiências únicas em uma plataforma feita para você.</p>

            <h2><strong><span class="sublinhado">Organize. Crie. Evolua.</span></strong></h2>
            <p>Aqui suas ideias ganham forma, seu tempo rende mais e cada clique te aproxima do que importa.</p>

            <h2><strong><span class="sublinhado">Junte-se à revolução.</span></strong></h2>
            <p>Seja parte de algo maior. Cadastre-se e transforme sua rotina com a Revyse.</p>
        </div>

        <div class="register-card">
            <h1>Criar sua conta</h1>

            <?php if (!empty($mensagem)): ?>
                <p style="color: red;"><?= $mensagem ?></p>
            <?php endif; ?>

            <form class="register-form" method="POST" action="">
                <div class="form-group">
                    <label for="email">E-mail</label>
                    <input type="email" id="email" name="email" required>
                </div>

                <div class="form-group">
                    <label for="username">Nome Completo</label>
                    <input type="text" id="username" name="username" required>
                </div>

                <div class="form-group">
                    <label for="password">Senha</label>
                    <input type="password" id="password" name="password" required>
                </div>

                <div class="form-group">
                    <label for="confirm-password">Confirmação de senha</label>
                    <input type="password" id="confirm-password" name="confirm-password" required>
                </div>

                <button type="submit" class="register-button">Criar Conta</button>
            </form>

            <div class="login-link">
                Já tem uma conta? <a href="login.php">Entre</a>
            </div>
        </div>
    </section>
</main>

</body>
</html>
