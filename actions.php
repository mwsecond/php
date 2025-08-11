<?php
session_start();
require 'connection.php';


$name = mysqli_real_escape_string($connection, trim($_POST['name']));
$email = mysqli_real_escape_string($connection, trim($_POST['email']));
$dateBirth = mysqli_real_escape_string($connection, trim($_POST['datebirth']));
$password = isset($_POST['password']) ? mysqli_real_escape_string($connection, password_hash(trim($_POST['password']), PASSWORD_DEFAULT)) : '';

$sql = "INSERT INTO usuarios (nome, email, data_nascimento, senha) VALUES ('$name', '$email', '$dateBirth', '$password')";
    
mysqli_query($connection, $sql);

if (mysqli_affected_rows($connection) > 0) {
    $_SESSION['mensagem'] = 'Usuário criado com sucesso';
    header('Location: index.php');
    exit;
} else {
    $_SESSION['mensagem'] = 'Usuário não foi criado';
    header('Location: index.php');
    exit;
}


?>