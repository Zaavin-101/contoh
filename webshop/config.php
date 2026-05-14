<?php

error_reporting(E_ALL);
ini_set('display_errors',1);

session_start();


$conn=mysqli_connect(

"localhost",
"shop",
"123",
"webshop"

);


if(!$conn){

die(mysqli_connect_error());

}
?>