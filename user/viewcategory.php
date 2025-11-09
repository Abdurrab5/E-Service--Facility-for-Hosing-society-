<?php
require_once "../header.php";
 $page='view Category';

?>
 

 <?php
       
		
?>	
<body>
<div class="container-fluid" >
<div class="container" >
      	
   

          <table class="table" id="table">
                    <thead>
					       <tr>
						   <h3> Category</h3>
					       </tr>
					</thead>
					 <thead>
							<tr>
							<th class="serial">s.no</th>
							<th>Category Id</th>
							 <th>Category name</th>
							 
							 
							 
							 </tr>
					</thead>
					<tbody>
<?php	

             $busSql = "Select * from category";
             $resultBusSql = mysqli_query($link, $busSql);
                       $i=1;
    while($row = mysqli_fetch_assoc($resultBusSql)){
		       $id=$row['category_id'];
	          
		       $category_name=$row['category_name'];
		     
		      
		       
                                    

   ?>
	

                                 <tr>
							       <td class="serial"><?php echo $i++; ?></td>
							       <td><?Php echo $id; ?></td>	 
								   <td><?Php echo $category_name;?></td>
							     
							       
				                  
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