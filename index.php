<?php
require_once __DIR__. '../app/db.php';


$sql = "SELECT * FROM materials";
$material = $pdo->query($sql)->fetchAll();
function calc($price, $count) {
    return (float)$price * (float)$count;
}

function chek($inStorage, $minInStorage, $prise){
    $inStorage = (float)$inStorage;
    $minInStorage = (float)$minInStorage;
    $prise = (float)$prise;

    if($inStorage < $minInStorage){
        $diff = $minInStorage - $inStorage;
        $zakup = $diff * $prise;
        
        return [
            'count' => $diff,
            'total' => $zakup
        ];
    }
    return null; 
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="index.css">
    <title>Учет</title>
</head>
<body>
    <div class='header'>
        <div class = 'header_cont'>
            <img src="Мозаика.ico" style="width:64px;height:64px;"></img>
            <p class='about'>Система управления складом</p>
        </div>
        <a href='suppliers.php'>Поставщики</a>
    </div>
    <h1>Учет материалов на скалде</h1>
    <div class='main_wrap'>
        <?php foreach($material as $item): ?>
       <div class='content_wrap'>
            <div class='content'>
                <h2><?php echo $item['Тип материала']?> | <?php echo $item['Наименование материала']?></h2> 
                <p>Минимальное колличество: <?php echo $item['Минимальное количество']?> <?php echo $item['Единица измерения']?></p>
                <p>Колличество на скалде: <?php echo $item['Количество на складе']?> <?php echo $item['Единица измерения']?></p>
                <p>Цена: <?php echo (float)$item['Цена единицы материала']; ?> р / Единица измерения: <?php echo $item['Единица измерения']?></p>

                <?php 
                    $result = chek($item['Количество на складе'], $item['Минимальное количество'], $item['Цена единицы материала']); 
                ?>
                <?php if($result): ?>
                    <p>------------------------------------------------------</p>
                    <p>Нужно докупить: <?php echo $result['count']; ?> ед.</p>
                    <p>Сумма закупки: <?php echo $result['total']; ?> р.</p>
                <?php else: ?>
                    <p></p>
                <?php endif; ?>
            </div>
            <div>
                <h2> <?php  echo calc($item['Цена единицы материала'], $item['Минимальное количество']); ?> р</h2>
            </div>
        </div>
        <?php endforeach; ?>
    </div> 
</body>
</html>



