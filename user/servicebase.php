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
						   <h3>Service base Payment</h3>
					       </tr>
					</thead>
					 <thead>
					 
							<tr>
							<th class="serial">s.no</th>
							<th>Payment Id</th>
							 <th>User Id</th>
							<th>Amount</th>

							<th>Date</th>
							 
							 <th>Status</th>
							
							
							
							</tr>
					</thead>
					<tbody>
<?php	

               $query="SELECT * FROM servicebase where user_id='$userid'   ";
		$result= mysqli_query($link,$query);
		$i=1;
		   while( $row=mysqli_fetch_assoc($result)){
			  $id=$row['spay_id'];
				
				$amount=$row['amount'];
				  
				 $user_id=$row['user_id'];
				 
				 $status=$row['status'];
				$date=$row['date'];        
                                    

   ?>
	

                                 <tr>
							       <td class="serial"><?php echo $i++; ?></td>
							       <td><?Php echo $id; ?></td>	 
								    <td><?Php echo $user_id;?></td>
							        <td><?Php echo $amount;?></td>
							    
							        <td><?Php echo $date;?></td>
							     
							      
							     
							    <td><?Php  if($status==0){
										$status="Pending";
										
										echo $status;
									}else{
										$status="Paid";
										
										echo $status;
										
									}?></td>
							     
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