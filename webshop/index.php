<?php

include "config.php";


if(!isset($_SESSION['user'])){

header("Location: login.php");

}


$data=mysqli_query(

$conn,

"SELECT * FROM products"

);


$cart_count=0;


if(isset($_SESSION['cart'])){

foreach($_SESSION['cart'] as $qty){

$cart_count += $qty;

}

}

?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">


<title>Luxury Watch</title>


<script src="https://cdn.tailwindcss.com"></script>

</head>



<body class="bg-black text-white">


<!-- NAVBAR -->

<nav class="flex justify-between items-center px-10 py-5 border-b border-zinc-800">


<h1 class="text-2xl font-bold text-yellow-500">

Luxury Watch

</h1>



<div class="space-x-6">


<a
href="index.php"
class="hover:text-yellow-500">

Home

</a>



<a
href="#products"
class="hover:text-yellow-500">

Products

</a>



<a
href="checkout.php"
class="hover:text-yellow-500">

Cart (<?= $cart_count ?>)

</a>



<a
href="logout.php"
class="hover:text-red-500">

Logout

</a>


</div>


</nav>



<!-- HERO -->

<section class="text-center py-20">


<h1 class="text-5xl font-bold mb-5">

Premium Watch Collection

</h1>


<p class="text-zinc-400">

Elegant • Luxury • Limited Edition

</p>

<p class="text-zinc-300 mt-6 max-w-3xl mx-auto leading-8">


Temukan koleksi jam tangan premium terbaik
yang dirancang dengan perpaduan presisi,
kemewahan, dan kualitas kelas dunia.


Setiap produk dipilih secara eksklusif
untuk menghadirkan kesan elegan,
percaya diri, dan berkelas
dalam setiap aktivitas Anda.


Luxury Watch bukan sekadar jam tangan,
melainkan simbol identitas, gaya hidup,
dan penghargaan terhadap detail sempurna.


</p>


</section>



<!-- PRODUCT -->

<section
id="products"
class="px-10 pb-20">


<div class="grid grid-cols-3 gap-8">


<?php while($p=mysqli_fetch_assoc($data)){ ?>


<div class="bg-zinc-900 rounded-xl p-5">


<img

src="<?= $p['image']; ?>"

class="rounded-lg w-full h-64 object-cover"

>



<h2 class="text-xl mt-4">

<?= $p['name']; ?>

</h2>



<p class="text-yellow-500 mt-2">

Rp <?= number_format($p['price']); ?>

</p>



<p class="text-zinc-400 mt-2">

Stock :
<?= $p['stock']; ?>

</p>



<?php if($p['stock'] > 0){ ?>


<a

href="cart.php?id=<?= $p['id']; ?>"

class="bg-yellow-500
text-black
px-5
py-2
rounded
mt-4
w-full
block
text-center
font-bold"

>

Add Cart

</a>


<?php }else{ ?>


<button

disabled

class="bg-zinc-700
text-zinc-400
px-5
py-2
rounded
mt-4
w-full
cursor-not-allowed"

>

Stock Habis

</button>


<?php } ?>


</div>


<?php } ?>


</div>

</section>



<!-- FOOTER -->

<footer class="border-t border-zinc-800 p-8 text-center text-zinc-400">


Luxury Watch © 2026

</footer>



</body>
</html>