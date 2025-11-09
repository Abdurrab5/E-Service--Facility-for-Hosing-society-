<?php
require_once "../header.php";
$page='Add Worker';
  $id=0;
 $complain_name="";
 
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
        }



?>
 
 <body>
 
    <div >
    
    


	<?php
	$msg='';
	if(isset($_POST['submit'])){
       
   
				 
				$worker_id=$_POST['worker_id'];
				 
				$status=$_POST['status']; 
				echo $worker_id;
				 
	 
   if($id>0){

    
	
    $query="update complain set worker_id='$worker_id',status='$status' where complain_id='$id'";
    
 $result= mysqli_query($link, $query);
  alert("complain update successfuly.");
       
        redirect_to("viewcomplain.php");
 
		   } 
	}
	  
?>


  <div class="container">
		<h3> Update Complain</h3>
	</div>
	<div class="container" id="form">
	<form action="" method="POST" >
 
 <div class="form-group">
    <label for="name">Complain :</label>
    <input type="text" class="form-control" id="complain_name" name="complain_name" required=""  value="<?php echo $complain_name;?>" Placeholder="complain :" readonly>
  </div>
  <div class="form-group">
    <label for="name"> User ID:</label>
     <input  class="form-control" type="text" name="service_id" id="service_id"   value="<?php echo $user_id;?>" readonly >
  
  
  
  </div>
   <div class="form-group">
    <label for="name"> Service ID:</label>
     <input  class="form-control" type="text" name="service_id" id="service_id"   value="<?php echo $service_id;?>" readonly  >
  
  
  </div>
 
   <div class="form-group">
    <label for="name">Payment Type:</label>
    <input type="text" class="form-control" id="payment_type" name="payment_type" value='<?php echo $payment_type;  ?>' readonly>
  
 </div> 
     <div class="form-group">
    <label for="name">Available From:</label>
    <input type="time" class="form-control" id="timefrom" name="timefrom" required="" value="<?php echo $timefrom;?>" Placeholder="time from:" readonly>
  </div> 
  
     <div class="form-group">
    <label for="name">Available to:</label>
    <input type="time" class="form-control" id="timeto" name="timeto" required="" value="<?php echo $timeto;?>" Placeholder="time to:" readonly>
  </div> 
    <div class="form-group">
    <label for="name">Date:</label>
    <input type="date" class="form-control" id="date" name="date" required="" value="<?php echo $date;?>" Placeholder="date:" readonly>
  </div> 
     <div class="form-group">
    <label for="name"> Worker ID:</label>
     <select  class="form-control" type="text" name="worker_id" id="worker_id"   >
 <?php 
	  ?>
		<option value='<?php echo $worker_id;  ?>'  ><?php echo $worker_id ;  ?></option>
 <?php  
		 $query="SELECT * FROM worker   ";
		$result= mysqli_query($link,$query);
		$work=1;
		   while( $row=mysqli_fetch_assoc($result)){
			  $id=$row['worker_id'];
				
				$work++;
				 
				 
		   
	 ?>
	<option value='<?php echo $row['worker_id'];  ?>'><?php echo $row['worker_name'] ;  ?></option>
<?php
	}
	 
  ?>  
   </select>
  
  
  </div>
   <div class="form-group">
    <label for="name"> Status:</label>
     <select  class="form-control" type="text" name="status" id="status"   >
 <?php 
	  ?>
		<option value='<?php echo $status;  ?>'  ><?php echo $status ;  ?></option>
  <option value='pending'  >pending</option>
  <option value='inprocess'  >inprocess</option>
  <option value='complete'  >complete</option>
  
   </select>
  
  
  </div>
  <input type="submit" class="btn btn-primary" value="Click to Register" name="submit" id="submit"/>
  <input type="reset" class="btn btn-danger" value="Reset" name="reset" id="reset"/>
   <div class="field_error"><?php echo $msg?></div>
 
</form>
</div>
 

</body>




 
