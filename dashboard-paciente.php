<?php

session_start();

if (!isset($_SESSION["id_usuario"])) {

    header("Location: login.html");
    exit;

}

$id_usuario = $_SESSION["id_usuario"];
$nome = $_SESSION["nome"];

require_once "conexao.php";


/*
 * Busca o paciente relacionado ao usuário logado
 */

$sql_paciente = "SELECT id_paciente
                 FROM pacientes
                 WHERE id_usuario = ?";

$stmt_paciente = $conexao->prepare($sql_paciente);

$stmt_paciente->bind_param("i", $id_usuario);

$stmt_paciente->execute();

$resultado_paciente = $stmt_paciente->get_result();


if ($resultado_paciente->num_rows === 0) {

    echo "Cadastro de paciente não encontrado.";

    $stmt_paciente->close();
    $conexao->close();

    exit;
}


$paciente = $resultado_paciente->fetch_assoc();

$id_paciente = $paciente["id_paciente"];

$stmt_paciente->close();


/*
 * Busca a última medição do paciente
 */

$sql_medicao = "SELECT
                    data_hora,
                    pressao_sistolica,
                    pressao_diastolica,
                    frequencia_cardiaca,
                    saturacao_oxigenio,
                    glicemia,
                    observacao
                FROM medicoes
                WHERE id_paciente = ?
                ORDER BY data_hora DESC
                LIMIT 1";

$stmt_medicao = $conexao->prepare($sql_medicao);

$stmt_medicao->bind_param("i", $id_paciente);

$stmt_medicao->execute();

$resultado_medicao = $stmt_medicao->get_result();

$ultima_medicao = null;

if ($resultado_medicao->num_rows > 0) {

    $ultima_medicao = $resultado_medicao->fetch_assoc();

}

$stmt_medicao->close();


/*
 * Busca o dispositivo do paciente
 */

$sql_dispositivo = "SELECT
                        id_dispositivo,
                        nome,
                        modelo,
                        numero_serie,
                        versao_firmware,
                        status
                    FROM dispositivos
                    WHERE id_paciente = ?
                    LIMIT 1";

$stmt_dispositivo = $conexao->prepare($sql_dispositivo);

$stmt_dispositivo->bind_param("i", $id_paciente);

$stmt_dispositivo->execute();

$resultado_dispositivo = $stmt_dispositivo->get_result();

$dispositivo = null;

if ($resultado_dispositivo->num_rows > 0) {

    $dispositivo = $resultado_dispositivo->fetch_assoc();

}

$stmt_dispositivo->close();

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>

    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="css/style.css">

    <title>MedCare - Dashboard</title>

</head>

<body>

    <header>

        <h1>MedCare</h1>

        <p>Monitoramento e cuidado para sua saúde</p>

    </header>


    <main>

        <section>

            <h2>
                Olá, <?php echo htmlspecialchars($nome); ?>!
            </h2>

            <p>
                Bem-vindo ao seu painel de saúde.
            </p>


            <!-- Última medição -->

            <section>

                <h3>Última medição</h3>


                <?php if ($ultima_medicao !== null): ?>

                    <p>
                        <strong>Pressão arterial:</strong>

                        <?php
                        echo htmlspecialchars(
                            $ultima_medicao["pressao_sistolica"]
                        );
                        ?>

                        /

                        <?php
                        echo htmlspecialchars(
                            $ultima_medicao["pressao_diastolica"]
                        );
                        ?>

                        mmHg
                    </p>


                    <p>
                        <strong>Frequência cardíaca:</strong>

                        <?php
                        echo htmlspecialchars(
                            $ultima_medicao["frequencia_cardiaca"]
                        );
                        ?>

                        bpm
                    </p>


                    <p>
                        <strong>Saturação:</strong>

                        <?php
                        echo htmlspecialchars(
                            $ultima_medicao["saturacao_oxigenio"]
                        );
                        ?>

                        %
                    </p>


                    <p>
                        <strong>Glicemia:</strong>

                        <?php
                        echo htmlspecialchars(
                            $ultima_medicao["glicemia"]
                        );
                        ?>

                    </p>


                    <p>
                        <strong>Data:</strong>

                        <?php
                        echo htmlspecialchars(
                            $ultima_medicao["data_hora"]
                        );
                        ?>

                    </p>


                    <p>

                        <a href="medicoes.php">
                            Ver histórico completo
                        </a>

                    </p>


                <?php else: ?>

                    <p>
                        Nenhuma medição registrada ainda.
                    </p>

                <?php endif; ?>

            </section>


            <!-- Menu principal -->

            <section>

                <h3>Meu painel</h3>


                <div>

                    <a href="dados-paciente.php">
                        <h4>Meus dados</h4>

                        <p>
                            Visualizar e atualizar meus dados.
                        </p>
                    </a>

                </div>


                <div>

                    <a href="medicoes.php">
                        <h4>Minhas medições</h4>

                        <p>
                            Consultar meu histórico de medições.
                        </p>
                    </a>

                </div>


                <div>

                    <a href="#">
                        <h4>Meu dispositivo</h4>

                        <?php if ($dispositivo !== null): ?>

                            <p>
                                <?php
                                echo htmlspecialchars(
                                    $dispositivo["nome"]
                                );
                                ?>
                            </p>

                            <p>
                                Status:
                                <?php
                                echo htmlspecialchars(
                                    $dispositivo["status"]
                                );
                                ?>
                            </p>

                        <?php else: ?>

                            <p>
                                Nenhum dispositivo cadastrado.
                            </p>

                        <?php endif; ?>

                    </a>

                </div>


                <div>

                    <a href="#">
                        <h4>Meu responsável</h4>

                        <p>
                            Gerenciar responsável.
                        </p>
                    </a>

                </div>

            </section>


            <p>

                <a href="logout.php">
                    Sair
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

<?php

$conexao->close();

?>