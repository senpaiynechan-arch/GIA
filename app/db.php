<?php
$dsn = 'mysql:host=localhost;port=3307;dbname=gia_db;charset=utf8';
$pdo = new PDO($dsn, 'root', '');
$pdo -> setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);


?>