<?php

include "config.php";


if(empty($_SESSION['cart'])){

die("Cart kosong");

}


mysqli_begin_transaction($conn);


try{


$total=0;



foreach(
$_SESSION['cart']
as $id=>$qty
){


$product=mysqli_fetch_assoc(

mysqli_query(

$conn,

"SELECT *

FROM products

WHERE id=$id

FOR UPDATE"

)

);



if(!$product){

throw new Exception("Produk tidak ditemukan");

}



if($product['stock'] < $qty){

throw new Exception(

"Stock ".$product['name']." habis"

);

}



$total +=
$product['price']*$qty;

}



mysqli_query(

$conn,

"INSERT INTO orders(

user_id,
total

)

VALUES(

'".$_SESSION['user']['id']."',
'$total'

)"

);


$order_id=
mysqli_insert_id($conn);




foreach(
$_SESSION['cart']
as $id=>$qty
){


$product=mysqli_fetch_assoc(

mysqli_query(

$conn,

"SELECT *

FROM products

WHERE id=$id"

)

);



$subtotal=
$product['price']*$qty;



mysqli_query(

$conn,

"INSERT INTO order_detail(

order_id,
product_id,
qty,
subtotal

)

VALUES(

'$order_id',
'$id',
'$qty',
'$subtotal'

)"

);




mysqli_query(

$conn,

"UPDATE products

SET stock=stock-$qty

WHERE id=$id

AND stock >= $qty"

);



if(mysqli_affected_rows($conn)==0){

throw new Exception(

"Gagal update stock"

);

}


}



mysqli_commit($conn);



unset($_SESSION['cart']);



header(
"Location: receipt.php?id=$order_id"
);

exit;



}catch(Exception $e){


mysqli_rollback($conn);


die(

"Checkout gagal : "
.$e->getMessage()

);


}