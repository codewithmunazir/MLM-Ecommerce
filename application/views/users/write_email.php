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
			  				<?php if($smsg=$this->session->flashdata('msg_successemail')) {
								$smsg_class=$this->session->flashdata('msg_class');?>
								<div class="input-group mb-3 alert <?php echo $smsg_class;?>">
								<?= $smsg; ?>
								</div>
							<?php } ?>
								
							<div class="col-lg-6 col-sm-12 grid-margin stretch-card m-auto">

								<form role="form" id="mypassform" action="<?php echo base_url();?>support-email" method="POST" >
									
									<div class="col-md-12 mb-3">
										<label class="mb-1 form-label"><strong>To</strong></label>
										<input type="email" class="form-control" value="Admin" Readonly="Readonly" name="emailto" style="background-color: #f0f8ff; color: #2e8b57;">
									</div>
									
									<div class="col-md-12 mb-3">
										<label class="mb-1 form-label"><strong>Subject</strong></label> <?php echo form_error('subject'); ?>  
										<input class="form-control" placeholder="Enter Subject" name="subject" size="50" style="color: #ffffff;">
									</div>

									<div class="col-md-12 mb-3">
										<label class="mb-1 form-label"><strong>Message</strong></label><?php echo form_error('message'); ?>
										<textarea class="form-control" placeholder="Write Message Here....." style="height:150px; color: #ffffff;" name="message" ></textarea>
									</div>
									
									<br>
									<center>
											<input type="submit" class="btn btn-primary text-center" value="Send">
									</center>
								</form>
							</div>
						
                        </div>
                     </div>
                  </div>

               </div>
            </div>
         </main>
      </div>
      <?php include('ufooter.php'); ?>
