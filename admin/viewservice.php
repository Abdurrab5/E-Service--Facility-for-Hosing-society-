<?php
require_once "../header.php";
 $page='view worker';

?>
 

 <?php
       
		 
		if(isset($_GET['id']) && $_GET['id']!=''){
				$id=$_GET["id"];

				//deletcoordinator($link,$id);
                     }
?>	
<body>
<div class="container-fluid" >
<div class="container" >
        <div  >
<a href="addservice.php" class="btn btn-sm btn-success" role="button" style="float:right;margin-top:20px;">+Add Service</a>
	<div>	
   

          <table class="table" id="table">
                    <thead>
					       <tr>
					       </tr>
					</thead>
					 <thead>
							<tr>
							<th class="serial">s.no</th>
							<th>Service Id</th>
							 <th>Service name</th>
							<th>Category</th>

							<th>Price</th>
							 
							<th>Update</th>
							<th>Delete</th>
							 </tr>
					</thead>
					<tbody>
<?php	

              $query="SELECT * FROM service  ";
			  
			  $i=1;
		$result= mysqli_query($link,$query);
		   while( $row=mysqli_fetch_assoc($result)){
			  $id=$row['service_id'];
				
				
				 $service_name=$row['service_name'];
				$category_id=$row['category_id'];
				 $price=$row['price'];	       
                                    

   ?>
	

                                 <tr>
							       <td class="serial"><?php echo $i++; ?></td>
							       <td><?Php echo $id; ?></td>	 
								   <td><?Php echo  $service_name;?></td>
							       <td><?Php echo $category_id;?></td>
							        <td><?Php echo  $price;?></td>
							     
				                   <td>
				<a href="addservice.php?id=<?php echo $id;?>" class="btn btn-sm btn-primary" role="button">Edit</a>
				                   </td>
				                    <td>
				<a href="viewservice.php?id=<?php echo $id;?>" class="btn btn-sm btn-danger" role="button">Delete</a>
				                   </td>
		                           </tr>
					</tbody>
	<?php
	}
	?>
	</div>
	</div>
	</div>
</body>
</html>