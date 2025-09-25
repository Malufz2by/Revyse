<?php
session_start();
require 'conexao.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $token = $_POST['token'];
    $nova_senha = $_POST['nova_senha'];
    $confirmar_senha = $_POST['confirmar_senha'];

    if ($nova_senha !== $confirmar_senha) {
        $mensagem = "As senhas não coincidem.";
    } else {
        // Buscar usuário pelo email
        $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE email = ?");
        $stmt->execute([$email]);
        $usuario = $stmt->fetch();

        if (!$usuario) {
            $mensagem = "Email não encontrado.";
        } else {
            // Verificar token válido e não expirado
            $stmt = $pdo->prepare("SELECT * FROM tokens_recuperacao WHERE usuario_id = ? AND token = ? AND expiracao >= NOW() AND usado = 0");
            $stmt->execute([$usuario['id'], $token]);
            $token_valido = $stmt->fetch();

            if (!$token_valido) {
                $mensagem = "Token inválido ou expirado.";
            } else {
                // Atualizar senha
                $senha_hash = password_hash($nova_senha, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("UPDATE usuarios SET senha = ? WHERE id = ?");
                $stmt->execute([$senha_hash, $usuario['id']]);

                // Marcar token como usado
                $stmt = $pdo->prepare("UPDATE tokens_recuperacao SET usado = 1 WHERE id = ?");
                $stmt->execute([$token_valido['id']]);

                // Guardar mensagem de sucesso na sessão
                $_SESSION['msg_sucesso'] = "Senha redefinida com sucesso! Faça login.";

                // Redirecionar para a página de login
                header('Location: login.php');
                exit; // para garantir que o script pare aqui
            }
        }
    }
}
?>


<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8" />
    <title>Redefinir Senha</title>
    <link rel="stylesheet" href="css/redefinir_senha.css" />
</head>
<body>
    <div class="container">
        <h1>Redefinir Senha</h1>

        <?php if (!empty($mensagem)): ?>
            <p class="mensagem"><?= htmlspecialchars($mensagem) ?></p>
        <?php endif; ?>

        <form method="POST" action="">
            <input type="email" name="email" placeholder="Seu email" required />
            <input type="text" name="token" placeholder="Código recebido" required />
            <input type="password" name="nova_senha" placeholder="Nova senha" required />
            <input type="password" name="confirmar_senha" placeholder="Confirme a nova senha" required />
            <button type="submit">Redefinir senha</button>
        </form>
    </div>
</body>
</html>
