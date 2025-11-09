<?php
require_once "../header.php";
 

?>
 

 <?php
       
		  // approve 
       if(isset($_GET['approve']) && $_GET['approve']!=''){
				$id=$_GET["approve"];
$userSql = "update user set status='approve' where user_id='$id'";
             $resultuserSql = mysqli_query($link, $userSql); 
				 alert("Approved successfuly.");
                     }
					 // set to pending
					 if(isset($_GET['pending']) && $_GET['pending']!=''){
				$id=$_GET["pending"];
$userSql = "update user set status='pending' where user_id='$id'";
             $resultuserSql = mysqli_query($link, $userSql); 
				 alert("status chenge to pending.");
                     }
					 //delete
		 
		 if(isset($_GET['id']) && $_GET['id']!=''){
				$id=$_GET["id"];
$userSql = "Delete from user where user_id='$id'";
             $resultuserSql = mysqli_query($link, $userSql); 
				 alert("Rejected successfuly.");
                     }
	
?>	



<div class="content" >
<div class="container" >
 
          <table class="table" id="table">
                    
					 <thead>
							<tr>
							 
							<th>User Id</th>
							<th>First Name</th>
							<th>Last Name</th>
							<th>Username</th>
							<th>Email</th>
							<th>Password</th>
							<th>Address</th>
							<th>Gender</th>
							<th>Phone</th>
							 <th>Status</th>
							 <th>Update</th>
							 <th>Delete</th>
							 </tr>
					</thead>
					<tbody>
<?php	

             $busSql = "Select * from user ";
             $resultBusSql = mysqli_query($link, $busSql);
                       $i=1;
    while($row = mysqli_fetch_assoc($resultBusSql)){
		       $id=$row['user_id'];
	           $first_name= $row['first_name'];
		       $last_name=$row['last_name']; 
		       $username=$row['username'];
		       $email=$row['email']; 
		       $password=$row['password'];
		       $designation=$row['address']; 
		       $gender=$row['gender'];
		       $phone=$row['phone'];
			   $status=$row['status'];
                      $i++;              

   ?>
	

                                 <tr>
							        
							       <td><?Php echo $id; ?></td>	 
							       <td><?Php echo $first_name;?></td>
							       <td><?Php echo $last_name ;?></td>
							       <td><?Php echo $username;?></td>
							       <td><?Php echo $email;?></td>
							       <td><?Php echo $password ;?></td>
							       <td><?Php echo $designation;?></td>
							       <td><?Php echo  $gender;?></td>
							       <td><?Php echo $phone;?></td>
									<td><?Php echo $status;?></td>
									 
							 <?php
							   if($status=="pending"){
								   ?>
				 
				  <td>
				<a href="user.php?approve=<?php echo $id;?>" class="btn btn-sm btn-warning" role="button">Approve</a>
				                   </td>
				    <?php 
			   }else{
				   ?>
				    <td>
				<a href='user.php?pending=<?php echo $id;?>' class='btn btn-sm btn-primary' role='button'>pending</a>
				                   </td> <?php  
			   }
							 ?>
								    
				                    <td>
				<a href="user.php?id=<?php echo $id;?>" class="btn btn-sm btn-danger" role="button">Reject</a>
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