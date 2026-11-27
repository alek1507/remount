<?php
session_start();
include 'temp/bd.php';
$id_remont=$_GET['id_remont'];
$sql="UPDATE remont SET status='Ремонт окончен' WHERE id_remont='$id_remont'";
$res=$mysqli->query($sql);
header('Location:cassa.php');
//ремонтируется
?>