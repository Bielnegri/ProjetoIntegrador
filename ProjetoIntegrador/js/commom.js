// Mensagens do Sistema
const systemMessages = [
    {id: 1, message: 'Você não tem permisssão.'},
    {id: 2, message: 'Código Inválido.' },
    {id: 3, message: 'Problema conexão com o banco de dados.' },
    {id: 4, message: 'Registro não encontrado.' },
    {id: 5, message: 'Cadastrado com sucesso.' },
    {id: 6, message: 'Alterado com sucesso.' },
    {id: 7, message: 'Excluído com sucesso.' },
    {id: 8, message: 'Campos obrigatórios nulos.' }
]

const diasSemana = [
    {id: 0, nome: 'Domingo'},
    {id: 1, nome: 'Segunda-feira'},
    {id: 2, nome: 'Terça-feira'},
    {id: 3, nome: 'Quarta-feira'},
    {id: 4, nome: 'Quinta-feira'},
    {id: 5, nome: 'Sexta-feira'},
    {id: 6, nome: 'Sábado'},
    
]

const meses = [
    {id: 0, nome: 'Janeiro'},
    {id: 1, nome: 'Fevereiro'},
    {id: 2, nome: 'Março'},
    {id: 3, nome: 'Abril'},
    {id: 4, nome: 'Maio'},
    {id: 5, nome: 'Junho'},
    {id: 6, nome: 'Julho'},
    {id: 7, nome: 'Agosto'},
    {id: 8, nome: 'Setembro'},
    {id: 9, nome: 'Outubro'},
    {id: 10, nome: 'Novembro'},
    {id: 11, nome: 'Dezembro'}
]

// Verifica se há algum codigo de mensagem
// passada na url para exibição
function getCodMsg(){
    let searchParams = new URLSearchParams(window.location.search);
    if(searchParams.has('codMsg') && searchParams.get('codMsg')>0){
        let param = searchParams.get('codMsg');
        let error = systemMessages.find(item => item.id == param);
        if(error != undefined){
            showSnackBar(error.message);
        }
    }
}

// Função para ir para outra página
function goPage(page){
    window.location.href = page;
}

// Função verifica se o campo está válido de acordo
// com um padrão 
function validaCampos(fields){
    // Iterar sobre o objeto fields
    for (let i = 0; i < fields.length; i++) {
        // pega um único field
        let field = fields[i];
        // Verifica se o valor do field é nulo 
        // ou em branco
        // ou se ele obedece ao padrã Regex
        // e nesses casos exibe uma mensagem
        // para o usuário
        if(field.value===null || field.value=="" || field.regex.test(field.value) == false)
        {
            showSnackBar(field.message);
            return false;
        } 
    }

    return true;
}

// Função para submeter dados do formuário para o backend
function submitDados(fields, blockMessage, dados, url, successFunction){
    //Valida os campos do formulario
    if(validaCampos(fields)==false){
        return false;
    };
    // informando o texto do overlay
    document.getElementById("textOverlay").innerHTML = blockMessage;
    // exibindo o overlay
    document.getElementById("overlay").style.display = "block";
    // enviando os dados do form              
    fetch(url, {
        method: "POST",
        body: dados
    })
    // Clona o objeto response e tenta converter para Json
    // Se não conseguir retorna uma promisse com o response em texto
    .then(response => response.clone().json().catch(() => Promise.reject(response.text())))
    // Retornou um Json válido então processa a resposta
    .then(response => {
        //retorno for bem sucedido envia para tela de menu
        if(response.status){
            // executa a função de sucesso
            // passada como parametro
            // detalhe que pode existir a
            // necessidade de compartilhar informações
            // dessa função com a função que é recebida
            // no parametro
            successFunction(response);
        }else{
            // Esconde a overlay
            document.getElementById("overlay").style.display = "none";
            // se houver algum erro mostra a snackbar
            // define o texto da snackbar de acordo
            // com o que retornou do backend
            showSnackBar(response.message);
        }
    }) 
    .catch(err => {
        // Processa a promisse e mostra o texto
        err.then(err =>{
            // Esconde a overlay
            document.getElementById("overlay").style.display = "none";
            // Mostra a mensagem com o erro
            showSnackBar(err);
        });
    });
    
    return true;
}

// Função Mostra a tela de confirmação
function show_dialog(text,codigo,urlDelete,urlList) {
    // Define o texto a ser exibido na tela
    dialogtext.innerHTML = text;
    // Mostra a tela
    overlayme.style.display = "block";
    // Define o que o botão conforma deve fazer
    btnConfirma.onclick = function(){confirm(overlayme,codigo,urlDelete,urlList)};
}

// Função de Confirmação da Exclusão
function confirm(overlayme,codigo,urlDelete,urlList) {
    // Esconde a tela de confirmação
    overlayme.style.display = "none";
    // informando o texto do overlay
    document.getElementById("textOverlay").innerHTML = "Excluindo...";
    // exibindo o overlay
    document.getElementById("overlay").style.display = "block";
    // Pegando os dados do form
    var dados = new FormData();
    dados.append("codigo", codigo);
    // enviando os dados do form            
    fetch(urlDelete, {
        method: "POST",
        body: dados
    })
    // Clona o objeto response e tenta converter para Json
    // Se não conseguir retorna uma promisse com o response em texto
    .then(response => response.clone().json().catch(() => Promise.reject(response.text())))
    // Retornou um Json válido então processa a resposta
    .then(response => {
        // se o retorno for bem sucedido mostra a mensagem
        if(response.status){
            // define o texto da snackbar de acordo
            // com o que retornou do backend
            goPage(urlList+'?codMsg='+response.message);
        }else{
            // se houver algum erro mostra a snackbar
            document.getElementById("overlay").style.display = "none";
            // define o texto da snackbar de acordo
            // com o que retornou do backend
            showSnackBar(response.message);
        }
    }) 
    .catch(err => {
         // Processa a promisse e mostra o texto
         err.then(err =>{
            // Esconde a overlay
            document.getElementById("overlay").style.display = "none";
            // Mostra a mensagem com o erro
            showSnackBar(err);
        });
    });            

    return false;
}

// Função do botão cancelar da tela de confirmação
// fecha a tela de confirmação
function cancel(overlayme) {
    overlayme.style.display = "none";
}

function getDataAtual(){
    let data = new Date();
    let diaSem = data.getDay();
    let Nmes = data.getMonth();
    let Ndia = data.getDate();
    let ano = data.getFullYear();

    let dia = diasSemana.find(item => item.id == diaSem)
    let mes = meses.find(item => item.id == Nmes)

    let dataText = "Dia do acesso: " + dia.nome +", " + Ndia + " de " + mes.nome + " de " + ano;

    return dataText;
}