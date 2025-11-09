<?php
require_once "../header.php";
 $page='view complain';
$userid=$_SESSION['userid'];
?>
 

 <?php
       
		 
		
?>	
<body>
<div class="container-fluid" >
<div class="container" >
        
   

          <table class="table" id="table">
                    <thead>
					       <tr>
						   <h3>Complain</h3>
					       </tr>
					</thead>
					 <thead>
							<tr>
							<th class="serial">s.no</th>
							<th>complain Id</th>
							 <th>complain</th>
							<th>User Id</th>

							<th>service id</th>
							 <th>Payment Type</th>
							<th>Available From</th>
							 
							 <th>Available To</th>
							 <th>Date</th>
							 <th>Worker Id</th>
							 <th>Status</th>
							 <th>Feedback</th>
							
							
							
							</tr>
					</thead>
					<tbody>
<?php	

               $query="SELECT * FROM complain where user_id='$userid'   ";
		$result= mysqli_query($link,$query);
		$i=1;
		   while( $row=mysqli_fetch_assoc($result)){
			  $id=$row['complain_id'];
				
				$payment_type=$row['payment_type'];
				 $worker_id=$row['worker_id'];
				$complain_name=$row['complain_name'];
				 $user_id=$row['user_id'];
				$service_id=$row['service_id']; 
				 $timefrom=$row['timefrom'];
				$timeto=$row['timeto'];
				 $status=$row['status'];
				$date=$row['date'];        
                                    

   ?>
	

                                 <tr>
							       <td class="serial"><?php echo $i++; ?></td>
							       <td><?Php echo $id; ?></td>	 
								   <td><?Php echo $complain_name;?></td>
							       <td><?Php echo $user_id;?></td>
							        <td><?Php echo $service_id;?></td>
							     <td><?Php echo $payment_type; ?></td>	 
								   <td><?Php echo $timefrom;?></td>
							       <td><?Php echo $timeto;?></td>
							        <td><?Php echo $date;?></td>
							     <td><?Php echo $worker_id;?></td>
							     <td><?Php echo $status;?></td>
							     <?php if($status=="complete"){
								   ?>
				 
				  <td>
				<a href="feedback.php?feedback=<?php echo $id;?>" class="btn btn-sm btn-warning" role="button">feedback</a>
				                   </td>
				    <?php 
			   }
		                ?>           </tr>
					</tbody>
	<?php
	}
	?>
	</div>
	</div>
	</div>
</body>
</html>