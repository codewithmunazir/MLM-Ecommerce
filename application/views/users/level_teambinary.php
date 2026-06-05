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
											<th >Parent Id</th>
											<th >Sponsor Id</th>
											<th>Position</th>
											<th >Joining Date</th>
										</tr>
									</thead>
									<tbody>
										<?php $count=0; 
											foreach($our_list as $myref) {
											$count++;
											
											$user_details_mysp=getUserDetailsByspon_Id($myref['user_id']);
											if(!empty($user_details_mysp))
											{
												$sponser=$user_details_mysp->sponserd_id;
												$parent=$user_details_mysp->parent_idd;
												$joinin=$user_details_mysp->register_date;

												

											}else{
												$sponser=' ';
												$parent=' ';
												$joinin=' ';
											}
											
									

											?>
											<tr>
												<td></td>
												<td><?php echo $myref['user_id'];?></td>
												<td><?php echo $parent;?></td>
												<td><?php echo $sponser;?></td>
													<td><?php echo $myref['side'];?></td>
												<td><?php echo $joinin;?></td>
												
											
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
