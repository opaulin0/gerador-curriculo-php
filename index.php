<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerador de Curriculos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <h1 class=text-center>Gerador de Currículos</h1>
    <form action="curriculo.php" method="post" id="curriculoForm">
    <h3 class=titulo>Informações Pessoais</h3>   
    <div class="row">
     <div class="mb-3">
       <label for="nome" class="form-label">Nome:</label>
      <input type="text" class="form-control" id="nome" name="nome" required>
     </div>
      <div class="mb-3">
        <label for="sobrenome" class="form-label">Sobrenome:</label>
        <input type="text" class="form-control" id="sobrenome" name="sobrenome" required>
      </div>
      <div class="mb-3">
        <label for="data-nascimento" class="form-label">Data de Nascimento:</label>
        <input type="date" class="form-control" id="data-nascimento" name="data_nascimento" required>
      </div>
      <div class="mb-3">
        <label for="vagas" class="form-label">Vagas de Interesse:</label>
        <input type="text" class="form-control" id="vagas" name="vagas" required>
      </div>
      <div class="mb-3">
        <label for="email" class="form-label">Email:</label>
        <input type="email" class="form-control" id="email" name="email" required>
      </div>
      <div class="mb-3">    
        <label for="telefone" class="form-label">Telefone:</label>
        <input type="tel" class="form-control" id="telefone" name="telefone" required>
      </div>
        <div class="mb-3">
        <label for="endereco" class="form-label">Endereço:</label>
        <input class="form-control" type="text" id="endereco" name="endereco" required>
      </div>
      <div class="mb-3">
        <label for="formacao" class="form-label">Formação Acadêmica:</label>
        <textarea class="form-control" id="formacao" name="formacao" rows="4" cols="50" ></textarea>
      </div>
    </div>
       
    <h4>Experiência Profissional:</h4>
    <div id="experiencias-container">
        <div class="experiencia-input">
            <input type="text" name="experiencia[]" placeholder="Experiência Profissional">
            <button type="button" class="btn-remover">Remover</button>
        </div>
    </div>
    <button type="button" id="botao_add_exp">Adicionar Outra Experiência</button>
</div>
<br><br>
    
<div id="certificados">
    <h4>Certificados:</h4>
    <div id="certificados-container">
        <div class="certificado-input">
            <input type="text" name="certificados[]" placeholder="Certificados">
            <button type="button" class="btn-remover-certificado">Remover</button>
        </div>
    </div>
    <button type="button" id="btn-adicionar-certificado">Adicionar Outro Certificado</button>
</div>
<br><br>
        <input type="submit" value="Gerar Currículo">
    <script src="script.js"></script>
</body>
</html>