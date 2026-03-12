<?php 

session_start();

if (isset($_SESSION['id']) && isset($_SESSION['user_name'])) {

 ?>

<!DOCTYPE html>

<html>

<head>

    <title>HOME</title>

    <link rel="stylesheet" type="text/css" href="style.css">

</head>

<body>

<h1>Hello <?php echo $_SESSION['name']; ?></h1>

     <a href="logout.php">Logout</a>

</body>

</html>

<?php 

}else{

     header("Location: index.php");

     exit();

}

 ?>

<?php session_start();
if (isset($_SESSION['id']) && isset($_SESSION['user_name'])) {
 ?>
 <div class=h12>
<h1><?php echo $_SESSION['name']; ?></h1>

     <a href="logout.php">Logout</a>

</div>
     
<?php }else{    header("Location: index.php");
 echo "no login";
     exit();
} ?>
      
