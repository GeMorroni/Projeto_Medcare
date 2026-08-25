<?php

session_start();

if (!isset($_SESSION["id_usuario"])) {

    header("Location: login.html");
    exit;

}

$id_usuario = $_SESSION["id_usuario"];

require_once "conexao.php";

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>

    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="css/style.css">

    <title>MedCare - Dados do paciente</title>

</head>

<body>

    <header>

        <h1>MedCare</h1>

        <p>Dados do paciente</p>

    </header>


    <main>

        <section>

            <h2>Meus dados</h2>

            <form action="salvar-paciente.php" method="POST">

                <div>

                    <label for="cpf">
                        CPF
                    </label>

                    <input
                        type="text"
                        id="cpf"
                        name="cpf"
                        placeholder="Digite seu CPF"
                        maxlength="14"
                        required
                    >

                </div>


                <div>

                    <label for="data_nascimento">
                        Data de nascimento
                    </label>

                    <input
                        type="date"
                        id="data_nascimento"
                        name="data_nascimento"
                        required
                    >

                </div>


                <div>

                    <label for="sexo">
                        Sexo
                    </label>

                    <select
                        id="sexo"
                        name="sexo"
                        required
                    >

                        <option value="">
                            Selecione
                        </option>

                        <option value="M">
                            Masculino
                        </option>

                        <option value="F">
                            Feminino
                        </option>

                        <option value="Outro">
                            Outro
                        </option>

                    </select>

                </div>


                <div>

                    <label for="telefone">
                        Telefone
                    </label>

                    <input
                        type="tel"
                        id="telefone"
                        name="telefone"
                        placeholder="Digite seu telefone"
                        required
                    >

                </div>


                <div>

                    <label for="cep">
                        CEP
                    </label>

                    <input
                        type="text"
                        id="cep"
                        name="cep"
                        placeholder="Digite seu CEP"
                        maxlength="9"
                        required
                    >

                </div>


                <div>

                    <label for="logradouro">
                        Logradouro
                    </label>

                    <input
                        type="text"
                        id="logradouro"
                        name="logradouro"
                        placeholder="Rua, Avenida..."
                        required
                    >

                </div>


                <div>

                    <label for="numero">
                        Número
                    </label>

                    <input
                        type="text"
                        id="numero"
                        name="numero"
                        placeholder="Número"
                        required
                    >

                </div>


                <div>

                    <label for="complemento">
                        Complemento
                    </label>

                    <input
                        type="text"
                        id="complemento"
                        name="complemento"
                        placeholder="Apartamento, casa..."
                    >

                </div>


                <div>

                    <label for="bairro">
                        Bairro
                    </label>

                    <input
                        type="text"
                        id="bairro"
                        name="bairro"
                        placeholder="Digite seu bairro"
                        required
                    >

                </div>


                <div>

                    <label for="cidade">
                        Cidade
                    </label>

                    <input
                        type="text"
                        id="cidade"
                        name="cidade"
                        placeholder="Digite sua cidade"
                        required
                    >

                </div>


                <div>

                    <label for="estado">
                        Estado
                    </label>

                    <input
                        type="text"
                        id="estado"
                        name="estado"
                        placeholder="SP"
                        maxlength="2"
                        required
                    >

                </div>


                <div>

                    <label for="tipo_sanguineo">
                        Tipo sanguíneo
                    </label>

                    <select
                        id="tipo_sanguineo"
                        name="tipo_sanguineo"
                    >

                        <option value="">
                            Não informado
                        </option>

                        <option value="A+">A+</option>
                        <option value="A-">A-</option>
                        <option value="B+">B+</option>
                        <option value="B-">B-</option>
                        <option value="AB+">AB+</option>
                        <option value="AB-">AB-</option>
                        <option value="O+">O+</option>
                        <option value="O-">O-</option>

                    </select>

                </div>


                <div>

                    <label for="observacoes">
                        Observações
                    </label>

                    <textarea
                        id="observacoes"
                        name="observacoes"
                        placeholder="Informações importantes"
                        rows="4"
                    ></textarea>

                </div>


                <div>

                    <label for="protocolo_emergencia">
                        Protocolo de emergência
                    </label>

                    <textarea
                        id="protocolo_emergencia"
                        name="protocolo_emergencia"
                        placeholder="Informações para situações de emergência"
                        rows="4"
                    ></textarea>

                </div>


                <button type="submit">
                    Salvar dados
                </button>

            </form>


            <p>

                <a href="dashboard-paciente.php">
                    Voltar para o dashboard
                </a>

            </p>

        </section>

    </main>


    <footer>

        <p>
            &copy; 2026 MedCare
        </p>

    </footer>

</body>

</html>