<?php
session_start();
include 'temp/bd.php';
if(!empty($_POST)){
    $fio=($_POST['fio']);
    $name=($_POST['name']);
    $marka=($_POST['marka']);
    $date=($_POST['date']);
    $dont=($_POST['dont']);
    $time=($_POST['time']);
    $price=($_POST['price']);
    $sql="INSERT INTO `remont`(`fio`, `name`, `marka`, `date`, `dont`, `time`, `price`, `status`, `real_price`, `payment_processing`, `issuance_of_the_product`) 
    VALUES ('$fio','$name','$marka','$date','$dont','$time','$price', 'ремонт ещё не начался', 'пока не определена', 'не выдана', 'Выдача не выполнена')";
     $res=$mysqli->query($sql);
     //var_dump($sql);
     header('Location:forremont.php');
}
?>