<?php
include "../config.php";

$user_id = $_SESSION['user']['id'];

$foto = $_FILES['foto']['name'];
move_uploaded_file($_FILES['foto']['tmp_name'], "../uploads/".$foto);

$stmt = $conn->prepare("INSERT INTO fichas (user_id, curso_id, foto, estado) VALUES (?, ?, ?, 'submetida')");
$stmt->execute([$user_id, $_POST['curso'], $foto]);

echo "Ficha submetida!";

echo '
<form action="/sistema_academico/dashboard.php">
    <button type="submit">Voltar ao Dashboard</button>
</form>
';

//echo "<br><br><button onclick='history.back()'>Voltar</button>";