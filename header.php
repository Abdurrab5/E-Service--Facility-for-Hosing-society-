<?php

   require_once "connection.php";
   require_once "functions.php"; 
   
   session_start();
   
   
      $header=$_SESSION['role'];
	  
	   require_once "navbar.php"; 
?>
 

     <!DOCTYPE html>
<html>
<head>
	<title></title>  
   <meta name="viewport" content="width=device-width, initial-scale=1.0">	
    <link href="../assets/bootstrap/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" type="text/css" href="../style.css">

   
    <link href="../assets/datatables/css/jquery.dataTables.min.css" rel="stylesheet" />

    
    <link href="../assets/fontawesome/css/all.css" rel="stylesheet" />
	 <link href="../assets/fontawesome/css/all.min" rel="stylesheet" />

    <script src="../assets/bootstrap/js/jquery-3.3.1.slim.min.js"></script>
    <script src="../assets/bootstrap/js/popper.min.js"></script>
    <script src="../assets/bootstrap/js/bootstrap.min.js"></script>
   
</head>

<body  >
   <div class="container-fluid"  >
   <div class="container">
   <div class="sidebar"> 
 <?php 
  
     if($header=='ADMIN'){?>
                  
 
 <a  href="dashboard.php"  class="active  <?php if($page=='Dashbord'){ echo 'active';}?>"  ><i class="fa-solid fa-gauge"></i> Dashbord</a>
 <a  href="addcategory.php"    class="active <?phpif($page=='Add Coordinator'){ echo 'active';}?>" ><i class="fa fa-user-circle" aria-hidden="true"></i> Add Category </a>
 <a  href="addservice.php"    class="active <?phpif($page=='Add Coordinator'){ echo 'active';}?>" ><i class="fa fa-user-circle" aria-hidden="true"></i> Add Service </a>
 
 <a  href="addworker.php"   class="<?phpif($page=='Add Faculty'){ echo 'active';}?>"  ><i class="fa fa-user-circle" aria-hidden="true"></i> Add Worker</a>
 <a  href="viewcategory.php"  class="<?phpif($page=='view Coordinator'){ echo 'active';}?>" > <i class="fa fa-graduation-cap" aria-hidden="true"></i>View Category</a>
<a  href="viewservice.php"  class="<?phpif($page=='view Coordinator'){ echo 'active';}?>" > <i class="fa fa-graduation-cap" aria-hidden="true"></i>View Service</a>

<a  href="viewworker.php"   class="<?phpif($page=='View Faculty'){ echo 'active';}?>"  ><i class="fa fa-user-circle" aria-hidden="true"></i> View Worker</a>
<a  href="user.php"   class="<?phpif($page=='View Student'){ echo 'active';}?>" ><i class="fa fa-graduation-cap" aria-hidden="true"></i> View User</a>
<a  href=" viewmonthlypayment.php"  class="<?phpif($page=='view Coordinator'){ echo 'active';}?>" > <i class="fa fa-graduation-cap" aria-hidden="true"></i>Monthly Pay </a>
<a  href=" viewservicebase.php"  class="<?phpif($page=='view Coordinator'){ echo 'active';}?>" > <i class="fa fa-graduation-cap" aria-hidden="true"></i>Service Pay</a>
<a  href="viewcomplain.php"  class="<?phpif($page=='view Coordinator'){ echo 'active';}?>" > <i class="fa fa-graduation-cap" aria-hidden="true"></i>View Complaint</a>
	 
	 
	   
   
	 
 <?php  
 
 
    }elseif($header=='USER'){ 

  ?>
	 
	             
	 
	 	     <a  href="dashboard.php"   class="<?phpif($page=='Dashbord'){ echo 'active';}?>"  ><i class="fa-solid fa-gauge"></i> Dashbord</a>
		      <a  href="updateprofile.php"   class="<?phpif($page=='Dashbord'){ echo 'active';}?>"  ><i class="fa-solid fa-gauge"></i> profile</a>
		    <a  href="viewcategory.php"  class="<?phpif($page=='view Coordinator'){ echo 'active';}?>" > <i class="fa fa-graduation-cap" aria-hidden="true"></i>View Category</a>
			<a  href="viewworker.php"   class="<?phpif($page=='View Faculty'){ echo 'active';}?>"  ><i class="fa fa-user-circle" aria-hidden="true"></i> View Worker</a>
			<a  href="viewservice.php"  class="<?phpif($page=='view Coordinator'){ echo 'active';}?>" > <i class="fa fa-graduation-cap" aria-hidden="true"></i>View Service</a>
<a  href="addcomplain.php"  class="<?phpif($page=='view Coordinator'){ echo 'active';}?>" > <i class="fa fa-graduation-cap" aria-hidden="true"></i>Add Complaint</a>
<a  href="viewcomplain.php"  class="<?phpif($page=='view Coordinator'){ echo 'active';}?>" > <i class="fa fa-graduation-cap" aria-hidden="true"></i>View Complaint</a>
<a  href="viewmonthlypayment.php"  class="<?phpif($page=='view Coordinator'){ echo 'active';}?>" > <i class="fa fa-graduation-cap" aria-hidden="true"></i>Monthly Pay</a>
<a  href="servicebase.php"  class="<?phpif($page=='view Coordinator'){ echo 'active';}?>" > <i class="fa fa-graduation-cap" aria-hidden="true"></i>Service base Pay</a>

<a  href="viewfeedback.php"  class="<?phpif($page=='view Coordinator'){ echo 'active';}?>" > <i class="fa fa-graduation-cap" aria-hidden="true"></i>Feedback</a>
			
			  
	    
<?php 
     } 
 
 ?></div> 
	   