<?php
require_once "../header.php";
$page='Add Worker';
  $id='';
 $category_name="";
$skill="";
$address="";
$phone="";
$worker_name="";

if(isset($_GET['id']) && $_GET['id']!=''){
$id=$_GET["id"];



}
	  
    if($id>0){
           $query="SELECT * FROM worker where worker_id='$id'   ";
		$result= mysqli_query($link,$query);
		   while( $row=mysqli_fetch_assoc($result)){
			  $id=$row['worker_id'];
				
				
				 $worker_name=$row['worker_name'];
				$skill=$row['skill'];
				 $address=$row['address'];
				$phone=$row['phone']; 
		   }
        }else{
			 $id='';
			 $worker_name="";
 $category_name="";
$skill="";
$address="";
$phone="";
			 
            
        }



?>
 
 <body>
 
    <div >
    
    


	<?php
	$msg='';
	if(isset($_POST['submit'])){
       
    $worker_name=$_POST['worker_name'];
	$skill=$_POST['skill'];
    $address=$_POST['address'];
	$phone=$_POST['phone'];
     
   if($id>0){

    
	
    $query="update worker set worker_name='$worker_name',skill='$skill',address='$address',phone='$phone' where worker_id='$id'";
    
 $result= mysqli_query($link, $query);
  alert("worker update successfuly.");
       
        redirect_to("viewworker.php");
 
		   }else{
            	 
    $query="INSERT into worker(worker_name,skill,address,phone ) VALUES";
    $query.="('$worker_name','$skill','$address','$phone' )";
    $result= mysqli_query($link, $query);
    if( mysqli_insert_id($link)){
       alert("worker added successfuly.");
       
        redirect_to("dashboard.php");
    }else{
			$msg=" worker already exist";
        
    }
}
	}
	  
?>


  <div class="container">
		<h3> Add worker</h3>
	</div>
	<div class="container" id="form">
	<form action="" method="POST" >
 
 <div class="form-group">
    <label for="name">Worker Name:</label>
    <input type="text" class="form-control" id="worker_name" name="worker_name" required=""  value="<?php echo $worker_name;?>" Placeholder="workername:" >
  </div>
  <div class="form-group">
    <label for="name"> Skill:</label>
     <select  class="form-control" type="text" name="skill" id="skill"   >
 <?php if($id>0){
	  ?>
		<option value='<?php echo $skill;  ?>'  ><?php echo $skill ;  ?></option>
 <?php  
		 $query="SELECT * FROM category   ";
		$result= mysqli_query($link,$query);
		   while( $row=mysqli_fetch_assoc($result)){
			  $id=$row['category_id'];
				
				
				 $category_name=$row['category_name'];
				$description=$row['description'];
				 
		   
	 ?>
	<option value='<?php echo $row['category_id'];  ?>'><?php echo $row['category_name'] ;  ?></option>
<?php
	}
	}else{
  ?> <option value=" ">Plz Select Course </option>
 <?php
	 $query="SELECT * FROM category    ";
		$result= mysqli_query($link,$query);
		   while( $row=mysqli_fetch_assoc($result)){
			  $id=$row['category_id'];
				
				
				 
		   
	 ?>
	 <option value='<?php echo $row['category_id'];  ?>'><?php echo $row['category_name'] ;  ?></option>
 <?php
	}
	 }
   ?>
   </select>
  
  
  </div>
 
   <div class="form-group">
    <label for="name">Address:</label>
    <input type="text" class="form-control" id="address" name="address" required="" value="<?php echo $address;?>" Placeholder="Address:">
  </div> 
     <div class="form-group">
    <label for="name">Phone:</label>
    <input type="text" class="form-control" id="phone" name="phone" required="" value="<?php echo $phone;?>" Placeholder="Phone:">
  </div> 
  
   
   
  <input type="submit" class="btn btn-primary" value="Click to Register" name="submit" id="submit"/>
  <input type="reset" class="btn btn-danger" value="Reset" name="reset" id="reset"/>
   <div class="field_error"><?php echo $msg?></div>
 
</form>
</div>
 

</body>




 
