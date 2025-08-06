<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>navi page</title>

  
<style>

*{
   padding:0;
   margin:0;
   text-decoration:none;
   list-style:none;
   box-sizing:border-box;
}

body{
   font-family:montserrat;
}

.logo{
   background:black;
   color:darkcyan;
   font-size:35px;
   line-height:80px;
   padding:0 100px;
   font-weight:bold;
   width:100%;
   position: fixed;
   top:0;
}

nav {
   background:darkcyan;
   height:60px;
   width:100%;
   position: fixed;
   top: 80px;
}



nav{
   margin-right:20px;
}


nav .ul li{
   display:inline-block;
   align:left;
   line-height:60px;
   margin:10 5px;
}

nav .ul li a{
   color:white;
   font-size:17px;
   margin-left:200px;
   padding:3px 5px;
   border-radius:3px;
   text-transform:uppercase;
}

a.active,a:hover{
   background::#1b9bff;
   transition:.5s;
}

</style>

</head>


<body>

<header>
   <div class="logo">
      <h2>TravelWide</h2>
   </div>

<nav>
   <ul class="ul">
      <li><a href=" ">Home</a></li>
      <li><a href=" ">About Us</a></li>
      <li><a href="book.php">Booking</a></li>
      <li><a href="publish.php">Publish</a></li>
      <li><a class="active" href="admin_page.php">Login</a></li>
   </ul>
</nav>
</header>

</body>

</html>