<?php
require_once __DIR__. '../app/db.php';


$sql = "SELECT * FROM supplier";
$suplllires = $pdo->query($sql)->fetchAll();


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="suppliers.css">
    <title>Поставщики</title>
</head>
<body>
    <div class='header'>
        <div class = 'header_cont'>
            <img src="Мозаика.ico" style="width:64px;height:64px;"></img>
            <p class='about'>Система управления складом</p>
        </div>
        <a href='suppliers.php'>Учет материалов на скалде</a>
    </div>
    <h1>Поставщики</h1>
        <div class='main_wrap'>
            <?php foreach($suplllires as $suplllire): ?>
            <div class='content_wrap'>
            <div class='content'>
                <h2><?php echo $suplllire['Наименование поставщика']?></h2> 
                <p>Тип поставщика: <?php echo $suplllire['Тип поставщика']?></p>
                <p>ИНН поставщика: <?php echo $suplllire['ИНН']?></p>
                <p>Рейтинг: <?php echo $suplllire['Рейтинг']; ?></p>
                <p>Дата начала работы с поставщиком: <?php echo $suplllire['Дата начала работы с поставщиком']; ?></p>
            </div>
        </div>
            <?php endforeach; ?>
        </div> 
</body>
</html>

