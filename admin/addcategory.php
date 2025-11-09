<?php
require_once "../header.php";
$page='Add Category';
  $id='';
            	 $category_name="";
				$description="";
if(isset($_GET['id']) && $_GET['id']!=''){
$id=$_GET["id"];



}
	  
    if($id>0){
           $query="SELECT * FROM category where category_id='$id'   ";
		$result= mysqli_query($link,$query);
		   while( $row=mysqli_fetch_assoc($result)){
			  $id=$row['category_id'];
				
				
				 $category_name=$row['category_name'];
				
		   }
        }else{
			
			     $id='';
            	 $category_name="";
				
			 
            
        }



?>
 
 <body>
 
    <div >
    
    


	<?php
	$msg='';
	if(isset($_POST['submit'])){
     
    $category_name=$_POST['category_name'];
	
   if($id>0){

    
	
    $query="update category set category_name='$category_name' where category_id='$id'";
    
 $result= mysqli_query($link, $query);
  alert("category update successfuly.");
       
        redirect_to("viewcategory.php");
 
		   }else{
            	 
    $query="INSERT into category(category_name ) VALUES";
    $query.="('$category_name' )";
    $result= mysqli_query($link, $query);
    if( mysqli_insert_id($link)){
       alert("category add successfuly.");
       
        redirect_to("dashboard.php");
    }else{
			$msg="already exist";
        
    }
}
	}
?>


  <div class="container">
		<h3> Add category</h3>
	</div>
	<div class="container" id="form">
	<form action="" method="POST" >
 
 <div class="form-group">
    <label for="name">category Name:</label>
    <input type="text" class="form-control" id="category_name" name="category_name" required=""  value="<?php echo $category_name;?>" Placeholder="categoryname:" >
  </div>
  
    
  
   
   
  <input type="submit" class="btn btn-primary" value="Save" name="submit" id="submit"/>
  <input type="reset" class="btn btn-danger" value="Reset" name="reset" id="reset"/>
   <div class="field_error"><?php echo $msg?></div>
 
</form>
</div>
 

</body>




 
