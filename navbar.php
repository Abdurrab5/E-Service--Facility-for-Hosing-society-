<?php  
?>
<!DOCTYPE html>
<html>
<head>
	<title></title> 
<meta name="viewport" content="width=device-width, initial-scale=1.0">	
    <link href="assets/bootstrap/css/bootstrap.min.css" rel="stylesheet" />
<link rel="stylesheet" type="text/css" href="style.css">

   
    <link href="assets/datatables/css/jquery.dataTables.min.css" rel="stylesheet" />

    
    <link href="assets/fontawsome/css/all.css" rel="stylesheet" />
 <link href="assets/fontawesome/css/all.min" rel="stylesheet" />
  <script src="assets/bootstrap/js/jquery-3.3.1.slim.min.js"></script>
    <script src="assets/bootstrap/js/popper.min.js"></script>
   <script src="assets/bootstrap/js/bootstrap.min.js"></script>
   
 
</head>
<body >





<nav class="navbar navbar-expand-lg      ">
 
   
      <a class="navbar-brand  btn  btn-default text-white  " href=" ">  <img src="../assets/img/logo.jpg" class="" alt="..." style="width:90px;height:60px;border-radius:50%;">
              XYZ Society</a>
      <ul class="navbar-nav me-auto mb-2 mb-lg-0 mr-auto">
        <li class="nav-item  ">
          <a class="nav-link  " aria-current="page" href=" "> </a>
        </li> </ul> <ul class="navbar-nav  me-auto mb-2 mb-lg-0 ">
        
		<li class="nav-item mr-2">
          <a class="nav-link btn-sm  text-white  "  ><?php 
 if(!isset($_SESSION['role'])){
   ?>
   
          
        <li class="nav-item mr-2">
          
        </li>
		<?php
 }else{
	 
		 echo $header ; 
	?>
	</a>
        </li>
        <li class="nav-item">
            <a href="logout.php" ><i class="fa fa-power-off text-danger"></i>  </a> 
        </li>
		
		<?php
 }	 
 ?>
      </ul>
	   
	  
     
    
</nav>