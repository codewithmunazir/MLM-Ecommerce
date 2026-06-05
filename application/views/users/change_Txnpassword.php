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

										<div class="personal-informations-from-item">
											<form role="form"  id="mypassform" action="<?php echo base_url();?>change-txn-password" method="POST" >
												<div class="personal-informations-from-item-inner">
													<div class="row  ">
														<div class="col-12 col-md-12 col-lg-12 ">
															<label for="exampleFormControlInput1" class="form-label">Current Tnx Password</label>
															<?php echo form_error('tnxpassword'); ?> 
															<div class="input-group">
																<input type="password" name="tnxpassword"  class="form-control" id="ccpassword" placeholder="Enter Current Password">
																 
																<span class="input-group-text" onclick="togglePassword('ccpassword', this)" style="cursor: pointer;">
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
														<div class="col-12 col-md-12  col-lg-12">
															<label for="exampleFormControlInput1" class="form-label last-name ">New Tnx Password</label>
															<?php echo form_error('tnxnew_password'); ?> 
															<div class="input-group">
																<input type="password" name="tnxnew_password"  class="form-control" id="tnxnew_password" placeholder="Enter New Password">
																<span class="input-group-text" onclick="togglePassword('tnxnew_password', this)" style="cursor: pointer;">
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
														<div class="col-12 col-md-12  col-lg-12">
															<label for="exampleFormControlInput1" class="form-label last-name ">Repeat- Tnx Password</label>
															<?php echo form_error('repeat_tnxpassword'); ?>
                                                    
															<div class="input-group">
															<input type="password" name="repeat_tnxpassword"  class="form-control" id="repeat_nypassword" placeholder="Enter Repeat Password">
															<span class="input-group-text" onclick="togglePassword('repeat_nypassword', this)" style="cursor: pointer;">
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
														
													</div>
													
												</div><br><br>
												<center>
													<input class="btn btn-primary text-center" id="submit" type="submit" value="Change Tnx Password">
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
