<?php
require_once "../header.php";
$page='Add Worker';
  $id='';
 $category_id="";
$service_name="";
$service_id="";
$price="";

if(isset($_GET['id']) && $_GET['id']!=''){
$id=$_GET["id"];



}
	  
    if($id>0){
           $query="SELECT * FROM service where service_id='$id'   ";
		$result= mysqli_query($link,$query);
		   while( $row=mysqli_fetch_assoc($result)){
			  $id=$row['service_id'];
				
				
				 $service_name=$row['service_name'];
				$category_id=$row['category_id'];
				 $price=$row['price'];
				  
		   }
        }else{
		 $id='';
 $category_id="";
$service_name="";
$service_id="";
$price="";
			 
            
        }



?>
 
 <body>
 
    <div >
    
    


	<?php
	$msg='';
	if(isset($_POST['submit'])){
       
    $service_name=$_POST['service_name'];
	 
    $category_id=$_POST['category_id'];
	$price=$_POST['price'];
     
   if($id>0){

    
	
    $query="update service set service_name='$service_name',category_id='$category_id',price='$price' where service_id='$id'";
    
 $result= mysqli_query($link, $query);
  alert("service update successfuly.");
       
        redirect_to("viewservice.php");
 
		   }else{
            	 
    $query="INSERT into service(service_name,category_id,price ) VALUES";
    $query.="('$service_name','$category_id','$price' )";
    $result= mysqli_query($link, $query);
    if( mysqli_insert_id($link)){
       alert("Service added successfuly.");
       
        redirect_to("dashboard.php");
    }else{
			$msg=" Service already exist";
        
    }
}
	}
	  
?>


  <div class="container">
		<h3> Add Service</h3>
	</div>
	<div class="container" id="form">
	<form action="" method="POST" >
 
 <div class="form-group">
    <label for="name">Service Name:</label>
    <input type="text" class="form-control" id="service_name" name="service_name" required=""  value="<?php echo $service_name;?>" Placeholder="Service name:" >
  </div>
  <div class="form-group">
    <label for="name"> Category:</label>
     <select  class="form-control" type="text" name="category_id" id="category_id"   >
 <?php if($id>0){
	  ?>
		<option value='<?php echo $category_id;  ?>'  ><?php echo $category_id ;  ?></option>
 <?php  
		 $query="SELECT * FROM category   ";
		$result= mysqli_query($link,$query);
		   while( $row=mysqli_fetch_assoc($result)){
			  $id=$row['category_id'];
				
				
				 $category_name=$row['category_name'];
				 
		   
	 ?>
	<option value='<?php echo $row['category_id'];  ?>'><?php echo $row['category_name'] ;  ?></option>
<?php
	}
	}else{
  ?> <option value=" ">Plz Select Category </option>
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
    <label for="name">Price:</label>
    <input type="text" class="form-control" id="price" name="price" required="" value="<?php echo $price;?>" Placeholder="Price">
  </div> 
  
   
   
  <input type="submit" class="btn btn-primary" value="Save" name="submit" id="submit"/>
  <input type="reset" class="btn btn-danger" value="Reset" name="reset" id="reset"/>
   <div class="field_error"><?php echo $msg?></div>
 
</form>
</div>
 

</body>




 
