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
										<th>Date-Time</th>
										<th>Send To</th>
										<th>Subject</th>
										<th>Message</th>
										<th>Action</th>
							
									</tr>
								</thead>
								<tbody>
									<?php foreach($outbox as $outmail){
										$head_ing=$outmail['description'];
										$short_heading= substr($head_ing, 0, 15);
										?>
									
									<tr><a href="#">
										<td></td>     
										<td><?php echo $outmail['create_date'];?></td>
										<td><?php echo $outmail['mail_to'];?></td>
										<td><?php echo $outmail['subject']; ?></td>
										<td><?php echo  $short_heading;?>  ... <a href="<?php echo base_url();?>mail/<?php echo $outmail['chat_key'];?>">Show</a></td>
										<td>
										<div class="d-flex">
											<a href="<?php echo base_url()?>delemail/<?php echo $outmail['chat_key'];?>" class="btn btn-danger shadow btn-xs sharp">Delete</a>
										</div>                                              
										</td>
									</a>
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
