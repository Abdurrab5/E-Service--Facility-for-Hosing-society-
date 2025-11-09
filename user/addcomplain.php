<?php
require_once "../header.php";
$page='Add Worker';
  $id=0;
 $complain_name="";
$user_id=$_SESSION['userid'];
$amount="";
$service_id="";
$payment_type="";
$worker_id="";
$timefrom="";
$date="";
$timeto="";
$status="";
if(isset($_GET['id']) && $_GET['id']!=''){
$id=$_GET["id"];



}
	  
    if($id>0){
           $query="SELECT * FROM complain where complain_id='$id'   ";
		$result= mysqli_query($link,$query);
		   while( $row=mysqli_fetch_assoc($result)){
			  $id=$row['complain_id'];
				
				$payment_type=$row['payment_type'];
				 $worker_id=$row['worker_id'];
				$complain_name=$row['complain_name'];
				 $user_id=$row['user_id'];
				$service_id=$row['service_id']; 
				 $timefrom=$row['timefrom'];
				$timeto=$row['timeto'];
				 $status=$row['status'];
				$date=$row['date']; 
		   }
        }else{
			  $id=0;
 $complain_name="";

$service_id="";
$payment_type="";
$worker_id="";
$timefrom="";
$date="";
$timeto="";
$status="";



			 
            
        }



?>
 
 <body>
 
    <div >
    
    


	<?php
	$msg='';
	if(isset($_POST['submit'])){
       
   
				 
				$complain_name=$_POST['complain_name'];
				 
				$service_id=$_POST['service_id']; 
				 $timefrom=$_POST['timefrom'];
				$timeto=$_POST['timeto'];
				
				$date=$_POST['date']; 
     $payment_type=$_POST['payment_type'];
	
   if($id>0){

    
	
    $query="update complain set user_id='$user_id',service_id='$service_id',complain_name='$complain_name',payment_type='$payment_type',worker_id='$worker_id',timefrom='$timefrm',timeto='$timeto',date='$date',status='$status' where complain_id='$id'";
    
 $result= mysqli_query($link, $query);
  alert("complain update successfuly.");
       
        redirect_to("viewcomplain.php");
 
		   }else{
            	  $query="SELECT * FROM service where service_id='$service_id'   ";
		$result= mysqli_query($link,$query);
		   while( $row=mysqli_fetch_assoc($result)){
			 
				
				
				 
				 $amount=$row['price'];
				  
		   }
    $query="INSERT into complain(user_id,service_id,complain_name,payment_type,timefrom,timeto,date,worker_id,status ) VALUES";
    $query.="('$user_id','$service_id','$complain_name','$payment_type','$timefrom','$timeto','$date',0,'pending')";
    $result= mysqli_query($link, $query);
    if( mysqli_insert_id($link)){
		
		 if( $payment_type=='Monthly'){
			 
			 
			 
		 $query="INSERT into monthlypayment(user_id,amount,date,status ) VALUES";
    $query.="('$user_id','$amount','$date',0 )";
    $result= mysqli_query($link, $query);
	alert("Monthly  added successfuly.");
	 }else{
		$query="INSERT into servicebase(user_id,amount,date,status ) VALUES";
    $query.="('$user_id','$amount','$date',0 )";
    $result= mysqli_query($link, $query);
alert("Service bases added successfuly.");
	 }
       alert("complain added successfuly.");
       
        redirect_to("dashboard.php");
    }else{
			$msg=" complain already exist";
        
    }
}
	}
	  
?>


  <div class="container">
		<h3> Add Complain</h3>
	</div>
	<div class="container" id="form">
	<form action="" method="POST" >
 
 <div class="form-group">
    <label for="name">Complain :</label>
    <input type="text" class="form-control" id="complain_name" name="complain_name" required=""  value="<?php echo $complain_name;?>" Placeholder="complain :" >
  </div>
  <div class="form-group">
    <label for="name"> Service ID:</label>
     <select  class="form-control" type="text" name="service_id" id="service_id"   >
 <?php if($id>0){
	  ?>
		<option value='<?php echo $service_id;  ?>'  ><?php echo $service_id ;  ?></option>
 <?php  
		 $query="SELECT * FROM service   ";
		$result= mysqli_query($link,$query);
		   while( $row=mysqli_fetch_assoc($result)){
			  $id=$row['service_id'];
				
				
				 
				 
		   
	 ?>
	<option value='<?php echo $row['service_id'];  ?>'><?php echo $row['service_name'] ;  ?></option>
<?php
	}
	}else{
  ?> <option value=" ">Plz Select Service </option>
 <?php
	 $query="SELECT * FROM service   ";
		$result= mysqli_query($link,$query);
		   while( $row=mysqli_fetch_assoc($result)){
			  $id=$row['service_id'];
				
				
				 
				 
		   
	 ?>
	<option value='<?php echo $row['service_id'];  ?>'><?php echo $row['service_name'] ;  ?></option>
 <?php
	}
	 }
   ?>
   </select>
  
  
  </div>
  
 
   <div class="form-group">
    <label for="name">Payment Type:</label>
    <select type="text" class="form-control" id="payment_type" name="payment_type" >
 <?php
//if($id>0){
 
 ?>
 <option value='<?php echo $payment_type;  ?>'><?php echo $payment_type;   ?></option>
  <?php
// }else{
 
 ?>
 <option value=" ">Plz Select Service </option>
 <option value="Monthly">Monthly</option>
  <option value="Service base">Service base</option>
  <?php
 //}
 
 ?>
</select>
 </div> 
     <div class="form-group">
    <label for="name">Available From:</label>
    <input type="time" class="form-control" id="timefrom" name="timefrom" required="" value="<?php echo $timefrom;?>" Placeholder="time from:">
  </div> 
  
     <div class="form-group">
    <label for="name">Available to:</label>
    <input type="time" class="form-control" id="timeto" name="timeto" required="" value="<?php echo $timeto;?>" Placeholder="time to:">
  </div> 
    <div class="form-group">
    <label for="name">Date:</label>
    <input type="date" class="form-control" id="date" name="date" required="" value="<?php echo $date;?>" Placeholder="date:">
  </div> 
   
  <input type="submit" class="btn btn-primary" value="Click to Register" name="submit" id="submit"/>
  <input type="reset" class="btn btn-danger" value="Reset" name="reset" id="reset"/>
   <div class="field_error"><?php echo $msg?></div>
 
</form>
</div>
 

</body>




 
