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
								<thead class="text-capitalize">
									<tr>
										<th>Sr No</th>               
										<th>Request Amount</th>
										<!-- <th>Refference No</th> -->
										<th>Product Type</th>
										<th>Wallet</th>
										<th>Status</th>
										<th>Date</th>
										<th>Remark</th>
									</tr>
								</thead>
								<tbody>
									<?php 
                                    foreach($fundrequest_his as $fund_req_his){
										$status=$fund_req_his['request_status'];
										if( $status == 2)
										{
										$statuss= "On pending";
										}
										elseif ($status == 1) {
										$statuss= "Success";
										}
										elseif ($status == 0) {
											$statuss= "Reject";
										}
										else{
											$statuss="none";
										}
										
										
									?>

								<tr>
									<td></td>
									<td>₹ <?php echo $fund_req_his['request_amt'];?></td>
									<!-- <td><?php //echo $fund_req_his['hash_id'];?></td> -->
									<td><?php echo $fund_req_his['utr'];?></td>
									<td><?php echo $fund_req_his['reciept'];?></td>
									<td><?php echo $statuss;?></td>
									<td><?php  echo  $fund_req_his['request_date'];?></td>
									<td><?php  echo  $fund_req_his['remark'];?></td>
								</tr>
								<?php } ?>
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
