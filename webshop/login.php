<?php

include "config.php";


if(isset($_POST['login'])){

$username=$_POST['username'];

$password=$_POST['password'];


$q=mysqli_query(

$conn,

"SELECT * FROM users
WHERE username='$username'
AND password='$password'"

);


$user=mysqli_fetch_assoc($q);


if($user){

$_SESSION['user']=$user;


if($user['role']=="admin"){

header("Location: admin/dashboard.php");

}else{

header("Location: index.php");

}

}

}
?>

<!DOCTYPE html>
<html>

<head>

<script src="https://cdn.tailwindcss.com"></script>

</head>


<body class="bg-black flex justify-center items-center h-screen">

<form
method="POST"
class="bg-zinc-900 p-10 rounded-xl w-96">


<h1 class="text-white text-3xl mb-8">

Luxury Watch

</h1>


<input
name="username"
placeholder="Username"
class="w-full p-3 mb-4 rounded">


<input
type="password"
name="password"
placeholder="Password"
class="w-full p-3 mb-4 rounded">


<button
name="login"
class="w-full bg-yellow-500 p-3 rounded">

LOGIN

</button>

</form>

</body>
</html>