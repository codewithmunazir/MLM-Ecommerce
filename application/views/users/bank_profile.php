<?php include('uheader.php');?>
<?php include('usidebar.php');?>
<?php
    $userr_id=$userDetai->user_id;
        $getbank=is_bankAccount($userr_id);
        // print_r($getbank);
        if(empty($getbank)){
        $bank_name =" ";
        $acc_holder_name=" "; 
        $acc_no=" ";
        $ifsc =" " ;
        $usdt=" ";
        $upi="";
        $pan_no="";
        $pan_file="";
        $bank_file="";
        }
        elseif (!empty($getbank)) {
                        $bank_name =$getbank->bank_name;
                        $acc_holder_name=$getbank->acc_holder_name; 
                        $acc_no=$getbank->acc_no;
                        $ifsc = $getbank->ifsc;
                        $usdt=$getbank->usdt_add;
                        $upi=$getbank->upi;
        $pan_no=$getbank->pan_no;
        $pan_file=$getbank->pan_file;
        $bank_file=$getbank->bank_file;

        }

    ?>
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
                        <div class="card-body pt-2">
                           
							<div class="personal-informations-from-item">

                                <form role="form" action="<?php echo base_url();?>update-bank" method="POST" enctype="multipart/form-data">
                                    <div class="card-body">
                                        <div class="row">
                                           
                                            <div class="col-lg-6">
                                                
                                                        <div class="mb-3">
                                                        <label  class="form-label" for="bank_name">UPI Id.</label> <?php echo form_error('upi'); ?>
                                                        <input type="text" class="form-control" name="upi" id="bank_name" placeholder="Enter UPI id" value="<?php echo $upi;?>">
                                                        </div>
                                                
                                            </div>
                                   
                                            <div class="col-lg-6">
                                                
                                                        <div class="mb-3">
                                                        <label  class="form-label" for="bank_name">Bank Name</label> <?php echo form_error('bank_name'); ?>
                                                        <input type="text" class="form-control" name="bank_name" id="bank_name" placeholder="Enter Bank Name" value="<?php echo $bank_name;?>">
                                                        </div>
                                                
                                            </div>
                                            <div class="col-lg-6">
                                                
                                                        <div class="mb-3">
                                                            
                                                        <label class="form-label" for="acc_holder_name">Account Holder</label><?php echo form_error('acc_holder_name'); ?>
                                                        <input type="text" class="form-control" name="acc_holder_name" id="acc_holder_name" value="<?php echo $acc_holder_name; ?>" placeholder="Enter account holder name" >
                                                            
                                                        </div>
                                                
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="mb-3">
                                                <label  class="form-label" for="acc_no">Account No.</label><?php echo form_error('acc_no'); ?>
                                                <input type="text" class="form-control" id="acc_no" placeholder="Enter account " name="acc_no" value="<?php echo $acc_no;?>" >
                                                
                                                </div>
                                            </div>
                                        
                                            <div class="col-lg-6">
                                                
                                                <div class="mb-3">
                                                <label class="form-label" for="confirm_acc_no">Confirm Account.</label><?php echo form_error('confirm_acc_no'); ?>
                                                    <input type="text" class="form-control" id="confirm_acc_no" placeholder="Confirm account "  name="confirm_acc_no"  >
                                                
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="mb-3">
                                                    <label class="form-label" for="ifsc">IFSC Code</label><?php echo form_error('ifsc'); ?>
                                                    <input type="text" class="form-control" name="ifsc" placeholder="Enter Ifsc" id="ifsc" value="<?php echo $ifsc; ?>" >
                                                </div>
                                            </div>
                                        
                                            <div class="col-lg-6">
                                                
                                                        <div class="mb-3">
                                                            
                                                        <label class="form-label" for="acc_holder_name">Bank Passbook file</label>
                                                        <input type="file" class="form-control" name="bank_file" placeholder="file" required>
                                                        <?php echo form_error('bank_file', '<div class="alert alert-danger">', '</div>'); ?> 
                                                        </div>
                                                
                                            </div>

                                            <div class="col-lg-6">
                                                
                                                <div class="mb-3">
                                                    <label  class="form-label" for="bank_name">Pan / Aadhar Card No</label> <?php echo form_error('pan_no'); ?>
                                                    <input type="text" class="form-control" name="pan_no" id="bank_name" placeholder="Enter Pan No." value="<?php echo $pan_no;?>">
                                                </div>
                                                
                                            </div>

                                            <div class="col-lg-6">
                                                
                                                <div class="mb-3">
                                                    
                                                    <label class="form-label" for="acc_holder_name">Pan / Aadhar file</label>
                                                    <input type="file" class="form-control" name="pan_file"  placeholder="file" required >
                                                    <?php echo form_error('pan_file', '<div class="alert alert-danger">', '</div>'); ?>
                                                </div>
                                                
                                            </div>
                                            <div class="col-lg-6">
                                                
                                                <div class="mb-3">
                                                    <label class="form-label" for="acc_holder_name">Full Address</label>
                                                    <textarea name="details" id="detial" class="form-control" placeholder="Enter your full Address" required style="height: 130px;"></textarea>
                                                    <?php echo form_error('details', '<div class="alert alert-danger">', '</div>'); ?>
                                                </div>
                                                
                                            </div>

                                            <center>
                                                <button class="btn btn-primary text-center" id="submit" type="submit">Submit</button>
                                            </center>


                                        </div>
                                        <div class="row mt-4">
                                            <!-- <div class="col-lg-6 col-sm-12"><img src="<?php // echo base_url()?>uploads_kyc/<?php // echo $pan_file;?>" alt=""></div>
                                            <div class="col-lg-6 col-sm-12"><img src="<?php // echo base_url()?>uploads_bank/<?php // echo $bank_file;?>" alt=""></div> -->
                                            <div class="col-lg-6 col-sm-12"><a href="<?php echo base_url()?>uploads_kyc/<?php echo $pan_file;?>" target="_blank" ><img src="<?php echo base_url()?>uploads_kyc/<?php echo $pan_file;?>" alt="" height="100px" width="100px"></a></div>
                                            <div class="col-lg-6 col-sm-12"><a href="<?php echo base_url()?>uploads_bank/<?php echo $bank_file;?>" target="_blank" ><img src="<?php echo base_url()?>uploads_bank/<?php echo $bank_file;?>" alt="" height="100px" width="100px"></a></div>
                                        </div>

                                    </div>
                                    <!-- <div class="card-footer">
                                
                                    </div> -->
                                </form>
								
                            </div>
                        </div>

                        <!-- <div class="col-lg-12">
                            <div class="card">
                                <div class="card-header">
                                    <h3>Update USDT Details</h3>
                                    <div class="crad-header mt-2 m-auto">
                                            <?php if($msg=$this->session->flashdata('msg_invalid_usdt')) {
                                            $msg_class=$this->session->flashdata('msg_class');?>
                                            <div class="input-group mb-3 alert <?php echo $msg_class;?>">
                                                <?= $msg; ?>
                                            </div>
                                            <?php } if($smsg=$this->session->flashdata('msg_success_usdt')) {
                                                $smsg_class=$this->session->flashdata('msg_class');?>
                                            <div class="input-group mb-3 alert <?php echo $smsg_class;?>">
                                                <?= $smsg; ?>
                                            </div>
                                            <?php } ?>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-12 mb-2">
                                                <p class="text-danger">"Before updating the address, please ensure you fill in your correct USDT BEP-20 address."</p>
                                            </div>

                                            <div class="col-md-12 mb-2">
                                                <form role="form"  id="mypassform" action="<?php echo base_url('User/update_usdt');?>" method="POST">
                                                    <label for="usdt_add">USDT BEP20 Address </label>
                                                    <?php echo form_error('usdt_add'); ?>
                                                    <input type="text" class="form-control" name="usdt_add" placeholder="Enter USDT BEP20" id="usdt_add" value="<?php echo $usdt;?>" required >
                                                    <br>
                                                    <center>
                                                        <button class="btn btn-primary text-center" id="submit" type="submit">Update USDT BEP 20</button>
                                                    </center>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div> -->

                    </div>
               </div>
            </div>
        </main>
    </div>
      <?php include('ufooter.php'); ?>
