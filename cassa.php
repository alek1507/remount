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
       <th scope="col">Выдача изделия</th>
      <th scope="col"> </th>
      <th scope="col"> </th>
    </tr>
  </thead>
  <tbody>
    <?php
    $sql="SELECT * FROM remont WHERE status='Ремонт идёт'";
    $res=$mysqli->query($sql);
    foreach($res as $row){
          if($row['status']=='Ремонт идёт'){
         $end='<a class="link-opacity-50-hover" href="end.php?id_remont='.$row['id_remont'].'">Ремонт окончен</a>';   
        }else{
            $end='';
        }
        if($row['payment_processing']=='не выдана'){
         $vidana='<a class="link-opacity-50-hover" href="vidana.php?id_remont='.$row['id_remont'].'">Ремонт оплачен</a>';   
        }else{
            $vidana='';
        }
                if($row['issuance_of_the_product']=='Выдача не выполнена'){
         $vidana_izdelia='<a class="link-opacity-50-hover" href="vidana_izdelia.php?id_remont='.$row['id_remont'].'">Выдача выполнена</a>';   
        }else{
            $vidana_izdelia='';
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
    <td>'.$row['issuance_of_the_product'].'</td>
      <td>'.$vidana.'</td>
      <td>'.$vidana_izdelia.'</td>
      <td>'.$end.'</td>
    </tr>';
    }
    ?>
  </tbody>
</table>