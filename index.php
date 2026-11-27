<?php
session_start();
include 'temp/bd.php';
include 'temp/head.php';
include 'temp/nav.php';
?>
<div style="display: flex; flex-direction: column; align-items: center;">
<form method="POST" action="priemka.php" style="border: 2px solid #90d1f7; padding: 20px; border-radius: 8px; width: 90%; max-width: 700px;">
  <div style="color: #90d1f7;">
  <h1>Приёмка:</h1>
  </div>
<div class="form-floating mb-3">
  <input type="text" class="form-control" name="fio" required pattern="[А-Яа-яЁ-ё\s]*">
  <label for="floatingInput">Ф.И.О. владельца изделия</label>
</div>
<div class="form-floating mb-3">
  <input type="text" class="form-control" name="name" required>
  <label for="floatingInput">Наименгование изделия</label>
</div>
<div class="form-floating mb-3">
  <input type="text" class="form-control" name="marka" required>
  <label for="floatingInput">Марка изделия</label>
</div>
<div class="form-floating mb-3">
  <input type="date" class="form-control" name="date" required>
  <label for="floatingInput">Дата приёма в ремонт</label>
</div>
<div class="form-floating mb-3">
  <input type="text" class="form-control" name="dont" required pattern="[А-Яа-яЁ-ё\s]*">
  <label for="floatingInput">Неисправность</label>
</div>
<div class="form-floating mb-3">
  <input type="time" class="form-control" name="time">
  <label for="floatingInput">Оценочное время на ремонт</label>
</div>
<div class="form-floating mb-3">
  <input type="number" class="form-control" name="price" required minlength="3" maxlength="7">
  <label for="floatingInput">Прмерняа стоимость ремонта</label>
</div>
<br>
<button type="submit" class="btn btn-primary">Отправить</button>
</form>
</div>