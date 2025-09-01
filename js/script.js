document.addEventListener('DOMContentLoaded', function() {
    // Contadores para gerar IDs únicos
    let contadorExperiencia = 1;
    let contadorCertificado = 1;
    
    // Função para adicionar nova experiência
    function adicionarExperiencia() {
        contadorExperiencia++;
        
        // Criar novo elemento de input
        const novoInput = document.createElement('div');
        novoInput.className = 'experiencia-input';
        novoInput.innerHTML = `
            <input type="text" 
                   placeholder="Experiência profissional ${contadorExperiencia}" 
                   name="experiencia[]"
                   class="campo-experiencia">
            <button type="button" class="btn-remover">Remover</button>
        `;
        
        // Adicionar o novo input ao container
        const container = document.getElementById('experiencias-container');
        container.appendChild(novoInput);
        
        // Adicionar evento ao botão de remover
        const btnRemover = novoInput.querySelector('.btn-remover');
        btnRemover.addEventListener('click', function() {
            if (document.querySelectorAll('.experiencia-input').length > 1) {
                novoInput.remove();
            } else {
                alert('Você precisa ter pelo menos uma experiência!');
            }
        });
    }
    
    // Função para adicionar novo certificado
    function adicionarCertificado() {
        contadorCertificado++;
        
        // Criar novo elemento de input
        const novoInput = document.createElement('div');
        novoInput.className = 'certificado-input';
        novoInput.innerHTML = `
            <input type="text" 
                   placeholder="Certificado ${contadorCertificado}" 
                   name="certificados[]"
                   class="campo-certificado">
            <button type="button" class="btn-remover-certificado">Remover</button>
        `;
    }
    
    // Adicionar eventos aos botões
    document.getElementById('botao_add_exp').addEventListener('click', adicionarExperiencia);
    document.getElementById('btn-adicionar-certificado').addEventListener('click', adicionarCertificado);
    
    // Adicionar eventos aos botões de remover iniciais
    const primeiroBtnRemoverExp = document.querySelector('#experiencias-container .btn-remover');
    if (primeiroBtnRemoverExp) {
        primeiroBtnRemoverExp.addEventListener('click', function() {
            const inputs = document.querySelectorAll('.experiencia-input');
            if (inputs.length > 1) {
                this.parentElement.remove();
            } else {
                alert('Você precisa ter pelo menos uma experiência!');
            }
        });
    }
    
    const primeiroBtnRemoverCert = document.querySelector('#certificados-container .btn-remover-certificado');
    if (primeiroBtnRemoverCert) {
        primeiroBtnRemoverCert.addEventListener('click', function() {
            const inputs = document.querySelectorAll('.certificado-input');
            if (inputs.length > 1) {
                this.parentElement.remove();
            } else {
                alert('Você precisa ter pelo menos um certificado!');
            }
        });
    }
});