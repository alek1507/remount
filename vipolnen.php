<?php
session_start();
include 'temp/bd.php';
$id_remont=$_GET['id_remont'];
$sql="UPDATE remont SET status='Ремонт идёт', real_price='10000' WHERE id_remont='$id_remont'";
//var_dump($sql);
$res=$mysqli->query($sql);
header('Location:cassa.php');
//ремонтируется
?>