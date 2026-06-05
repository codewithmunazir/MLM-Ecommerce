<?php include('uheader.php');?>
<?php include('usidebar.php');?>
      <script>document.addEventListener("DOMContentLoaded",(function(){$("#title").length>0&&$(".title").html($("#title").html())}))</script>
      <!-- <div id="title" class="d-none">All Diet Plans</div> -->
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
								<thead class="text-capitalize">
									<tr>
										<th scope="col">SI.No</th>
										<th scope="col">Create Date</th>
										<th scope="col">Reward</th>
										<th scope="col">PV Match</th>
										<th scope="col">Pass Days</th>
										<th scope="col">Required PV</th>
										<th scope="col">Required Time(Days)</th>
										<th scope="col">Status</th>
										<th scope="col">Recieve Date</th>
										<th scope="col">Reward No</th>
									</tr>
								</thead>
								<tbody>
									<?php 

										foreach($awardreward as $income) {

											 $status=$income['isactive'];
												if( $status == 2)
												{
												$statuss= "On pending";
												$msg="";
												}
												
												elseif ($status == 1){
												$statuss="Success";
												$msg="";

												} else {
												$statuss="Cancel";
												$msg="";
												}
												
											?>
											<tr>            
												<td></td> 
												<td><?php  echo $income['wdate'];?></td>
												<td><?php echo $income['remark'];?></td>
												<td><?php echo $income['first_leg'];?></td>
												<td><?php echo $income['sec_leg'];?></td>
												<td><?php echo $income['reuire_first_leg'];?></td>
												<td><?php echo $income['require_sec_leg'];?></td>
												<td><?php echo $statuss; ?></td>
												<td><?php echo $income['action_date'];?></td>
												<td><?php echo $income['require_user'];?></td>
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
