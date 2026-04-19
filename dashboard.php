<?php 
include "config.php";

if (!isset($_SESSION['user'])) {
    header("Location: /sistema_academico/login.php");
    exit;
}

$user = $_SESSION['user'];

echo "Bem-vindo ".$user['nome']."<br><br>";

if($user['role']=='aluno'){
    echo "<a href='aluno/ficha.php'>Ficha</a><br>";
    echo "<a href='aluno/pedido.php'>Pedido</a><br>";
    echo "<a href='aluno/estado.php'>Estado</a><br>";
}

if($user['role']=='gestor'){
    echo "<a href='gestor/cursos.php'>Cursos</a><br>";
    echo "<a href='gestor/ucs.php'>UCs</a><br>";
    echo "<a href='gestor/plano_estudos.php'>Plano Estudos</a><br>";
    echo "<a href='gestor/validar_fichas.php'>Fichas</a><br>";
}

if($user['role']=='funcionario'){
    echo "<a href='funcionario/validar_pedidos.php'>Pedidos</a><br>";
    echo "<a href='funcionario/pautas.php'>Pautas</a><br>";
}

echo "<br>
<form action='logout.php'>
    <button type='submit'>Logout</button>
</form>";
?>