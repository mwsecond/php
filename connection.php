<?php
    define('HOST', '127.0.0.1');
    define('USUARIO', 'root');
    define('SENHA', '1235');
    define('DB', 'php_form');

    $connection = mysqli_connect(HOST, USUARIO, SENHA, DB) or die ('Connection was not possible');
?>