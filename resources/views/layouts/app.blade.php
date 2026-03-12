<!DOCTYPE html>
<html>
<head>

<title>Food Ordering System</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
background: linear-gradient(135deg,#ff7e5f,#feb47b);
min-height:100vh;
font-family: 'Poppins', sans-serif;
}

.navbar{
background:#e23744;
}

.navbar-brand{
color:white;
font-weight:bold;
font-size:22px;
}

.sidebar{
width:220px;
height:100vh;
position:fixed;
background:#1c1c1c;
padding-top:20px;
}

.sidebar a{
display:block;
color:white;
padding:12px 20px;
text-decoration:none;
}

.sidebar a:hover{
background:#e23744;
}

.content{
margin-left:240px;
padding:30px;
}

.food-card{
border-radius:12px;
overflow:hidden;
box-shadow:0 6px 18px rgba(0,0,0,0.2);
transition:0.3s;
}

.food-card:hover{
transform:scale(1.05);
}

.food-img{
height:180px;
object-fit:cover;
}

.price{
color:#e23744;
font-weight:bold;
}

</style>

</head>

<body>

<nav class="navbar navbar-dark">
<div class="container-fluid">
<span class="navbar-brand">🍽 FoodHub</span>
</div>
</nav>

<div class="sidebar">

<a href="/dashboard">Dashboard</a>
<a href="/menu">Menu</a>
<a href="/cart">Cart</a>
<a href="/orders">Orders</a>
<a href="/users">Users</a>
<a href="/settings">Settings</a>

</div>

<div class="content">

@yield('content')

</div>

</body>
</html>