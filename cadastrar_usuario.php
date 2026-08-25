<?php

require_once "conexao.php";

$nome = $_POST["nome"];
$email = $_POST["email"];
$senha = $_POST["senha"];
$tipo = $_POST["tipo"];


/*
 * Verifica se o e-mail já existe
 */

$sql_verifica = "SELECT id_usuario FROM usuarios WHERE email = ?";

$stmt_verifica = $conexao->prepare($sql_verifica);

$stmt_verifica->bind_param("s", $email);

$stmt_verifica->execute();

$resultado = $stmt_verifica->get_result();


if ($resultado->num_rows > 0) {

    echo "Este e-mail já está cadastrado.";

    $stmt_verifica->close();
    $conexao->close();

    exit;
}


$stmt_verifica->close();


/*
 * Criptografa a senha
 */

$senha_hash = password_hash($senha, PASSWORD_DEFAULT);


/*
 * Cadastra o usuário
 */

$sql = "INSERT INTO usuarios (nome, email, senha, tipo)
        VALUES (?, ?, ?, ?)";

$stmt = $conexao->prepare($sql);

$stmt->bind_param(
    "ssss",
    $nome,
    $email,
    $senha_hash,
    $tipo
);


if ($stmt->execute()) {

    echo "Usuário cadastrado com sucesso!";

} else {

    echo "Erro ao cadastrar usuário.";

}


$stmt->close();
$conexao->close();

?>