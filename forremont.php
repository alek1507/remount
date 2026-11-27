<?php
session_start();
include 'temp/bd.php';
include 'temp/head.php';
include 'temp/nav.php';
?>
<h1>Ремонт:</h1>
<table class="table">
  <thead>
    <tr>
      <th scope="col">Индентифиционный номер</th>
      <th scope="col">Ф.И.О.</th>
      <th scope="col">Наименование изделия</th>
      <th scope="col">Марка изделия</th>
      <th scope="col">Дата</th>
      <th scope="col">Неисправность</th>
      <th scope="col">Оценочное время на ремонт</th>
      <th scope="col">Примерная стоимость</th>
      <th scope="col">Статус ремонта</th>
      <th scope="col">Реальная стоимость</th>
      <th scope="col">Выполненная оплата</th>
      <th scope="col"> </th>
      <th scope="col"> </th>
    </tr>
  </thead>
  <tbody>
    <?php
    $sql="SELECT * FROM remont WHERE status='ремонт ещё не начался'";
    $res=$mysqli->query($sql);
    foreach($res as $row){
        if($row['status']=='ремонт ещё не начался'){
         $remont='<a class="link-opacity-50-hover" href="vipolnen.php?id_remont='.$row['id_remont'].'">Ремонт идёт</a>';   
        }else{
            $remont='';
        }
    echo'<tr>
      <th scope="row">'.$row['id_remont'].'</th>
      <td>'.$row['fio'].'</td>
      <td>'.$row['name'].'</td>
      <td>'.$row['marka'].'</td>
      <td>'.$row['data'].'</td>
      <td>'.$row['dont'].'</td>
      <td>'.$row['time'].'</td>
      <td>'.$row['price'].'</td>
      <td>'.$row['status'].'</td>
      <td>'.$row['real_price'].'</td>
      <td>'.$row['payment_processing'].'</td>
      <td>'.$remont.'</td>
    </tr>';
    }
    ?>
  </tbody>
</table>