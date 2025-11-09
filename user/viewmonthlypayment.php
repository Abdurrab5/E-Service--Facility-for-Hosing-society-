<?php
require_once "../header.php";
 $page='view complain';
$userid=$_SESSION['userid'];
$total=0;
?>
 

 <?php
       
		 
		
?>	
<body>
<div class="container-fluid" >
<div class="container" >
        
   

          <table class="table" id="table">
                    <thead>
					       <tr>
						   <h3>Mothly Payment</h3>
					       </tr>
					</thead>
					 <thead>
					 
							<tr>
							<th class="serial">s.no</th>
							<th>Payment Id</th>
							 <th>User Id</th>
							

							<th>Date</th>
							 
							 <th>Status</th>
							<th>Amount</th>
							
							
							</tr>
					</thead>
					<tbody>
<?php	

               $query="SELECT * FROM monthlypayment where user_id='$userid'  and status=0 ";
		$result= mysqli_query($link,$query);
		$i=1;
		   while( $row=mysqli_fetch_assoc($result)){
			  $id=$row['mpay_id'];
				
				$amount=$row['amount'];
				  
				 $user_id=$row['user_id'];
				 
				 $status=$row['status'];
				$date=$row['date'];        
                  $total=$total+$amount;                  

   ?>
	

                                 <tr>
							       <td class="serial"><?php echo $i++; ?></td>
							       <td><?Php echo $id; ?></td>	 
								    <td><?Php echo $user_id;?></td>
							       
							    
							        <td><?Php echo $date;?></td>
							     
							    <td><?Php  if($status==0){
										$status="Pending";
										
										echo $status;
									}else{
										$status="Paid";
										
										echo $status;
										
									}?></td>
							       <td><?Php echo $amount;?></td>
							   
		                           </tr>
					
	<?php
	}
	?>
	<tr>
	<td colspan="5">Total</td>
	 <td ><?Php echo $total;?></td>
	</tr>
	</tbody>
	</div>
	</div>
	</div>
</body>
</html>