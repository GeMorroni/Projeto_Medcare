let grafico;

const dados = {

    pressao: {
        titulo: 'Pressão arterial',

        labels: [
            '01/08',
            '05/08',
            '10/08',
            '15/08',
            '20/08',
            '25/08',
            '30/08'
        ],

        datasets: [
            {
                label: 'Pressão sistólica',

                data: [
                    120,
                    125,
                    118,
                    130,
                    122,
                    128,
                    120
                ]
            },

            {
                label: 'Pressão diastólica',

                data: [
                    80,
                    82,
                    78,
                    85,
                    80,
                    83,
                    80
                ]
            }
        ]
    },


    saturacao: {
        titulo: 'Saturação de oxigênio',

        labels: [
            '01/08',
            '05/08',
            '10/08',
            '15/08',
            '20/08',
            '25/08',
            '30/08'
        ],

        datasets: [
            {
                label: 'Saturação (%)',

                data: [
                    97,
                    98,
                    96,
                    99,
                    98,
                    97,
                    98
                ]
            }
        ]
    },


    glicemia: {
        titulo: 'Glicemia',

        labels: [
            '01/08',
            '05/08',
            '10/08',
            '15/08',
            '20/08',
            '25/08',
            '30/08'
        ],

        datasets: [
            {
                label: 'Glicemia (mg/dL)',

                data: [
                    95,
                    102,
                    98,
                    110,
                    97,
                    105,
                    95
                ]
            }
        ]
    },


    frequencia: {
        titulo: 'Frequência cardíaca',

        labels: [
            '01/08',
            '05/08',
            '10/08',
            '15/08',
            '20/08',
            '25/08',
            '30/08'
        ],

        datasets: [
            {
                label: 'Frequência cardíaca (bpm)',

                data: [
                    72,
                    75,
                    70,
                    78,
                    73,
                    76,
                    72
                ]
            }
        ]
    }

};


function mostrarGrafico(tipo) {

    const contexto = document.getElementById('graficoMensal');

    const informacoes = dados[tipo];


    if (grafico) {
        grafico.destroy();
    }


    grafico = new Chart(contexto, {

        type: 'line',

        data: {
            labels: informacoes.labels,

            datasets: informacoes.datasets
        },

        options: {

            responsive: true,

            plugins: {

                title: {
                    display: true,
                    text: informacoes.titulo
                }

            },

            scales: {

                y: {
                    beginAtZero: false
                }

            }

        }

    });

}


// Mostra pressão automaticamente ao abrir a página

mostrarGrafico('pressao');

// ==========================================
// VALIDAÇÃO DO FORMULÁRIO DE CADASTRO
// ==========================================

const formCadastro = document.getElementById("formCadastro");

if (formCadastro) {

    formCadastro.addEventListener("submit", function(event) {

    const senha = document.getElementById("senha").value;
    const confirmarSenha = document.getElementById("confirmar-senha").value;

    if (senha !== confirmarSenha) {

        event.preventDefault();

        alert("As senhas não são iguais.");

        return;
    }

});

        // Verifica qual tipo de usuário foi selecionado
        const tipoSelecionado = document.querySelector(
            'input[name="tipo"]:checked'
        );

        if (!tipoSelecionado) {

            alert("Selecione o tipo de usuário.");

            return;
        }

        // Mostra os dados por enquanto
        alert(
            "Cadastro validado com sucesso!\n\n" +
            "Nome: " + document.getElementById("nome").value + "\n" +
            "E-mail: " + document.getElementById("email").value + "\n" +
            "Tipo: " + tipoSelecionado.value
        );

    };