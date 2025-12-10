<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/php/Conexao.php'; // Certifique-se de que este caminho está correto

use Dotenv\Dotenv;

// Carrega variáveis do .env
$dotenv = Dotenv::createImmutable(__DIR__);
$dotenv->load();

function enviarFaturaPorEmail($email, $nome, $idPedido, $caminhoPDF) {
    $mail = new PHPMailer(true);

    error_log("Iniciando envio de fatura para: $email");
    error_log("Caminho do PDF: $caminhoPDF");

    try {
        // Validação de e-mail
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new Exception("E-mail inválido: $email");
        }

        // Verifica se o PDF existe
        if (!file_exists($caminhoPDF)) {
            throw new Exception("Fatura não encontrada em: $caminhoPDF");
        }

        // Configurações SMTP
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = $_ENV['EMAIL_USERACOUNT'];
        $mail->Password   = $_ENV['PASSWORD'];
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        // Remetente e resposta
        $mail->setFrom($_ENV['EMAIL_USERACOUNT'], 'O MERCADO');
        $mail->addReplyTo($_ENV['EMAIL_USERACOUNT'], 'Suporte');

        // Destinatário
        $mail->addAddress($email, $nome);

        // Anexo
        $mail->addAttachment($caminhoPDF, "Fatura_Pedido_$idPedido.pdf");

        // Conteúdo do e-mail
        $mail->isHTML(true);
        $mail->Subject = "Sua fatura - Pedido #$idPedido";
        $mail->Body    = "
            <p>Olá <strong>$nome</strong>,</p>
            <p>Obrigado pela sua compra! Em anexo está a fatura do seu pedido <strong>#$idPedido</strong>.</p>
            <p>Qualquer dúvida, estamos à disposição.</p>
            <p><strong>Equipe DIAMANTE ELETRÔNICOS</strong></p>
        ";

        // Envia o e-mail
        $mail->send();
        echo "Enviado com sucesso!";

        // Atualiza status do pedido no banco de dados
        global $conexao;
        $stmt = $conexao->prepare("UPDATE pedidoscliente SET EstadoPedido = 'Pendente' WHERE idPedido = ?");
        $stmt->execute([$idPedido]);

      echo "<script> alert('Fatura enviada com sucesso'); window.location.href='sucesso.php'; </script>";
 // Exibe o PDF no navegador
  $dompdf->stream("pedido_$idPedido.pdf", ["Attachment" => false]);
        return true;

    } catch (Exception $e) {
        error_log("Erro ao enviar e-mail para $email: " . $mail->ErrorInfo);
        return false;
    }
}
