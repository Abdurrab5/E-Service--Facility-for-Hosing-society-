<?php
require_once "../header.php";
 $page='view feedback';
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
						   <h3>feedback</h3>
					       </tr>
					</thead>
					 <thead>
							<tr>
							<th class="serial">s.no</th>
							<th>feedback Id</th>
							<th>complain Id</th>
							 <th>complain</th>
							<th>User Id</th>

							<th>Rating</th>
							 <th>feedback</th>
							
							
							
							
							</tr>
					</thead>
					<tbody>
<?php	

               $query="SELECT * FROM feedback  where user_id='$userid'  ";
		$result= mysqli_query($link,$query);
		$i=1;
		   while( $row=mysqli_fetch_assoc($result)){
			   $id=$row['feedback_id'];
			  $complain_id=$row['complain_id'];
				
				 
				$complain_name=$row['complain_name'];
				 $user_id=$row['user_id'];
				 
				 $rating=$row['rating'];
				$feedback=$row['feedback'];        
                                    

   ?>
	

                                 <tr>
							       <td class="serial"><?php echo $i++; ?></td>
							       <td><?Php echo $id; ?></td>	 
								   <td><?Php echo $complain_name;?></td>
								   <td><?Php echo $complain_id;?></td>
							       <td><?Php echo $user_id;?></td>
							        
							     <td><?Php echo $rating;?></td>
							     <td><?Php echo $feedback;?></td>
							     
				                   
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