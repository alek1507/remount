<?php
session_start();
include 'temp/bd.php';
if(!empty($_POST)){
    $real=($_POST['real']);
    $id_remont=($_POST['id_remont']);
$sql="UPDATE remont SET real_price='$real' WHERE id_remont='$id_remont'";
//var_dump($sql);
$res=$mysqli->query($sql);
header('Location:forremont.php');
}
//ремонтируется
?>