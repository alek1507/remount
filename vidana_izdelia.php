<?php
session_start();
include 'temp/bd.php';
$id_remont=$_GET['id_remont'];
$sql="UPDATE remont SET issuance_of_the_product='Изделие выдано' WHERE id_remont='$id_remont'";
$res=$mysqli->query($sql);
header('Location:cassa.php');
//ремонтируется
?>