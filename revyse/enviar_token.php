<?php
session_start();
require 'conexao.php';
require 'src/PHPMailer.php';
require 'src/SMTP.php';
require 'src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$mensagem = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];

    $stmt = $pdo->prepare("SELECT id, nome_completo FROM usuarios WHERE email = ?");
    $stmt->execute([$email]);

    if ($stmt->rowCount() === 0) {
        $mensagem = "Email não encontrado.";
    } else {
        $usuario = $stmt->fetch();
        $token = random_int(100000, 999999);
        $expiracao = date('Y-m-d H:i:s', strtotime('+2 minutes'));

        $stmt = $pdo->prepare("INSERT INTO tokens_recuperacao (usuario_id, token, expiracao) VALUES (?, ?, ?)");
        $stmt->execute([$usuario['id'], $token, $expiracao]);

        $mail = new PHPMailer(true);

        try {
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'revysecontato@gmail.com';
            $mail->Password = 'wyzl jiei wtbb zjjl';
            $mail->SMTPSecure = 'tls';
            $mail->Port = 587;

            $mail->setFrom('revysecontato@gmail.com', 'Sistema Revyse');
            $mail->addAddress($email, $usuario['nome_completo']);

            $mail->CharSet = 'UTF-8';

            $mail->isHTML(true);
            $mail->Subject = 'Código para recuperação de senha'; // ajuste do assunto com acento
            $mail->Body = "
                <p>Olá, {$usuario['nome_completo']}!</p>
                <p>Use o código abaixo para recuperar sua senha. Ele é válido por 2 minutos.</p>
                <h2>{$token}</h2>
                <p>Se você não pediu a recuperação, ignore este email.</p>
            ";

            $mail->send();
            $_SESSION['email_recuperacao'] = $email;
            $mensagem = "Código enviado para seu email! Você será redirecionado em instantes...";
            echo "<meta http-equiv='refresh' content='3;url=resetar_senha.php'>";
        } catch (Exception $e) {
            $mensagem = "Erro ao enviar email: {$mail->ErrorInfo}";
        }

    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Recuperar Senha</title>
    <link rel="stylesheet" href="css/redefinir_senha.css"> <!-- Link para o CSS -->
</head>
<body>
    <div class="container">
        <h1>Recuperar Senha</h1>

        <?php if (!empty($mensagem)) : ?>
            <p class="mensagem"><?= $mensagem ?></p>
        <?php endif; ?>

        <form method="POST" action="">
            <input type="email" name="email" placeholder="Digite seu email" required>
            <button type="submit">Enviar código</button>
        </form>
    </div>
</body>
</html>
