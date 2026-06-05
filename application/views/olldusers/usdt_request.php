<?php include('uheader.php');?>

   <style>
        .modal-dialog {
            max-width: 500px; /* Adjust width */
        }
        .modal-body {
            text-align: center;
            font-size: 16px;
        }
    </style>
          <!-- ========== App Menu End ========== -->

          <!-- ==================================================== -->
          <!-- Start right Content here -->
          <!-- ==================================================== -->
          <div class="page-content">

<!-- Start Container Fluid -->
<div class="container-xxl">
  <?php  $myroyalty=$userDetai->royalty;
  if($myroyalty>2)
  {
    $masg_warn=1;
    $funsds_wan=' ';
    $ust_urls=base_url().'funds-request';

  }else{
   $masg_warn=0;
    $funsds_wan='style="display:none"'; 
    $ust_urls=base_url();
  }?>
   
     <div class="row" <?php  echo $funsds_wan;?>>
          <div class="col-lg-12">
               <div class="card">



                                <div> <?php // $getinrdatavalue=getInrValue();
                                ?>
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



              <div id="usdt_request" class="card-header" style="display:none;">
                          <h4 class="text-center">USDT Request</h4>
                          <div class="text-center">
                            <img src="<?php echo base_url(); ?>myadmin/upload/<?php echo !empty(get_admi()->Usdt_Qr) ? get_admi()->Usdt_Qr : 'qr.png'; ?>" alt="QR Code" height="250" width="250">
                          </div><br>
                          
                          <?php if (!empty(get_admi()->Usdt_Address)) { ?>
                            <div class="text-center mb-2">
                              <input type="text" id="upaddiff_Id" value="<?php echo get_admi()->Usdt_Address; ?>" style="display:none;">
                              <!-- <span class="p-2"><?php echo get_admi()->Usdt_Address; ?></span> -->
                               <span class="p-2 text-primary d-inline"><?php echo get_admi()->Usdt_Address; ?></span>
                               <span id="sdlhowcopy" class="text-success mt-2"></span>
                             </div>
                            <div style="text-align: center;">
                              <button onclick="copyToClipboard('upaddiff_Id', 'sdlhowcopy')" class="btn btn-info  text-center p-1">Copy USDT Address</button>
                            </div>
                            
                          <?php } ?>
                          
                        </div>

                        <div id="inr_request" class="card-header" style="display:none;">
                          <h4 class="text-center">INR Request</h4>
                          <div class="text-center">
                            <img src="<?php echo base_url(); ?>myadmin/upload/<?php echo !empty(get_admi()->InrQR) ? get_admi()->InrQR : 'qr.png'; ?>" alt="QR Code" height="250" width="250">
                          </div><br>
                          <?php if (!empty(get_admi()->Upi_id)) { ?>
                            <div class="text-center mb-2">
                              <input type="text" id="inrupi_Id" value="<?php echo get_admi()->Upi_id; ?>" style="display:none;">
                              <span class="p-2 text-primary d-inline"><?php echo get_admi()->Upi_id; ?></span>
                              <span id="inrhowcopy" class="text-success mt-2"></span>
                            </div>
                         <div style="text-align: center;">
                            <button onclick="copyToClipboard('inrupi_Id', 'inrhowcopy')" class="btn btn-info text-center p-1">
                                Copy INR Address
                            </button>
                        </div>

                            
                            
                          <?php } ?>
                          
                        </div>                                  
                        <!-- <h2 class="text-center font-weight-bold form" id="inrValue"> </h2> -->
                     <!--    <h2 class="text-center font-weight-bold" id="inrValue" style="color: #ff5733; text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);"></h2>
 -->
                        <!-- Flash Messages -->
                     


                            </div>
                            <div class="p-3">
                           <form role="form" action="<?php echo $ust_urls;?>" method="POST" enctype="multipart/form-data">
                            <input type="hidden" id="get_r_value" value="<?php echo $masg_warn;?>">
                            <div class="row">
                              <div class="col-md-12 mb-3">
                                <label class="form-label"><strong>Select Currency</strong></label>
                                <select class="form-control" id="currencyty" name="mycuren_type" required>
                                  <option value="0">--Select Currency--</option>
                                  <option value="INR">INR</option>
                                  <option value="USDT">USDT</option>
                                </select>
                                
                                 <?php echo form_error('mycuren_type'); ?>
                              </div>

                              <div class="col-md-12 mb-3">
                                <label  class="form-label"><strong>Deposit Amount (₹)</strong><span class="text-center font-weight-bold" id="inrValue" style="color: #ff5733; text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);"></span></label>
                                 <input class="form-control" type="number" id="diposiramt" name="diposiramt" placeholder="Deposit in ₹" required oninput="updateINRValue()" required>
                                 <?php echo form_error('diposiramt'); ?>
                                <!-- <span id="aedValue" class=""></span> -->
                              </div>

                              <div class="col-md-12 mb-3">
                                <label  class="form-label"><strong>Hash ID / UTR / Reference</strong></label>
                                <input class="form-control" type="text" name="hash_id" placeholder="Enter hash ID / UTR / Reference No" required>
                                 <?php echo form_error('hash_id'); ?>
                              </div>

                              <div class="col-md-12 mb-3">
                                <label  class="form-label"><strong>Upload Receipt</strong></label>
                                <input class="form-control" type="file" name="file" required>
                              </div>
                            
                              <div class="col-md-12 text-center">
                                <input class="btn btn-primary  text-center" type="submit" value="Fund Request">
                              </div>
                            
                              
                            </div>
                          </form>
                        </div>
                        </div>
                    </div>
          </div>
     </div>


