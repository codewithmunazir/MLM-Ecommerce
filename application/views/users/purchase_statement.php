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
										<th>Amount</th>
										<th>Status</th>
										<th>Date</th>
										<th>Remark</th>
										<th>Discount</th>
										<th>Net Amt</th>
										<th>RPV</th>
										<th>ARPV</th>
										<th>RBPV</th>
									</tr>
								</thead> 
									<?php 
                                    foreach($fundrequest_state as $fund_req_his){ ?>
                                        <tr>
                                            <td></td>
                                            <td>₹ <?php echo $fund_req_his['amt'];?></td>
                                            <td><?php  echo  $fund_req_his['wstatus'];?></td>
                                            <td><?php  echo  $fund_req_his['wdate'];?></td>
                                            <td><?php  echo  $fund_req_his['remark'];?></td>
                                            <td><?php  echo  $fund_req_his['off_value'];?></td>
                                            <td><?php  echo  $fund_req_his['final_paid'];?></td>
                                            <td><?php  echo  $fund_req_his['rpv'];?></td>
                                            <td><?php  echo  $fund_req_his['Arpv'];?></td>
                                            <td><?php  echo  $fund_req_his['rbpv'];?></td>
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
