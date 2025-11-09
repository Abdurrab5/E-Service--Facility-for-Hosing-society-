<?php
require_once "../header.php";
 $page='view worker';

?>
 

 <?php
       
		 
		
?>	
<body>
<div class="container-fluid" >
<div class="container" >
        
   

          <table class="table" id="table">
                    <thead>
					       <tr>
						   <h3>Services</h3>
					       </tr>
					</thead>
					 <thead>
							<tr>
							<th class="serial">s.no</th>
							<th>Service Id</th>
							 <th>Service name</th>
							<th>Category</th>

							<th>Price</th>
							 
							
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