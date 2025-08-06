
<?php

@include 'config.php';

if(isset($_POST['add_bus'])){

   $bus_num = $_POST['bus_num'];
   $bus_name = $_POST['bus_name'];
   $bus_owner = $_POST['bus_owner'];
   $email = $_POST['email'];
   $description = $_POST['discription'];
   $bus_image = $_FILES['bus_image']['name'];
   $bus_image_tmp_name = $_FILES['bus_image']['tmp_name'];
   $bus_image_folder = 'uploaded_img/'.$bus_image;

   if(empty($bus_num) || empty($bus_name) || empty($bus_owner) || empty($email) || empty($description) || empty($bus_image))
   {
      $message[] = 'please fill out all';
   }
   else
   {
    
      $insert = "INSERT INTO publish_tb ( BusNumber, BusName, BusOwner, Email, Discription, Image) VALUES('$bus_num', '$bus_name', '$bus_owner', '$email','$description', '$bus_image')";
      $conn = mysqli_connect('localhost','root','','busBooking_db'); 
      $upload = mysqli_query($conn,$insert);
      if($upload)
      {
         move_uploaded_file($bus_image_tmp_name, $bus_image_folder);
         $message[] = 'new bus added successfully';
      }
      else{
         $message[] = 'could not add the bus';
      }
   }

};

if(isset($_GET['delete']))
{
   $id = $_GET['delete'];
   mysqli_query($conn, "DELETE FROM publish_tb WHERE id = $id");
   header('location:publish.php');
};
?>


<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>publish page</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

   <!-- custom css file link  -->
<style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600&display=swap');

:root{
   --green:#27ae60;
   --black:#333;
   --white:#fff;
   --bg-color:#eee;
   --box-shadow:0 .5rem 1rem rgba(0,0,0,.1);
   --border:.1rem solid var(--black);
}

*{
   font-family: 'Poppins', sans-serif;
   margin:0; padding:0;
   box-sizing: border-box;
   outline: none; border:none;
   text-decoration: none;
   text-transform: capitalize;
}

html{
   font-size: 62.5%;
   overflow-x: hidden;
}

.btn{
   display: block;
   width: 100%;
   cursor: pointer;
   border-radius: .5rem;
   margin-top: 1rem;
   font-size: 1.5rem;
   padding:1rem 1rem;
   background: var(--green);
   color:var(--white);
   text-align: center;
}

.btn:hover{
   background: var(--black);
}

.message{
   display: block;
   background: var(--bg-color);
   padding:1.5rem 1rem;
   font-size: 2rem;
   color:var(--black);
   margin-bottom: 2rem;
   text-align: center;
}

.container{
   max-width: 1200px;
   padding:2rem;
   margin:0 auto;
  
}

.admin-product-form-container.centered{
   display: flex;
   align-items: center;
   justify-content: center;
   min-height: 100vh;
}

.admin-product-form-container form{
   max-width: 50rem;
   margin:0 auto;
   padding:2rem;
   border-radius: .5rem;
   background: var(--bg-color);
}

.admin-product-form-container form h3{
   text-transform: uppercase;
   color:var(--black);
   margin-bottom: 1rem;
   text-align: center;
   font-size: 2.5rem;
}

.admin-product-form-container form .box{
   width: 100%;
   border-radius: .5rem;
   padding:1.2rem 1.5rem;
   font-size: 1.7rem;
   margin:1rem 0;
   background: var(--white);
   text-transform: none;
}

.product-display{
   margin:2rem 0;
}

.product-display .product-display-table{
   width: 100%;
   text-align: left;
}

.product-display .product-display-table thead{
   background: var(--bg-color);
}

.product-display .product-display-table th{
   padding:.9rem;
   font-size: 1.9rem;
}


.product-display .product-display-table td{
   padding:1rem;
   font-size: 1.5rem;
   border-bottom: var(--border);
}

.product-display .product-display-table .btn:first-child{
   margin-top: 0;
}

.product-display .product-display-table .btn:last-child{
   background: crimson;
}

.product-display .product-display-table .btn:last-child:hover{
   background: var(--black);
}

img{
   width:60%;
   height:40%;
}








@media (max-width:999px){

   html{
      font-size: 50%;
   }

}

@media (max-width:790px){

   .product-display{
      overflow-y:scroll;
   }

   .product-display .product-display-table{
      width: 95rem;
   }

}

@media (max-width:500px){

   html{
      font-size: 40%;
   }

}

</style>

</head>
<body>

<?php

include_once"header.php";

?>




<?php

if(isset($message)){
   foreach($message as $message){
      echo '<span class="message">'.$message.'</span>';
   }
}

?>
  
<div class="container">

   <div class="admin-product-form-container">
   <br><br>  <br><br>  <br><br> <br><br> <br><br>
      <form action="<?php $_SERVER['PHP_SELF'] ?>" method="post" enctype="multipart/form-data">
         <h3>add a new bus</h3>
         <input type="text" placeholder="enter your bus number" name="bus_num" class="box">
         <input type="text" placeholder="enter bus name" name="bus_name" class="box">
         <input type="text" placeholder="enter bus owner name" name="bus_owner" class="box">
         <input type="text" placeholder="email address" name="email" class="box">
         <input type="text" placeholder="write  about your bus" name="discription" class="box">

         <input type="file" accept="image/png, image/jpeg, image/jpg" name="bus_image" class="box">
         <input type="submit" class="btn" name="add_bus" value="Upload Your Bus">
      </form>

   </div>

   <?php

   $conn = mysqli_connect('localhost','root','','busBooking_db');
   $select = mysqli_query($conn, "SELECT * FROM publish_tb");
   
   ?>
   <div class="product-display">
      <table class="product-display-table">
         <thead>
        <br><br>  <br><br>  <br><br>  <br><br>  
         <h1>See your Upload details here...</h1>
         <br><br>
         <tr>
            <th>Bus image</th>
            <th>Description</th>
            <th>Contact details</th>
         </tr>
         </thead>
   
         <?php while($row = mysqli_fetch_assoc($select)){ ?>
         <tr>
            <td><img src="<?php echo "uploaded_img/" .$row['Image']; ?>" height="100" alt="Bus image"></td>
            <td> <?php echo $row['BusName']; ?> <br>
                 <?php echo $row['BusNumber']; ?> <br><br>
                 About your bus : <br>
                <?php echo $row['Discription']; ?></td>
            <td><?php echo $row['BusOwner']; ?> <br>
                <?php echo $row['Email']; ?><br><br>

               <a href="update.php?edit=<?php echo $row['id']; ?>" class="btn"> <i class="fas fa-edit"></i> edit </a>
               <a href="publish.php?delete=<?php echo $row['id']; ?>" class="btn"> <i class="fas fa-trash"></i> delete </a>
            </td>
         </tr>
      <?php } ?>
      </table>
   </div>

</div>

<br><br>  <br><br>  <br><br>

<?php

include_once"footer.php";

?>

</body>
</html>