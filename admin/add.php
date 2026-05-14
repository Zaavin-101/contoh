<?php

include "../config.php";


if(isset($_POST['save'])){


$name=$_POST['name'];

$price=$_POST['price'];

$stock=$_POST['stock'];

$image=$_POST['image'];


mysqli_query(

$conn,

"INSERT INTO products(

name,
price,
stock,
image

)

VALUES(

'$name',
'$price',
'$stock',
'$image'

)"

);


header("Location: dashboard.php");

}
?>

<script src="https://cdn.tailwindcss.com"></script>


<form
method="POST"
class="max-w-md mx-auto mt-20">


<input
name="name"
placeholder="Nama"
class="border p-3 w-full mb-3">


<input
name="price"
placeholder="Harga"
class="border p-3 w-full mb-3">


<input
name="stock"
placeholder="Stock"
class="border p-3 w-full mb-3">


<input
name="image"
placeholder="Link Gambar"
class="border p-3 w-full mb-3">


<button
name="save"
class="bg-green-500 p-3 w-full">

Simpan

</button>

</form>