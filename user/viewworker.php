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
						   <h3> Worker</h3>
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