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
							
							<div class="card mt-5 body-bg">
								<div class="card-header">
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
							</div>
							<div class="card-body">

							<div class="personal-informations-from-item">
								<form role="form" id="mypassform" action="<?php echo base_url();?>top-up" method="POST" onsubmit="return confirm('Are you sure you want to Activate this Id?');">
								<div class="personal-informations-from-item-inner">
									<h4 class="text-danger mt-5">My Activation Amount 
										<span class="text-primary">₹ <?php  echo getfunds($userDetai->user_id);?></span></h4>
									<div class="col-md-12 mb-3">
										<label class="mb-1 form-label" for="userid"><strong>User ID</strong></label> <span id="alertmsg" class="ml-2"></span>
										<input class="form-control" type="text"  placeholder="User ID" name="sponsed_id"  id="sponsed_id" onchange="return getsponserdId();"> 
											<?php echo form_error('sponsed_id'); ?>
									</div>

									<div class="col-md-12 mb-3">
										<label for="select_pv" class="mb-1 form-label">Select PV</label> 
										<?php echo form_error('select_pv'); ?>
										<select name="select_pv" id="select_pv" class="default-select form-control wide" required>
											<option value="">--Select--</option>
											<?php foreach($getpack as $data) { ?>
												<option value="<?= $data['packnm'] ?>"><?= $data['packnm'] ?></option>
											<?php } ?>
										</select>
									</div>

									<div class="col-md-12 mb-3">
										<label for="select_amount" class="mb-1 form-label">Select Amount</label> 
										<?php echo form_error('roipackselect'); ?>
										<select name="roipackselect" id="select_amount" class="default-select form-control wide" required>
											<option value="">--Select Amount--</option>
										</select>
									</div>



									<!-- <div class="col-md-12 mb-3">
										<label for="amount" class="form-label">Enter Amount</label> 
										<span id="alertpack" class="ml-2"></span>
										<input type="number" id="amount" class="form-control" placeholder="Enter Amount" name="roipackselect" required="required" min="100" step="1" onchange="return get_ppplaninfo();">
										
									</div> -->
									

									<div class="col-md-12 mb-3">
										
										<label class="mb-1 form-label" for="tnxpass_1"><strong>Transaction Password</strong></label>
								<?php echo form_error('tnxpass'); ?>
								
								<div class="input-group">
									<?php echo form_input(['class'=>'form-control','type'=>'password','id'=>'tnxpass_1', 'name'=>'tnxpass','placeholder'=>'Enter transaction Password']);?>
									<span class="input-group-text" onclick="togglePassword('tnxpass_1', this)" style="cursor: pointer;">
										<svg width="22" height="20" viewbox="0 0 22 20" fill="none" xmlns="http://www.w3.org/2000/svg">
											<path d="M2 1L20 19" stroke="#718096" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
											<path d="M9.58396 8.58691C9.20868 8.96193 8.99775 9.47067 8.99756 10.0012C8.99737 10.5317 9.20795 11.0406 9.58296 11.4159C9.95798 11.7912 10.4667 12.0021 10.9973 12.0023C11.5278 12.0025 12.0367 11.7919 12.412 11.4169" stroke="#718096" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
											</path>
											<path d="M8.363 3.36506C9.22042 3.11978 10.1082 2.9969 11 3.00006C15 3.00006 18.333 5.33306 21 10.0001C20.222 11.3611 19.388 12.5241 18.497 13.4881M16.357 15.3491C14.726 16.4491 12.942 17.0001 11 17.0001C7 17.0001 3.667 14.6671 1 10.0001C2.369 7.60506 3.913 5.82506 5.632 4.65906" stroke="#718096" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
											</path>
										</svg>
									</span>
					
								</div>
									</div>
									
									<br>
									<center>
										<button class="btn btn-primary text-center w-100" id="submit" type="submit">TOP-UP</button>
									</center>
								</div>
								</form>
                        </div>
                     </div>
                  </div>

               </div>
            </div>
         </main>
      </div>

			<?php
			 	$top_up_id = $this->session->flashdata('top_up_id_stak');

				// Set the value of $pppmsg based on whether 'top_up_id' is available
				if (!empty($top_up_id)) {
					$pppmsg = $top_up_id;
					
				} else {
					$pppmsg ='';
					
				}
			?>
			<?php
				$getdtails=Last_top_Details_po_up($pppmsg);
				if(!empty($getdtails)){
						$spo_id= $getdtails->registeruser_id;
				$usrdetailstts=getUserDetailsByspon_Id($spo_id);
				$fullname = $usrdetailstts->fullname; 
					$regid = $getdtails->registeruser_id;

					$datetime = $getdtails->topupdate;// Example datetime from database
				list($date, $time) = explode(' ', $datetime);
				} else {
					
					$fullname = '';
					$regid = '';
					$date= '';
					$time =' '; 
				}
				//  print_r($getdtails);
				
				
				// echo "Date: " . $date;  // Outputs: 2024-10-09
				// echo "Time: " . $time;  // Outputs: 14:30:00
				
				//print_r($usrdetailstts);
				
			?>
			<div id="showwmsgg" data-custom="<?php echo $pppmsg;?>"></div>


	  <div class="modal fade" id="exampleModalCenteredScrollable" tabindex="-1" aria-labelledby="exampleModalCenteredScrollableTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content" style="border-radius: 15px; overflow: hidden;">
      <div class="modal-body text-center p-4" style="background-color: #fff; border: 6px solid rgb(43, 66, 217); box-shadow: 0 0 20px rgba(52, 243, 153, 0.6);">

        <h3 style="color: #34F399; font-weight: 700;">Congratulations!</h3>
        <p style="color: #555; margin-top: 5px; font-size: 16px;">Awesome, Welcome to Free Shopping Platform</p>

        <div style="margin: 15px 0;">
          <h4 style="color: #111; font-weight: 600;">Username: <?php echo $fullname ; ?></h4> 
          <h4 style="color: #111; font-weight: 600;">User ID: <?php echo $regid; ?></h4>
        </div>

        <h4 style="color: #111; margin-top: 10px;">
          Activation Amount: <span style="color: #34F399; font-weight: bold;">₹<?php echo $getdtails->topup_amt; ?></span>
        </h4>
        <h4 style="color: #111;">
          Activation Date: <span style="color: #34F399; font-weight: bold;"><?php echo $date; ?></span>
        </h4>
        <div><img src="<?php echo base_url();?>assets/images/logo_free_shopb.png" alt="logo" class="img-fluid" style="width: 200px; margin: 15px auto;"></div>

        <button type="button" class="btn btn-primary mt-3" data-bs-dismiss="modal" style="background-color: #3b82f6; border: none; font-weight: bold;">OK</button>
      </div>
    </div>
  </div>
