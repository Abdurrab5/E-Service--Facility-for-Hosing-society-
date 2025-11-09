<?php
require_once "../header.php";
 $page='view Category';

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
<a href="addcategory.php" class="btn btn-sm btn-success" role="button" style="float:right;margin-top:20px;">+Add Category</a>
	<div>	
   

          <table class="table" id="table">
                    <thead>
					       <tr>
					       </tr>
					</thead>
					 <thead>
							<tr>
							<th class="serial">s.no</th>
							<th>Category Id</th>
							 <th>Category name</th>
							
							 
							<th>Update</th>
							<th>Delete</th>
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
							       
				                   <td>
				<a href="addcategory.php?id=<?php echo $id;?>" class="btn btn-sm btn-primary" role="button">Edit</a>
				                   </td>
				                    <td>
				<a href="viewcategory.php?id=<?php echo $id;?>" class="btn btn-sm btn-danger" role="button">Delete</a>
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