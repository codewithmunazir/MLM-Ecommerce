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

						<div class="row mt-2">
							<div class="col-lg-6 col-sm-12 grid-margin stretch-card m-auto">
								<div class="card body-bg">
									<div class="card-header">
										<h5 class="card-title text-center">Withdrawal </h5>
									</div>
									<div class="card-body px-4">
										<h4 class="fs-18 font-w600 mb-1 text-nowrap">Balance</h4>
										<h5><span class="text-primary"><span id="nameincome"></span> </span></h5>
										<div class="d-flex align-items-end justify-content-between">
											<!--<span><small class="text-primary">76</small> left from target</span>-->
											<h4 class="mb-0 fs-32 font-w800" >$ <span id="balancemy"></span> <?php  echo get_user_balance($userDetai->user_id);?></h4>
										</div>
									</div>
								
								

						<div class="crad-header mt-2 m-auto">
							<?php if($msg=$this->session->flashdata('msg_invalidw')) {
							$msg_class=$this->session->flashdata('msg_class');?>
							<div class="input-group mb-3 alert <?php echo $msg_class;?>">
							<?= $msg; ?>
							</div>
							<?php } if($smsg=$this->session->flashdata('msg_successw')) {
							$smsg_class=$this->session->flashdata('msg_class');?>
							<div class="input-group mb-3 alert <?php echo $smsg_class;?>">
							<?= $smsg; ?>
							</div>
							<?php } ?>
						</div>
							
                        <div class="card-body pt-2">
							
							<form class="forms-sample" action="<?php echo base_url();?>withdrawal-request"  method="POST">
								<?php //echo form_error('select_wallete_val'); ?>
								<!-- 00 -->
								<div class="form-group mb-3" >
									<label class="mb-1 form-label" for="wtype"><strong>Fund Withdrawl</strong></label>
									<?php echo form_error('widthrawal_type'); ?>
									<select class="default-select  form-control" name="widthrawal_type" id="wtype" onchange="widtype()">
										<option value="">--Select--</option>
										<option value="Widthrawal">Withdrawal</option>
										<option value="Activation">Self Activation</option>
									</select>
								</div>
								<!-- <div class="form-group mb-3" id="currency_ty" style="display:none;">  -->
								
								
								<div class="form-group mb-3">
									<label class="mb-1 form-label" for="amount"><strong>Enter Amount</strong></label> 
									<input type="number" name="mywidrowamt" placeholder="Enter amount" class="form-control" >
									
									<?php echo form_error('mywidrowamt'); ?>
									
									</div>
								
								<div class="form-group mb-3">
									<label class="mb-1 form-label" for="withdrawmtnxpass"><strong>Transaction Password</strong></label>
									<?php echo form_error('mtnxpass'); ?>
									<div class="input-group">
										<input type="password" class='form-control' id='withdrawmtnxpass' name='mtnxpass' placeholder='Enter transaction Password'>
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
