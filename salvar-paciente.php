<?php

session_start();

if (!isset($_SESSION["id_usuario"])) {

    header("Location: login.html");
    exit;

}

$id_usuario = $_SESSION["id_usuario"];

require_once "conexao.php";


$cpf = $_POST["cpf"];
$data_nascimento = $_POST["data_nascimento"];
$sexo = $_POST["sexo"];
$telefone = $_POST["telefone"];
$cep = $_POST["cep"];
$logradouro = $_POST["logradouro"];
$numero = $_POST["numero"];
$complemento = $_POST["complemento"];
$bairro = $_POST["bairro"];
$cidade = $_POST["cidade"];
$estado = $_POST["estado"];
$tipo_sanguineo = $_POST["tipo_sanguineo"];
$observacoes = $_POST["observacoes"];
$protocolo_emergencia = $_POST["protocolo_emergencia"];


/*
 * Verifica se o usuário já possui cadastro de paciente
 */

$sql_verifica = "SELECT id_paciente
                 FROM pacientes
                 WHERE id_usuario = ?";

$stmt_verifica = $conexao->prepare($sql_verifica);

$stmt_verifica->bind_param("i", $id_usuario);

$stmt_verifica->execute();

$resultado = $stmt_verifica->get_result();


if ($resultado->num_rows > 0) {

    echo "Este usuário já possui cadastro de paciente.";

    $stmt_verifica->close();
    $conexao->close();

    exit;
}

$stmt_verifica->close();


/*
 * Insere os dados do paciente
 */

$sql = "INSERT INTO pacientes (
            id_usuario,
            cpf,
            data_nascimento,
            sexo,
            telefone,
            cep,
            logradouro,
            numero,
            complemento,
            bairro,
            cidade,
            estado,
            tipo_sanguineo,
            observacoes,
            protocolo_emergencia
        )
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conexao->prepare($sql);

$stmt->bind_param(
    "issssssssssssss",
    $id_usuario,
    $cpf,
    $data_nascimento,
    $sexo,
    $telefone,
    $cep,
    $logradouro,
    $numero,
    $complemento,
    $bairro,
    $cidade,
    $estado,
    $tipo_sanguineo,
    $observacoes,
    $protocolo_emergencia
);


if ($stmt->execute()) {

    header("Location: dashboard-paciente.php");
    exit;

} else {

    echo "Erro ao salvar os dados do paciente: " . $stmt->error;

}


$stmt->close();
$conexao->close();

?>