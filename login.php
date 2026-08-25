<?php

session_start();

require_once "conexao.php";

$email = $_POST["email"];
$senha = $_POST["senha"];


/*
 * Procura o usuário pelo e-mail
 */

$sql = "SELECT id_usuario, nome, senha, tipo
        FROM usuarios
        WHERE email = ?";

$stmt = $conexao->prepare($sql);

$stmt->bind_param("s", $email);

$stmt->execute();

$resultado = $stmt->get_result();


/*
 * Verifica se encontrou o usuário
 */

if ($resultado->num_rows === 0) {

    echo "E-mail ou senha incorretos.";

    $stmt->close();
    $conexao->close();

    exit;
}


$usuario = $resultado->fetch_assoc();


/*
 * Verifica a senha
 */

if (!password_verify($senha, $usuario["senha"])) {

    echo "E-mail ou senha incorretos.";

    $stmt->close();
    $conexao->close();

    exit;
}


/*
 * Login realizado com sucesso
 *
 * Guardamos os dados do usuário
 * na sessão.
 */

$_SESSION["id_usuario"] = $usuario["id_usuario"];
$_SESSION["nome"] = $usuario["nome"];
$_SESSION["tipo"] = $usuario["tipo"];


/*
 * Redireciona de acordo com o tipo
 */

if ($usuario["tipo"] === "Paciente") {

    header("Location: dashboard-paciente.php");
    exit;

} elseif ($usuario["tipo"] === "Responsavel") {

    header("Location: dashboard-responsavel.php");
    exit;

}
$stmt->close();
$conexao->close();

?>