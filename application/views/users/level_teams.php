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
										<th>SN.</th>
										<th >Userid</th>
										<th >Full Name</th>
										<th >Sponsor</th>
										<th >Joining Date</th>
										<th >Deposit Amount</th>
										<th> Level</th>
									</tr>
								</thead>
								<tbody>
									<?php if (!empty($tree)): ?>
                                                <?php foreach ($tree as $row): ?>
                                                    <tr>
                                                        <td></td>
                                                        <td><?= $row['user_id'] ?></td>
                                                         <td><?= $row['fullname'] ?></td>
                                                        <td><?= $row['sponserd_id'] ?></td>
                                                        <td>
                                                          <?php 
                                                              echo gettopopsum($row['user_id']);?>
                                                                    
                                                        </td> 
                                                        <td><?php echo $row['register_date'];?></td>
                                                        <td> L- <?= $row['level'] ?></td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            <?php else: ?>
                                                <tr><td colspan="4">No downline found.</td></tr>
                                            <?php endif; ?>  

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
