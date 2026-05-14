<?php

include "config.php";


$id=$_GET['id'];


$order=mysqli_fetch_assoc(

mysqli_query(

$conn,

"SELECT orders.*, users.username

FROM orders

JOIN users

ON orders.user_id=users.id

WHERE orders.id=$id"

)

);



$detail=mysqli_query(

$conn,

"SELECT

order_detail.*,
products.name

FROM order_detail

JOIN products

ON order_detail.product_id=products.id

WHERE order_id=$id"

);

?>

<!DOCTYPE html>
<html>

<head>

<title>Receipt</title>

<script src="https://cdn.tailwindcss.com"></script>

</head>



<body class="bg-zinc-100">


<div class="max-w-3xl mx-auto mt-10 mb-10">


<div class="bg-white rounded-xl shadow-lg p-10">


<!-- HEADER -->

<div class="flex justify-between items-center border-b pb-5">


<div>

<h1 class="text-3xl font-bold text-yellow-600">

Luxury Watch

</h1>


<p class="text-zinc-500">

Premium Watch Store

</p>

</div>



<div class="text-right">


<p class="font-bold">

INVOICE

</p>


<p class="text-zinc-500">

#<?= $order['id']; ?>

</p>

</div>

</div>



<!-- INFO -->

<div class="grid grid-cols-2 mt-8 gap-5">


<div>

<p class="text-zinc-500">

Customer

</p>


<p class="font-bold">

<?= $order['username']; ?>

</p>

</div>



<div class="text-right">


<p class="text-zinc-500">

Date

</p>


<p class="font-bold">

<?= $order['created_at']; ?>

</p>

</div>

</div>



<!-- TABLE -->

<table class="w-full mt-10">


<tr class="border-b">


<th class="text-left pb-3">

Product

</th>


<th>

Qty

</th>


<th>

Price

</th>


<th>

Subtotal

</th>


</tr>



<?php while($d=mysqli_fetch_assoc($detail)){ ?>


<tr class="border-b">


<td class="py-4">

<?= $d['name']; ?>

</td>


<td class="text-center">

<?= $d['qty']; ?>

</td>


<td class="text-center">

Rp <?= number_format($d['subtotal']/$d['qty']); ?>

</td>


<td class="text-center">

Rp <?= number_format($d['subtotal']); ?>

</td>


</tr>


<?php } ?>


</table>



<!-- TOTAL -->

<div class="mt-8 text-right">


<h1 class="text-3xl font-bold text-yellow-600">


Total :

Rp <?= number_format($order['total']); ?>


</h1>


<p class="text-green-600 mt-2">

PAID ✓

</p>

</div>



<!-- BUTTON -->

<div class="mt-10 flex gap-4">


<button

onclick="window.print()"

class="bg-yellow-500 text-black px-6 py-3 rounded"

>

Print

</button>



<a

href="index.php"

class="bg-black text-white px-6 py-3 rounded"

>

Back Shop

</a>


</div>



<!-- FOOTER -->

<div class="mt-10 border-t pt-5 text-center text-zinc-500">


Thank you for shopping at Luxury Watch

</div>


</div>

</div>

</body>
</html>