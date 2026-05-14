<?php

include "../config.php";


$data=mysqli_query(

$conn,

"SELECT * FROM products"

);
?>

<!DOCTYPE html>
<html>

<head>

<script src="https://cdn.tailwindcss.com"></script>

</head>


<body class="bg-black text-white">


<div class="p-10">


<div class="flex justify-between mb-10">


<h1 class="text-4xl text-yellow-500">

ADMIN PANEL

</h1>


<div>

<a
href="add.php"
class="bg-green-500 px-4 py-2 rounded">

Tambah Produk

</a>


<a
href="../logout.php"
class="bg-red-500 px-4 py-2 rounded">

Logout

</a>

</div>

</div>



<?php while($p=mysqli_fetch_assoc($data)){ ?>


<div class="bg-zinc-900 p-5 rounded mb-5">


<h1>

<?= $p['name']; ?>

</h1>


<p>

Rp <?= number_format($p['price']); ?>

</p>


<p>

Stock:
<?= $p['stock']; ?>

</p>


<div class="mt-3">


<a

href="stock.php?id=<?= $p['id']; ?>"

class="bg-blue-500 px-3 py-2 rounded"

>

Tambah Stock

</a>



<a

href="delete.php?id=<?= $p['id']; ?>"

class="bg-red-500 px-3 py-2 rounded"

>

Delete

</a>


</div>

</div>


<?php } ?>

</div>

</body>
</html>