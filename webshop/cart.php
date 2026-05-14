<?php

include "config.php";


$id=$_GET['id'];


$product=mysqli_fetch_assoc(

mysqli_query(

$conn,

"SELECT *

FROM products

WHERE id=$id"

)

);



if(!$product){

die("Produk tidak ditemukan");

}



if($product['stock'] <= 0){

die("Stock habis");

}



$current_qty=
$_SESSION['cart'][$id] ?? 0;



if($current_qty >= $product['stock']){

die("Stock tidak mencukupi");

}



$_SESSION['cart'][$id]
=
$current_qty+1;



header("Location: index.php");

exit;