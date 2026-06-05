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
										<th>Withdrawal Amount</th>
										<th>Deduction</th>
										<th>Net Amount</th>
										<th>Date</th>
										<th>Type</th>
										<th>Wallet</th>
										<th>Status</th>
										<th>Hash Id/Remark</th>
									</tr>
								</thead>
								<tbody>
									<?php foreach($withdrawal_history as $withdrawal_h){
										$status=$withdrawal_h['request_status'];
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
										<td>$<?php echo $withdrawal_h['request_amt'];?></td>
										<td>$<?php echo $withdrawal_h['decuct_amt'];?></td>
										<td>$<?php echo ($withdrawal_h['request_amt']-$withdrawal_h['decuct_amt']);?></td>
										<td><?php echo $withdrawal_h['request_date'];?></td>
										<td><?php  echo  $withdrawal_h['eth_add'];?></td>
										<td><?php  echo  $withdrawal_h['wallet_namew'];?></td>
										<td><?php echo $statuss;?></td>
										<td><?php echo $withdrawal_h['comment'];?></td>
									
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