</div>

		<div id="redir" baseurl="<?php echo base_url(); ?>dashboard" style="display:none;"></div>

      <?php include('ufooter.php'); ?>
	        <!-- Bootstrap Bundle with Popper -->
      <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

	  <script>
       $(document).ready(function () {
        var elementmsg = document.getElementById("showwmsgg");
        // alert(elementmsg);
            if (elementmsg) {
                
                var dataValue = elementmsg.dataset.custom;
                // $("#exampleModalCenteredScrollable").modal('show');

                if (dataValue && dataValue.trim() !== '') {
                    $("#exampleModalCenteredScrollable").modal('show');
                }
            }

            // Redirect after modal is closed
            $('#exampleModalCenteredScrollable').on('hidden.bs.modal', function () {
                const element = document.getElementById("redir");
                if (element) {
                    const dataInfo = element.getAttribute("baseurl");
                    if (dataInfo && dataInfo.trim() !== '') {
                        window.location.href = dataInfo;
                    }
                }
            });
    	});
</script>

<script>
$(document).ready(function(){
  $('#select_pv').on('change', function(){
    var pv = $(this).val();

    if(pv !== ''){
      $.ajax({
        url: "<?= base_url('home/get_amt_apck_value') ?>",
        type: "POST",
        data: { pv: pv },
        dataType: "json",
        success: function(res){
          // res is your array of objects
          var $amountSelect = $('#select_amount');
          $amountSelect.empty(); // clear old
          $amountSelect.append('<option value="">--Select Amount--</option>');

          $.each(res, function(index, item){
            // option value = item.id, text = item.packamount1
            $amountSelect.append('<option value="'+item.id+'">₹'+item.packamount1+ '&nbsp; PV' +item.pv+ '</option>');
          });
        },
        error: function(){
          $('#select_amount').empty().append('<option value="">Error fetching data</option>');
        }
      });
    }else{
      $('#select_amount').empty().append('<option value="">--Select Amount--</option>');
    }
  });
});
</script>
