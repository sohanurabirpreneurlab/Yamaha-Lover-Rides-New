<?php

// if(!empty($_SERVER['HTTP_REFERER'])) 
// {
    
$score = (int)$_REQUEST['score'];
$name = $_REQUEST['name'];
$phone = $_REQUEST['phone'];

$intended_url = "https://play.gamehobe.com/YamahaLoveRides/game/index.php?name=".$name."&number=".$phone;

// if($_SERVER['HTTP_REFERER'] === $intended_url) {

try
{
   $db = new PDO('mysql:host=localhost;dbname=serverpeace_yamaha', 'serverpeace_yamaha', '@#yamaha..//1234#@', array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"));

   $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} 
catch(PDOException $ex)
{
    echo $ex->getMessage();
}

$stmt = $db->prepare("INSERT INTO yamaha_loverides(name, phone, score) VALUES(?, ?, ?)");
$stmt->execute([$name, $phone, $score]);

$currentid = $db->lastInsertId();
echo $currentid;
// }
// } 




?>