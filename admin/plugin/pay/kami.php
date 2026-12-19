 <?php
require_once dirname(__DIR__, 3) . '/cofd/admin_guard.php';

 require('../../../cofd/common.php');
 include("set.php");
 include("cookie.php");
 $dellkey=$_GET['delkey'];
 ?>
 <main class="lyear-layout-content">
	     <div class="container-fluid">
	         <div class="row">
	             <div class="col-lg-12">
	                 <div class="card">
						 <?php	
					 echo '  <div class="row">
														              <div class="col-lg-12">
														                  <div class="card">
														                      <div class="card-body">
														                          <div class="alert alert-info" role="alert">By.熙鹤  倒卖必死全家，单身114514年</div>
														                          <div class="table-responsive">
														                              <table class="table table-bordered">
														                                  <thead>
														                                      <tr>
														                                          <th>卡密</th>
														  										 <th>Del It</th>
														                                      </tr>
														                                  </thead>
														                                  <tbody>
														                                  <tbody>';
														                            
														                                            $stmt = $conn->prepare("SELECT * FROM kami WHERE gs = ?");  
														                                            $stmt->bind_param("s", $dellkey); 
														                                            $stmt->execute();  
														                                            $result = $stmt->get_result();  
														                                            while ($row = $result->fetch_assoc()) { 
														                                                  
														                                               echo '<tr>
														                  <td> ' . $row["km"] . ' </td>
														                  <td>
														                  <div class="btn-group">
														                              <a class="btn btn-xs btn-default" href="callmndell.php?delkey=' . $row["id"] . '&bkey=' .$dellkey.'" title="Del" data-toggle="tooltip"><i class="mdi mdi-window-close"></i></a>
														                  </div>
														                  
														              </tr>';
														                                                  
														                                              }
														                                           
														                                          
														  
														  
														                                 echo ' </tbody>
														                              </table>
						
																					         
														                          </div>
														  
														                      </div>
														                  </div>
														              </div>
														  
														          </div>
														  
														      </div>';
														  
													?>	
							
                               </tbody>
                            </table>
                        </div>

                  

 	    <div class="container-fluid">
 	         <div class="row">
				          <div class="col-lg-12">
				              <div class="card">
				                  <div class="tab-content">
				                      <div class="tab-pane active">
				  
				                        <form action="callkamiplus.php?dellkey=<?php echo htmlspecialchars($dellkey); ?>" method="post" name="edit-form" class="edit-form">
				                              <div class="form-group">
				                                  <textarea class="form-control" id="kmil" name="kmil" rows="4" placeholder="输入您的卡密，一行一个"></textarea>  
												  </div>
				                                  <div class="form-group">
				                                      <button id="gxdm" type="submit" class="btn btn-primary m-r-5">添 加</button>
				  									</form>
				                                  </div>
				  								
				              
				  
				                      </div>
				                  </div>
        </div>

    </div>

</main>
						 
	 
	 
	 </div>
	                     </div>
	 
	                 </div>
	             </div>
				
				  
				              </div>
				          </div>
				  
	
	     </div>
	 
	 </div>
	         </div>
	 
	     </div>
	 </main> 
	