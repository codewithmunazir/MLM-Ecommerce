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

						<?php
							$curent_val = sssum_ttl_coupon($userDetai->user_id);

							if($curent_val>0)
							{
								$coupon=1;
								
							}else{
								$coupon=0;
							}

						?>
						<div class="row mt-2">
							<div class="col-lg-8 col-sm-12 grid-margin stretch-card m-auto mb-3">
								<div class="card body-bg">
									<div class="card-header">
										<h5 class="card-title text-center">Purchase Product </h5>
									</div>
									<div class="card-body px-4 d-none" id="amounfield">
										<h4 class="fs-18 font-w600 mb-1 text-nowrap">Balance</h4>
										<h5><span class="text-primary"><span id="nameincome"></span> </span></h5>
										<div class="d-flex align-items-end justify-content-between">
											<!--<span><small class="text-primary">76</small> left from target</span>-->
											<h4 class="mb-0 fs-32 font-w800" >₹ <span id="balancemy"></span></h4>
										</div>
									</div>
									<div class="row p-3 d-none" id="add_purchase">
										<?php $tlpurch=get_user_creditt_puchase($userDetai->user_id);
														$purchase_50=$tlpurch*0.50;?>
										<div class="col-6">
											<div class="card">
												<div class="card-body">
													<div class="wallet-title">FMCG Purchase Balance</div>
														₹ <span id="pp_fmcg"><?php echo $purchase_50-get_user_with_type_puchase($userDetai->user_id,'FMCG');
													?></span>
												</div>
											</div>
										</div>
										<div class="col-6">
											<div class="card">
												<div class="card-body">
													<div class="wallet-title">Ayurvadic Purchase Balance</div>
														₹ <span id="pp_ayurvad"><?php echo $purchase_50-get_user_with_type_puchase($userDetai->user_id,'Ayurvadic');?></span>
												</div>
											</div>
										</div>
									</div>

									<div class="row p-3 d-none" id="add_repurchase">
										<div class="col-6">
											<?php $tlrepurch=get_credid_ad_repurchase($userDetai->user_id);
														$re_purchase_50=$tlrepurch*0.50;?>
											<div class="card">
												<div class="card-body">
													<div class="wallet-title">FMCG Purchase Balance</div>
														₹ <span id="rp_fmcg">1000 <?php echo $re_purchase_50-get_user_with_type_ad_repurchase($userDetai->user_id,'FMCG');?></span>
												</div>
											</div>
										</div>
										<div class="col-6">
											<div class="card">
												<div class="card-body">
													<div class="wallet-title">Ayurvadic Purchase Balance</div>
														₹ <span id="rp_ayurvad">1000 <?php echo $re_purchase_50-get_user_with_type_ad_repurchase($userDetai->user_id,'Ayurvadic');?></span>
												</div>
											</div>
										</div>
									</div>
									
								

									<div class="crad-header mt-2 m-auto">
										<?php if($msg=$this->session->flashdata('msg_invalid')) {
										$msg_class=$this->session->flashdata('msg_class');?>
										<div class="input-group mb-3 alert <?php echo $msg_class;?>">
										<?= $msg; ?>
										</div>
										<?php } ?>
									</div>
										
									<div class="card-body pt-2">
										
										<form class="forms-sample" action="<?php echo base_url();?>purchase-request"  method="POST" onsubmit="return chackFormData();">
		
											<input type="hidden" name="is_coupon" value="<?= $coupon ?>">

											<div class="form-group mb-3" >
												<label class="mb-1 form-label" for="wtype"><strong>Select Wallet</strong></label>
												<?php echo form_error('wallett'); ?>
												<select class="default-select  form-control" name="wallett" id="wallet_type" onchange="chack_wallet()" required>
													<option value="">--Select--</option>
													<option value="Activation ax_tbl_wallet_fund <?php echo get_user_balance_activation($userDetai->user_id);?>">Activation</option>
													<option value="Purchase ax_tbl_apv_wallet <?php echo get_user_balance_ad_puchase($userDetai->user_id);?>">Advertisement Purchase</option>
													<option value="Re-Purchase direct_wallet <?php echo get_user_balance_ad_repurchase($userDetai->user_id);?>">Advertisement Re-Purchase</option>
												</select>
											</div>
											<!-- <div class="form-group mb-3" id="currency_ty" style="display:none;">  -->
											
											<div class="form-group mb-3" >
												<label class="mb-1 form-label" for="wtype"><strong>Product Type</strong></label>
												<?php echo form_error('Product_type'); ?>
												<select class="default-select  form-control" name="Product_type" id="wtype" onchange="widtype()" required>
													<option value="">--Select--</option>
													<option value="1">FMCG Product</option>
													<option value="2">Ayurvadic Product</option>
													
												</select>
											</div>
											<?php 
											if($coupon)
											{
												echo '<input type="hidden" name="is_discount" value="1">';
											}else{
												echo '<div class="form-group mb-3">
												<label class="mb-1 form-label" for="wtype"><strong>Discount</strong></label>
												<select class="default-select  form-control" name="is_discount" id="wtype" required>
													<option value="">--Select--</option>
													<option value="1">Yes</option>
													<option value="0">No</option>
													
												</select>
											</div>';
											} ?>
											
											<div class="form-group mb-3">
												<label class="mb-1 form-label" for="amount"><strong>Enter Amount</strong></label> 
												<input type="number" name="mywidrowamt" id="amt_val" placeholder="Enter amount" class="form-control" required>
												
												<?php echo form_error('mywidrowamt'); ?>
												
												</div>
											
												<div class="form-group mb-3">
													<label class="mb-1 form-label" for="withdrawmtnxpass"><strong>Transaction Password</strong></label>
													<?php echo form_error('mtnxpass'); ?>
													<div class="input-group">
														<input type="password" class='form-control' id='withdrawmtnxpass' name='mtnxpass' placeholder='Enter Transaction Password' required>
														<?php //echo form_input(['class'=>'form-control','type'=>'password','id'=>'withdrawmtnxpass', 'name'=>'mtnxpass','placeholder'=>'Enter transaction Password']);?> 
														<span class="input-group-text" onclick="togglePassword('withdrawmtnxpass', this)" style="cursor: pointer;">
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
													<input type="submit" value="Request" class="btn btn-primary text-center">
												</center>
												
											</div>
										</form>
									</div>
								</div>
							</div>
                        </div>
                     </div>
                  </div>

               </div>
            </div>
         </main>
      </div>
      <?php include('ufooter.php'); ?>

