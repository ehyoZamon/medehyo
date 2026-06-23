<?php
header("Access-Control-Allow-Origin: *");
$mysqli=new mysqli("localhost","ehyozamon_ehyo","!McDuck12070905","ehyozamon_ehyo") or die("error");
if(isset($_REQUEST["email"])){
    $mysqli->query(sprintf("INSERT INTO subscribers(email) values('%s')",$mysqli->real_escape_string($_REQUEST["email"]))) or die($mysqli->error());
    echo json_encode(array("message"=>"success"));
}
exit();
?>