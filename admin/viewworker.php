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
<a href="addworker.php" class="btn btn-sm btn-success" role="button" style="float:right;margin-top:20px;">+Add Worker</a>
	<div>	
   

          <table class="table" id="table">
                    <thead>
					       <tr>
					       </tr>
					</thead>
					 <thead>
							<tr>
							<th class="serial">s.no</th>
							<th>Worker Id</th>
							 <th>Worker name</th>
							<th>Skill</th>
							 <th>Address</th>
							<th>Phone</th>
							 
							<th>Update</th>
							<th>Delete</th>
							 </tr>
					</thead>
					<tbody>
<?php	

             $busSql = "Select * from worker";
             $resultBusSql = mysqli_query($link, $busSql);
                       $i=1;
    while($row = mysqli_fetch_assoc($resultBusSql)){
		       $id=$row['worker_id'];
	          
		       $worker_name=$row['worker_name'];
		       $skill=$row['skill']; 
  $address=$row['address'];
		       $phone=$row['phone']; 		       
                                    

   ?>
	

                                 <tr>
							       <td class="serial"><?php echo $i++; ?></td>
							       <td><?Php echo $id; ?></td>	 
								   <td><?Php echo $worker_name;?></td>
							       <td><?Php echo $skill;?></td>
							        <td><?Php echo  $address;?></td>
							       <td><?Php echo  $phone;?></td>
							       
				                   <td>
				<a href="addworker.php?id=<?php echo $id;?>" class="btn btn-sm btn-primary" role="button">Edit</a>
				                   </td>
				                    <td>
				<a href="viewworker.php?id=<?php echo $id;?>" class="btn btn-sm btn-danger" role="button">Delete</a>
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