<script>
	function chack_wallet() {
		const wallet_typee = $('#wallet_type').val();

        if (!wallet_typee) {
            $('#amounfield').addClass('d-none');
            return;
        }

        const words = wallet_typee.split(" ");
        const incomedetlss1 = words[0];
        const incomedetlss3 = words[2];

        $('#amounfield').removeClass('d-none');
        $('#balancemy').html(incomedetlss3);



		// Hide all sections first
		$('#add_purchase').addClass('d-none');
		$('#add_repurchase').addClass('d-none');

		// Show the relevant section based on selection
		if (wallet_typee.includes('Purchase') && !wallet_typee.includes('Re-Purchase')) {
			$('#amounfield').addClass('d-none');
			$('#add_purchase').removeClass('d-none');
		} else if (wallet_typee.includes('Re-Purchase')) {
			$('#add_repurchase').removeClass('d-none');
			$('#amounfield').addClass('d-none');
		}
	}


	function chackFormData() {
		var fmcg_purchase = parseInt($('#pp_fmcg').text());
		var fmcg_ayurvad = parseInt($('#pp_ayurvad').text());
		var fmcg_repurchase = parseInt($('#rp_fmcg').text());
		var fmcg_reayurvad = parseInt($('#rp_ayurvad').text());
		var wallet_bal = parseInt($('#balancemy').text());

		const wallet_type = $('#wallet_type').val();
		const amtt = parseFloat($('#amt_val').val());
	
		console.log(fmcg_purchase, fmcg_ayurvad, fmcg_repurchase, fmcg_reayurvad, wallet_bal);

		if (wallet_type.includes('Activation')) {
			if (wallet_bal >= amtt) {
				return true;
			} else {
				alert("Insufficient Activation Wallet Balance!");
				return false;
			}
		} else if (wallet_type.includes('Purchase')) {
			if (fmcg_purchase >= amtt || fmcg_ayurvad >= amtt) {
				return true;
			} else {
				alert("Insufficient Purchase Wallet Balance!");
				return false;
			}
		} else if (wallet_type.includes('Re-Purchase')) {
			if (fmcg_repurchase >= amtt || fmcg_reayurvad >= amtt) {
				return true;
			} else {
				alert("Insufficient Re-Purchase Wallet Balance!");
				return false;
			}
		} else {
			alert("Please select valid Wallet Type!");
			return false;
		}
	}

</script>
