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
										<th>Sr No.</th>                               
										<th>Credit</th>
										<th>Debit</th>
										<th>Date</th>
										<th>Status</th> 
									</tr>
								</thead>
								<tbody>
                                    <?php foreach($fundp2pTran_recieve as $data) {?>

                                        <tr>
                                            <td></td>
                                            <td><?= $data['credit']?></td>
                                            <td><?= $data['debit']?></td>
                                            <td><?= $data['wdate']?></td>
                                            <td><?= $data['wstatus']?></td>
                                        </tr>

                                   <?php  } ?>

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
