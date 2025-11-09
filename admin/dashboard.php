 
<?php 

     require '../header.php';     
	 $page='Dashboard';
?>
   

<?php
        
        $page="dashboard";
	 	
		$servicecount=service($link);
		$workercount=worker($link);
		$usercount=user($link);
		$categorycount=category($link); 
?>
 
  <body>
   
 
                
               <div id="status">
                    <div id="faculty" class="info-box status-item">
                        <div class="heading">
                            <h5>Worker</h5>
                            <div class="info">
                                <i class="fas fa-ticket-alt"></i>
                            </div>
                        </div>
                        <div class="info-content text-primary">
                            <p>Total Worker</p>
                            <p class="num "  >
                                <?php 
                                 echo count($workercount) ;
                                ?>
                            </p>
                        </div>
                        <a href="./viewworker.php">View More <i class="fas fa-arrow-right"></i></a>
                    </div>
                    <div id="student" class="info-box status-item">
                        <div class="heading">
                            <h5>Category</h5>
                            <div class="info">
                                <i class="fas fa-bus"></i>
                            </div>
                        </div>
                        <div class="info-content text-success">
                            <p>Total Category</p>
                            <p class="num" data-target="<?php 
                                     
                                ?>">
                                <?php 
                              echo count($categorycount) ;
                                ?>
                            </p>
                        </div>
                        <a href="./viewcategory.php">View More <i class="fas fa-arrow-right"></i></a>
                    </div>
					 <div id="student" class="info-box status-item">
                        <div class="heading">
                            <h5>Services</h5>
                            <div class="info">
                                <i class="fas fa-bus"></i>
                            </div>
                        </div>
                        <div class="info-content text-success">
                            <p>Total Services</p>
                            <p class="num" data-target="<?php 
                                     
                                ?>">
                                <?php 
                              echo count($servicecount) ;
                                ?>
                            </p>
                        </div>
                        <a href="./viewcategory.php">View More <i class="fas fa-arrow-right"></i></a>
                    </div>
					<div id="faculty" class="info-box status-item">
                        <div class="heading">
                            <h5>User</h5>
                            <div class="info">
                                <i class="fas fa-bus"></i>
                            </div>
                        </div>
                        <div class="info-content text-success">
                            <p>Total User</p>
                            <p class="num" data-target="<?php 
                                     
                                ?>">
                                <?php 
                                echo count($usercount) ;
                                ?>
                            </p>
                        </div>
                        <a href="./user.php">View More <i class="fas fa-arrow-right"></i></a>
                    </div>
					
					</div>