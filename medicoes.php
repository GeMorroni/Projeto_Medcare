<?php

session_start();

if (!isset($_SESSION["id_usuario"])) {

    header("Location: login.html");
    exit;

}

$id_usuario = $_SESSION["id_usuario"];

require_once "conexao.php";


/*
 * Descobre o paciente relacionado ao usuário
 */

$sql_paciente = "SELECT id_paciente
                 FROM pacientes
                 WHERE id_usuario = ?";

$stmt_paciente = $conexao->prepare($sql_paciente);

$stmt_paciente->bind_param("i", $id_usuario);

$stmt_paciente->execute();

$resultado_paciente = $stmt_paciente->get_result();


if ($resultado_paciente->num_rows === 0) {

    echo "Este usuário ainda não possui cadastro de paciente.";

    $stmt_paciente->close();
    $conexao->close();

    exit;
}


$paciente = $resultado_paciente->fetch_assoc();

$id_paciente = $paciente["id_paciente"];

$stmt_paciente->close();


/*
 * Busca as medições desse paciente
 */

$sql = "SELECT
            id_medicao,
            id_dispositivo,
            data_hora,
            pressao_sistolica,
            pressao_diastolica,
            frequencia_cardiaca,
            saturacao_oxigenio,
            glicemia,
            observacao
        FROM medicoes
        WHERE id_paciente = ?
        ORDER BY data_hora DESC";

$stmt = $conexao->prepare($sql);

$stmt->bind_param("i", $id_paciente);

$stmt->execute();

$resultado = $stmt->get_result();

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>

    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="css/style.css">

    <title>MedCare - Minhas medições</title>

</head>

<body>

    <header>

        <h1>MedCare</h1>

        <p>Minhas medições</p>

    </header>


    <main>

        <section>

            <h2>Minhas medições</h2>


            <?php if ($resultado->num_rows > 0): ?>

                <table>

                    <thead>

                        <tr>

                            <th>Data e hora</th>
                            <th>Pressão</th>
                            <th>Frequência cardíaca</th>
                            <th>Saturação</th>
                            <th>Glicemia</th>
                            <th>Observação</th>

                        </tr>

                    </thead>


                    <tbody>

                        <?php while ($medicao = $resultado->fetch_assoc()): ?>

                            <tr>

                                <td>
                                    <?php echo htmlspecialchars($medicao["data_hora"]); ?>
                                </td>

                                <td>
                                    <?php
                                    echo htmlspecialchars(
                                        $medicao["pressao_sistolica"]
                                    );
                                    ?>

                                    /

                                    <?php
                                    echo htmlspecialchars(
                                        $medicao["pressao_diastolica"]
                                    );
                                    ?>

                                    mmHg
                                </td>

                                <td>
                                    <?php
                                    echo htmlspecialchars(
                                        $medicao["frequencia_cardiaca"]
                                    );
                                    ?>

                                    bpm
                                </td>

                                <td>
                                    <?php
                                    echo htmlspecialchars(
                                        $medicao["saturacao_oxigenio"]
                                    );
                                    ?>

                                    %
                                </td>

                                <td>
                                    <?php
                                    echo htmlspecialchars(
                                        $medicao["glicemia"]
                                    );
                                    ?>
                                </td>

                                <td>
                                    <?php
                                    echo htmlspecialchars(
                                        $medicao["observacao"] ?? ""
                                    );
                                    ?>
                                </td>

                            </tr>

                        <?php endwhile; ?>

                    </tbody>

                </table>

            <?php else: ?>

                <p>
                    Nenhuma medição foi registrada ainda.
                </p>

            <?php endif; ?>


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

<?php

$stmt->close();
$conexao->close();

?>