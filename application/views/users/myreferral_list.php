<?php include('uheader.php');?>
<?php include('usidebar.php');?>
      <script>document.addEventListener("DOMContentLoaded",(function(){$("#title").length>0&&$(".title").html($("#title").html())}))</script>
      <div id="title" class="d-none">All Diet Plans</div>
      <div class="adminuiux-wrap">
         <main class="adminuiux-content has-sidebar" onclick="contentClick()">
            <div class="container mt-3" id="main-content">
               <div class="row gx-3">
                  <div class="col-12 col-md-6 col-lg-12 mb-3">
                     <div class="card adminuiux-card">
						<div class="card-header">
							<h3><?php echo $tag;?></h3>
						</div>
                        <div class="card-body pt-2">
							<div class="table-responsive">
							<table class="table table-bordered text-center auto-index table-striped " id="example">
								<thead >
										<tr>
											<th>SN.</th>
											<th >Userid</th>
											<th >Full Name</th>
											<th >Mobile</th>
											<th >Sponsor</th>
											<th>Position</th>
											<th >Joining Date</th>
											<th >Deposit Amount</th>
											<th> Team Business</th>
										</tr>
									</thead>
									<tbody>
										<?php $count=0; 
											foreach($myreffuser as $myref) {
											$count++;
											
											$yt=gettopopsum($myref['user_id']);
											if(!empty($yt))
											{
												$topamt=$yt;
											}
											else{
												$topamt="0.00";
											}
											$getuser_d=getUserDetailsByspon_Id($myref['user_id']);
											$myteambus=$getuser_d->teambusiness;
											$gemybus=gettopopsum($myref['user_id']);
											if(!empty($gemybus))
											{
												if (is_int($gemybus)) {
								
													$roi_income=$gemybus;
												}
												else
												{
												$roi_income=round($gemybus, 2);
												}
												$finalbus=$myteambus+$roi_income;
											}
											else{
												$finalbus=$myteambus;
											}
										
											
									

											?>
											<tr>
												<td></td>
												<td><?php echo $myref['user_id'];?></td>
												<td><?php echo $myref['fullname'];?></td>
												<td><?php echo $myref['mobile'];?></td>

												<td><?php echo $myref['sponserd_id'];?></td>
												<td><?php echo $myref['actual_position'];?></td>
												
												<td><?php echo $myref['register_date'];?></td>
												<td>₹ <?php echo  $topamt;?></td>
												<td>₹ <?php echo  $finalbus;?></th>
											
										</tr>

									<?php }?>

								</tbody>
							</table>
							</div>
                        </div>
                     </div>
                  </div>

               </div>
            </div>
         </main>
      </div>
      <?php include('ufooter.php'); ?>