</div>

   <!-- Bootstrap Modal -->
<style>
  /* Background styling */
  .modal-content {
    /* Gradient background */
    color: white; /* Text color */
    border-radius: 10px; /* Rounded corners */
    border: none; /* Remove border */
  }

  /* Modal Header */
  .modal-header {
     background: #524843;
    border-bottom: none;
    text-align: center;
  }

  .modal-title {
    font-weight: bold;
    font-size: 22px;
  }

  /* Close button */
  .close {
    color: white;
    font-size: 24px;
  }

  .close:hover {
    color: #ddd;
  }

  /* Modal Body */
  .modal-body {
    font-size: 18px;
    font-weight: bold;
    text-align: center;
  }

  /* Modal Footer */
  .modal-footer {
    border-top: none;
    justify-content: center;
  }

  .btn-secondary {
    background-color: white;
    color: black;
    font-weight: bold;
    border-radius: 5px;
  }

  .btn-secondary:hover {
    background-color: #ddd;
    color: black;
  }

  /* Modal animation effect */
  .modal.fade .modal-dialog {
    transform: translateY(-50px);
    transition: transform 0.4s ease-out;
  }

  .modal.show .modal-dialog {
    transform: translateY(0);
  }
</style>

<div class="modal fade" id="popupp_model" tabindex="-1" role="dialog" aria-labelledby="exampleModalLongTitle" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLongTitle">🚀 Request Policy 🚀</h5>
        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div class="row">
          <div class="col-sm-12">💎 Funding Available Exclusively For Diamond  And High-Ranking 💎</div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<!-- End Container Fluid -->

       <?php include('ufooter.php');?>

    <script>
      $(document).ready(function(){
        var rValue = parseInt($("#get_r_value").val());

    if (rValue == 0) {
      $("#popupp_model").modal('show');
    }
      //  $("#popupp_model").modal('show');
      });
    </script>
    <script>
  document.addEventListener("DOMContentLoaded", function () {
    var modal = document.getElementById("popupp_model");

    modal.addEventListener("hidden.bs.modal", function () {
      window.location.href = "dashboard"; // Change this to your actual dashboard URL
    });
  });
</script>

       <script>
$(document).ready(function () {
  $("#inrValue").hide();
    $("#currencyty").change(function () {
        document.getElementById('diposiramt').value = '';
        var selectedCurrency = $(this).val();
        $("#usdt_request, #inr_request").hide();
        if (selectedCurrency === "USDT") $("#usdt_request").show();
        if (selectedCurrency === "INR") $("#inr_request").show();
        if (selectedCurrency === "USDT") $("#inrValue").show();
        if (selectedCurrency === "INR") $("#inrValue").hide();
        updateINRValue()

    });
});

function copyToClipboard(inputId, messageId) {
    var copyText = document.getElementById(inputId).value;
    navigator.clipboard.writeText(copyText).then(() => {
        $("#" + messageId).html('<b>Copied!</b>');
    });
}

 function updateINRValue() {

        var currency = document.getElementById("currencyty").value;
        var depositAmount = parseFloat(document.getElementById("diposiramt").value) || 0;
        var inrRate = 90; // Example conversion rate: 1 USD = 90 INR
        var inrValueElement = document.getElementById("inrValue");

        if (currency === "INR" && depositAmount > 0) {
          // alert('inr');
          inrValueElement.innerText = "";
           
        } else if (currency === "USDT") {
          // alert('usdt');
            
            const inrEquivalent = parseFloat((depositAmount / inrRate).toFixed(2));
            // alert(inrEquivalent);

            inrValueElement.innerText = " Equivalent: $" + inrEquivalent.toFixed(2);
        }
         else if (currency === "0"){

          alert('Please First Select Currency Type !');
          // Reset the deposit input value to empty
          document.getElementById('diposiramt').value = '';

         }
    }
</script>