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

							<div id="inr_request" class="card-header">
								<h4 class="text-center">INR Request</h4>
								<div class="text-center">
									<img src="<?php echo base_url(); ?>myadmin/upload/<?php echo !empty(get_admi()->InrQR) ? get_admi()->InrQR : 'qr.png'; ?>" alt="QR Code" height="250" width="250">
								</div><br>

								<?php if (!empty(get_admi()->Upi_id)) { ?>
									<div class="text-center mb-2">
										<input type="text" id="inrupi_Id" value="<?php echo get_admi()->Upi_id; ?>" style="display:none;">
										<div class="p-2 text-primary d-inline"><?php echo get_admi()->Upi_id; ?></div>
										<div id="inrhowcopy" class="text-success mt-2"></div>
									</div>
									<div style="text-align: center;">
										<button onclick="copyToClipboard('inrupi_Id', 'inrhowcopy')" class="btn btn-info text-center p-1">
											Copy UPI ID
										</button>
									</div>

                            
                            
								<?php } ?>
							
							</div>            

							<?php if($msg=$this->session->flashdata('msg_invalid')) {
								$msg_class=$this->session->flashdata('msg_class');?>
								<div class="input-group mb-3 alert <?php echo $msg_class;?>">
									<?= $msg; ?>
								</div>


							<?php } if($smsg=$this->session->flashdata('msg_success')) {
								$smsg_class=$this->session->flashdata('msg_class');?>
								<div class="input-group mb-3 alert <?php echo $smsg_class;?>">
									<?= $smsg; ?>
								</div>
							<?php } ?>

							<?php
								$topup = $userDetai->istopup;
								?>
							<form role="form" id="myForm" action="<?php echo base_url();?>purchase-request" method="POST" enctype="multipart/form-data">
								<div class="personal-informations-from-item-inner">
									 <!-- Hidden field to pass PHP variable to JS -->
    								<input type="hidden" id="topup" value="<?php echo $topup; ?>">
									<div class="row  ">	
										<div class="col-md-12 mb-3">
											<label  class="form-label" for="curenc_t"><strong>Select Currency</strong></label>
											<select class="default-select form-control wide mb-3" id="currencyty" name="mycuren_type" Required>
												<!-- <option value="">--Select Currency--</option> -->
												<option value="INR">INR</option>
												<!-- <option value="USDT">USDT</option> -->
											</select>
											<?php echo form_error('mycuren_type'); ?> 
											<label class="form-label" for="diposiramt"><strong>Deposit Amount</strong></label>
									
											<?php echo form_error('diposiramt'); ?> 
											<input class="form-control" type="number" id="diposiramt" name="diposiramt" placeholder="Enter Deposit Amount" required>

										</div>
										<div class="col-md-12 mb-3">
											<label class="form-label" for="HashId"><strong>Hash Id/ Utr /Refferance.</strong></label>
											<?php echo form_error('hash_id'); ?>
											<?php echo form_input(['class'=>'form-control','type'=>'text','id'=>'HashId', 'name'=>'hash_id','placeholder'=>'Enter hash id / UTR no / Refferance no', 'required'=>'required']);?>
										</div>
										<div class="col-md-12 mb-3">
											<label class="form-label" for="upload"><strong>Upload Reciept</strong></label>
											<?php echo form_error('file'); //'name'=>'userfile'?>
											<?php echo form_input(['class'=>'form-control','type'=>'file','id'=>'upload', 'name'=>'file', 'required'=>'required']);?>
										</div>
										
										<br>
										<center>
											<input class="btn btn-primary text-center" id="submit" type="submit" value="Fund Request">
											<br>
										</center>
									</div>
								</div>
							</form>

						
                        </div>
                     </div>
                  </div>

               </div>
            </div>
         </main>
      </div>
      <?php include('ufooter.php'); ?>

	  <script>
		function copyToClipboard(inputId, messageId) {
			var copyText = document.getElementById(inputId).value;
			navigator.clipboard.writeText(copyText).then(() => {
				$("#" + messageId).html('<b>UPI Id Copied Successfully!</b>');
			});

			setTimeout(() => {
				$("#" + messageId).html('');
			}, 4000);
		}
		
	  </script>
	  <script>
		document.getElementById('myForm').addEventListener('submit', function(e) {
			var topup = document.getElementById('topup').value;
			if (topup != 1) {
				alert("You need to top up your account before making a purchase.");
				e.preventDefault();  // stop form submission
			}
		});
</script>
