<?php

include "config.php";


$total=0;


foreach(
$_SESSION['cart']
as $id=>$qty
){

$p=mysqli_fetch_assoc(

mysqli_query(
$conn,
"SELECT * FROM products
WHERE id=$id"
)

);


$total +=
$p['price']*$qty;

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

$p=mysqli_fetch_assoc(

mysqli_query(
$conn,
"SELECT * FROM products
WHERE id=$id"
)

);


$subtotal=
$p['price']*$qty;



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
WHERE id=$id"

);

}


unset($_SESSION['cart']);


header(
"Location: receipt.php?id=$order_id"
);