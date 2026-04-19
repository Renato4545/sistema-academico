<?php
function checkRole($role){
    if($_SESSION['user']['role'] != $role){
        die("Acesso negado");
    }
}
?>