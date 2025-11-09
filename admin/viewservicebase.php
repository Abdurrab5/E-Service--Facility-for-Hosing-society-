<?php
require_once "../header.php";
 

?>
 

 <?php
       
		  // approve 
       if(isset($_GET['approve']) && $_GET['approve']!=''){
				$id=$_GET["approve"];
$userSql = "update servicebase set status=1 where spay_id='$id'";
             $resultuserSql = mysqli_query($link, $userSql); 
				 alert("Approved successfuly.");
                     }
					 // set to pending
					 if(isset($_GET['pending']) && $_GET['pending']!=''){
				$id=$_GET["pending"];
$userSql = "update servicebase set status=0 where spay_id='$id'";
             $resultuserSql = mysqli_query($link, $userSql); 
				 alert("status chenge to pending.");
                     }
					 //delete
		 
		 if(isset($_GET['id']) && $_GET['id']!=''){
				$id=$_GET["id"];
$userSql = "Delete from servicebase where spay_id='$id'";
             $resultuserSql = mysqli_query($link, $userSql); 
				 alert("Rejected successfuly.");
                     }
	
?>	



<div class="content" >
<div class="container" >
 
          <table class="table" id="table">
                    <thead>
							<tr>
							<h3> Servicebase Payment</h3>
							</tr>
					 <thead>
							<tr>
							 
							<th>pay Id</th>
							<th>User Id</th>
							<th>Amount</th>
							<th>Date</th>
							<th>Status</th>
							 
							  
							 <th>Update</th>
							 <th>Delete</th>
							 </tr>
					</thead>
					<tbody>
<?php	

             $busSql = "Select * from servicebase ";
             $resultBusSql = mysqli_query($link, $busSql);
                       $i=1;
    while($row = mysqli_fetch_assoc($resultBusSql)){
		       $id=$row['spay_id'];
	           $user_id= $row['user_id'];
		       $amount=$row['amount']; 
		       $date=$row['date'];
		       
			   $status=$row['status'];
                      $i++;              

   ?>
	

                                 <tr>
							        
							       <td><?Php echo $id; ?></td>	 
							       <td><?Php echo $user_id;?></td>
							       <td><?Php echo  $amount ;?></td>
							       <td><?Php echo  $date;?></td>
							       
									<td><?Php  if($status==0){
										$status="Pending";
										
										echo $status;
										 ?>
				 
				  <td>
				<a href="viewservicebase.php?approve=<?php echo $id;?>" class="btn btn-sm btn-warning" role="button">Approve</a>
				                   </td>
				    <?php 
									}else{
										$status="Paid";
										
										echo $status;
										 ?>
				    <td>
				<a href='viewservicebase.php?pending=<?php echo $id;?>' class='btn btn-sm btn-primary' role='button'>pending</a>
				                   </td> <?php  
										
									}?></td>
									 
							 
								    
				                    <td>
				<a href="viewservicebase.php?id=<?php echo $id;?>" class="btn btn-sm btn-danger" role="button">Reject</a>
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