<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>booking page</title>


<style>

*{
   margin:0px;
   padding:0px;
   box-sizing:border-box;
   font-family:sans-serif;
}

body{
   background-color:#f0f0f0;
}

.card-container{
   display:flex;
   justify-content:center;
   flex-wrap:wrap;
   margin-top:100px;
}

.card{
   width:560px;
   background-color:#f0f0f0;
   border-radius:8px;
   overflow:hidden;
   box-shadow:0px 2px 4px rgba(0,0,0,0.2);
   margin:20px;
}

.card img{
   width:100%;
   height:auto;
}

.card-content{
   padding:16px;
}

.card-content h3{
   font-size:28px;
   margin-bottom:8px;
}

.card-content p{
   color:#666;
   font-size:15px;
   line-height:1.3;
}

.card-content .btn{
   display:inline-block;
   padding:8px 30px;
   background-color:#333;
   text-decoration:none;
   border-radius:4px;
   margin-top:16px;
   color:#fff;
}

.btn{
   display: block;
   cursor: pointer;
   border-radius: .5rem;
   margin-top: 1rem;
   font-size: 1.5rem;
   padding:1rem 1rem;
   background: darkcyan;
   color:var(--white);
   text-align: center;
}

.popup{
    width:400px;
    background:#fff;
    border-radius:6px;
    position: absolute;
    top:0;
    left:50%;
    transform:translate(-50%,-50%) scale(0.1);
    text-align:center;
    padding:0  30px 30px;
    color:#333;
    visibility:hidden;
    transition:transform 0.4s, top 0.4s;
}

.open-popup{
    visibility:visible;
    top:50%;
    transform:translate(-50%,-50%) scale(1);
}

.popup img{
    width:100px;
    margin-top:-50px;
    border-radius:50%;
    box-shadow:0 2px 5px rgba(0, 0, 0, 0.2);
}

.popup h2{
    font-size:38px;
    font-weight:500;
    margin:30px 0 10px;
}

.popup button{
    width:100%;
    margin-top:50px;
    padding:10px 0;
    background:#6fd649;
    color:#fff;
    border:0;
    outline:none;
    font-size:18px;
    border-radius:4px;
    cursor:pointer;
    box-shadow:0 5px 5px rgba(0, 0, 0, 0.2);

}

</style>

</head>
<body>
<br><br>  <br><br>  <br> 
<?php

include_once"header.php";

?>


<?php

$conn = mysqli_connect('localhost','root','','busBooking_db');
$select = mysqli_query($conn, "SELECT * FROM publish_tb");

?>
<?php while($row = mysqli_fetch_assoc($select)){ ?>
   <div class="col-4">

   <div class="card-container">

            <div class="card">

                     <img src="<?php echo "uploaded_img/" .$row['Image']; ?>" height="100" alt="Bus image">

               <div class="card-content">
                     <h3>  <?php echo $row['BusName']; ?> </h3>
                     <p>
                        <?php echo $row['BusNumber']; ?> <br><br>
                        <?php echo $row['Discription']; ?><br>
                        <?php echo $row['BusOwner']; ?> <br>
                        <?php echo $row['Email']; ?><br><br>
                     </p>
                     
                     <button type="submit" class="btn" onclick="openPopup()">Book</button>
                     
                     <div class="popup" id="popup">
                        <img src ="tick.WEBP">
                        <h2>Thank you!</h2>
                        <p> Your booking has been successfully submitted. Thanks!</p>
                        <button type = "button" onclick="closePopup()"> OK </button>
                     </div>
               </div>
            </div>
      </div>
   </div>

   <script>

    let popup = document.getElementById("popup");

    function openPopup(){
            popup.classList.add("open-popup");
    }

    function closePopup(){
            popup.classList.remove("open-popup");
    }

   </script>

<?php } ?>

<br><br>  <br><br>  <br><br>

<?php

include_once"footer.php";

?>

</body>
</html>

