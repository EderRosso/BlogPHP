<?php
$siteTitle = "Contato - ERSTEC";
$siteDesc = "Fale com a equipe de redação ou suporte do ERSTEC portal de tecnologia.";
require_once __DIR__ . '/includes/header.php';

$mensagem_enviada = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Para simplificar a demonstração, apenas simulamos um envio com sucesso. Em prod. usar mail() ou SMTP com PHPMailer.
    $nome = htmlspecialchars($_POST['nome'] ?? '');
    $email = htmlspecialchars($_POST['email'] ?? '');
    $mensagem = htmlspecialchars($_POST['mensagem'] ?? '');
    
    if($nome && $email && $mensagem) {
        $mensagem_enviada = true;
    }
}
?>

<div class="container" style="margin-top: 50px; margin-bottom: 70px;">
    <div class="main-wrapper" style="grid-template-columns: 1fr 1fr; align-items: start; gap: 40px;">
        
        <div class="card" style="padding: 40px;">
            <h1 class="section-title">Fale Conosco</h1>
            <p style="margin-bottom: 25px; color: var(--text-light); line-height: 1.6;">
                Tem alguma dúvida, sugestão de pauta para publicarmos, quer anunciar conosco ou teve algum problema técnico no site? Nós queremos te ouvir.
            </p>
            
            <ul style="list-style: none; margin-bottom: 30px;">
                <li style="margin-bottom: 15px; display: flex; align-items: center; gap: 15px;">
                    <div style="background: var(--primary-color); color: #fff; width: 40px; height: 40px; border-radius: 50%; display: flex; center; justify-content: center; align-items: center;">
                        <i class="fa-solid fa-envelope"></i>
                    </div>
                    <div>
                        <strong style="display: block;">Email Direto</strong>
                        <a href="mailto:contato@erstec.com.br" style="color: var(--text-color);">contato@erstec.com.br</a>
                    </div>
                </li>
                <li style="margin-bottom: 15px; display: flex; align-items: center; gap: 15px;">
                    <div style="background: var(--primary-color); color: #fff; width: 40px; height: 40px; border-radius: 50%; display: flex; center; justify-content: center; align-items: center;">
                        <i class="fa-solid fa-location-dot"></i>
                    </div>
                    <div>
                        <strong style="display: block;">Sede Comercial</strong>
                        <span style="color: var(--text-light);">Av. Paulista, São Paulo - SP</span>
                    </div>
                </li>
            </ul>
        </div>
        
        <div class="card" style="padding: 40px; background: #fafbfc; border-top: 4px solid var(--primary-color);">
            <h3 style="margin-bottom: 20px;">Envie uma Mensagem</h3>
            
            <?php if ($mensagem_enviada): ?>
                <div style="background: #d4edda; color: #155724; padding: 15px; border-radius: 8px; margin-bottom: 20px; text-align: center;">
                    <strong>Obrigado, <?= $nome ?>!</strong><br>Sua mensagem foi recebida com sucesso. Retornaremos em breve.
                </div>
            <?php else: ?>
                <form action="contato.php" method="POST">
                    <div class="form-group" style="margin-bottom: 15px;">
                        <label>Seu Nome Completo:</label>
                        <input type="text" name="nome" class="form-control" required>
                    </div>
                    <div class="form-group" style="margin-bottom: 15px;">
                        <label>E-mail de Contato:</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="form-group" style="margin-bottom: 20px;">
                        <label>Sua Mensagem / Assunto:</label>
                        <textarea name="mensagem" class="form-control" style="min-height: 130px;" required></textarea>
                    </div>
                    <button type="submit" class="btn-primary" style="width: 100%; padding: 12px; font-size: 1.05rem;">
                        <i class="fa-solid fa-paper-plane" style="margin-right: 5px;"></i> Enviar Mensagem
                    </button>
                </form>
            <?php endif; ?>
        </div>

    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
