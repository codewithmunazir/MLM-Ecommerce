<?php include('uheader.php');?>
          <!-- ========== App Menu End ========== -->

          <!-- ==================================================== -->
          <!-- Start right Content here -->
          <!-- ==================================================== -->
          <div class="page-content">

<!-- Start Container Fluid -->
<div class="container-xxl">
<?php 
$userr_id=$userDetai->user_id;
$isnomin=is_nominee($userr_id);
if(empty($isnomin)){
                                              $nonname =" ";
                                              $nrelation=" "; 
                                             // $=" ";
                                              $gender ="";
                                             }
                                             elseif (!empty($isnomin)) {
                                                                $nonname =$isnomin->nominee_name;
                                                                $nrelation=$isnomin->nominee_relation; 
                                                                $ggender=$isnomin->gender;
                                                                $gender='<option value="'.$ggender.'">'.$ggender.'</option>';
                                                               

                                             }
?>
     <div class="row">
          <div class="col-lg-12">
               <div class="card">
               <div class="crad-header mt-2 m-auto">
                     
                         
                    <h4><?php echo $tag;?></h4>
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
                    <form action="<?php echo base_url();?>nominee" method="POST" >
                    <div class="card-body">
                         <div class="row">
                             <div class="col-lg-12 col-sm-12"><h5 class="text-danger"> NOTE : Nominee Details can update only one time</div>
                              <div class="col-lg-6">
                                   
                                        <div class="mb-3">
                                            <label class="mb-1" for="nnname"><strong>Nopminee Name <span class="text-danger"> *</span></strong></label>
                                                                                  
                                          
                                           <input type="text" name="nominee_name" class="form-control" id="nnname" placeholder="Enter Nominee Name" value="<?php echo $nonname;?>">
                                                
                                           
                                        </div>
                                  
                              </div>
                              <div class="col-lg-6">
                                   
                                        <div class="mb-3">
                                            <label class="mb-1" for="nnnamere"><strong>Nominee Relation <span class="text-danger"> *</span></strong></label>
                                          
                                                   <input type="text" name="nominee_relation" class="form-control" id="nnnamere" placeholder="Nominee Relation" value="<?php echo $nonname;?>" required>
                                           
                                        </div>
                            
                              </div>
                              <div class="col-lg-6">
                                   <div class="mb-3">
                                            <label class="mb-1" for="dob"><strong>Nominee DOB <span class="text-danger"> *</span></strong></label>
                                                                                  
                                           <input type="date" class="form-control" id="dob" required name="nominee_dob">
                                           
                                                
                                        </div>
                              </div>
                               <div class="col-lg-6">
                                   <div class="mb-3">
                                            <label class="mb-1" for="nnname"><strong>Gender <span class="text-danger"> *</span></strong></label>
                                                                                    
                                          
                                           <select class="form-select" id="gender" name="gender" required>
                                            <?php echo $gender;?>
                    <option value="" disabled selected>Select Gender</option>
                    <option value="male">Male</option>
                    <option value="female">Female</option>
                    <option value="other">Other</option>
                </select>                                           
                                           
                                        </div>
                              </div>
                            
                             
                         </div>

                    </div>
                    <div class="card-footer border-top">
                    <input type="submit"  value="submit" class="btn btn-primary">
                        
                    </div>
              
               </div>
              </form>
          </div>
     </div>


</div>
<!-- End Container Fluid -->

       <?php include('ufooter.php');?>