<?php
require_once "../header.php";
$page='feedback';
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
if(isset($_GET['feedback']) && $_GET['feedback']!=''){
$id=$_GET["feedback"];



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
       
   
				 
		$complain_name=$_POST['complain_name'];
				 
		$rating=$_POST['rating']; 
		$feedback=$_POST['feedback'];
		 
	if($id>0){
   
    $query="INSERT into feedback(user_id,complain_id,complain_name,rating,feedback ) VALUES";
    $query.="('$user_id','$id','$complain_name','$rating','$feedback')";
    $result= mysqli_query($link, $query);
    if( mysqli_insert_id($link)){
		 alert("feedback added successfuly.");
       
        redirect_to("dashboard.php");
		 
	 }else{
			$msg="feedback already exist";
        
    }
	}else{
		alert("Select a complain for feedback.");
       
        redirect_to("viewcomplain.php");
	}
}
	
	  
?>


  <div class="container">
		<h3> Feedback</h3>
	</div>
	<div class="container" id="form">
	<form action="" method="POST" >
  <div class="form-group">
    <label for="name">Complain Id:</label>
    <input type="text" class="form-control" id="id" name="id" required="" value="<?php echo $id;?>" Placeholder="time from:" readonly>
  </div> 
 <div class="form-group">
    <label for="name">Complain :</label>
    <input type="text" class="form-control" id="complain_name" name="complain_name" required=""  value="<?php echo $complain_name;?>" Placeholder="complain :" readonly>
  </div>
 
   
 
       <div class="form-group">
	   <label for="rating">Rating</label>
	   <input type="radio" name="rating"value="5" /> 5
	   <input type="radio" name="rating" value="4" /> 4
      <input type="radio" name="rating" value="3" /> 3 
	  <input type="radio" name="rating" value="2" /> 2
	  <input type="radio" name="rating" value="1" /> 1
	  </div> 
     <div class="form-group">
	 <label for="review">Review</label><textarea name="feedback" rows="8" cols="40">
       </textarea></div> 
     
   
  <input type="submit" class="btn btn-primary" value="Click to Register" name="submit" id="submit"/>
  <input type="reset" class="btn btn-danger" value="Reset" name="reset" id="reset"/>
   <div class="field_error"><?php echo $msg?></div>
 
</form>
</div>
 

</body>




 
