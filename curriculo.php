<?php
// Função para limpar os dados recebidos (segurança básica)
function clean_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Recebendo os dados do formulário via POST
$nome = clean_input($_POST['nome'] ?? 'Não informado');
$sobrenome = clean_input($_POST['sobrenome'] ?? 'Não informado');
$data_nascimento = $_POST['data_nascimento'] ?? 'Não informada';
$vagas = clean_input($_POST['vagas'] ?? 'Não informada');
$email = clean_input($_POST['email'] ?? 'Não informado');
$telefone = clean_input($_POST['telefone'] ?? 'Não informado');
$endereco = clean_input($_POST['endereco'] ?? 'Não informado');
$formacao = clean_input($_POST['formacao'] ?? 'Não informada');

// Recebendo os campos dinâmicos (são arrays)
$experiencias = $_POST['experiencia'] ?? [];
$certificados = $_POST['certificados'] ?? [];

// Calcular idade (opcional, mas um bom extra)
$idade = 'Não informada';
if (!empty($data_nascimento)) {
    $dataNasc = new DateTime($data_nascimento);
    $hoje = new DateTime();
    $idade = $dataNasc->diff($hoje)->y;
}

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Currículo de <?php echo $nome . ' ' . $sobrenome; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Estilos para impressão */
        @media print {
            .no-print {
                display: none;
            }
            body {
                background-color: #fff;
            }
        }
        body {
            background-color: #f0f0f0;
            display: flex;
            justify-content: center;
            padding: 20px;
        }
        .curriculo-container {
            max-width: 800px;
            background-color: #fff;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }
        h1, h2, h3 {
            color: #34495e;
            border-bottom: 2px solid #3498db;
            padding-bottom: 10px;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="curriculo-container">
        <div class="text-center">
            <h1><?php echo $nome . ' ' . $sobrenome; ?></h1>
            <p>
                <strong>Email:</strong> <?php echo $email; ?> | 
                <strong>Telefone:</strong> <?php echo $telefone; ?> |
                <strong>Idade:</strong> <?php echo $idade; ?> anos
            </p>
            <p><strong>Endereço:</strong> <?php echo $endereco; ?></p>
        </div>

        <div>
            <h3>Objetivo Profissional</h3>
            <p>Vagas de interesse: <?php echo $vagas; ?></p>
        </div>

        <div>
            <h3>Formação Acadêmica</h3>
            <p><?php echo nl2br($formacao); // nl2br para manter as quebras de linha ?></p>
        </div>

        <?php if (!empty($experiencias) && !empty($experiencias[0])): ?>
            <div>
                <h3>Experiência Profissional</h3>
                <ul>
                    <?php foreach ($experiencias as $exp): ?>
                        <li><?php echo clean_input($exp); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <?php if (!empty($certificados) && !empty($certificados[0])): ?>
            <div>
                <h3>Certificados e Qualificações</h3>
                <ul>
                    <?php foreach ($certificados as $cert): ?>
                        <li><?php echo clean_input($cert); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <div class="text-center mt-4 no-print">
            <button class="btn btn-primary" onclick="window.print();">Imprimir / Salvar como PDF</button>
        </div>
    </div>
</body>
</html>