<?php include('uheader.php');?>

<style>
/* Centering the row and setting margins */
.crad-body {
    text-align: center; /* Center align text */
}

.row {
    justify-content: center; /* Center the columns */
    margin: 0 auto; /* Ensure proper alignment */
}

/* Card styles */
.custom-border {
    border: 2px solid #3498db; /* Border color */
    border-radius: 10px;
    box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.1); /* Optional shadow */
    background-color: #f8f9fa; /* Light background */
}

.row-border {
    border: 4px solid #3498db; /* Border color */
    border-radius: 10px;
    box-shadow: 4px 4px 10px rgba(0, 0, 0, 0.1); /* Optional shadow */
}

/* Text styles */
.card-body small {
    color: #16a085; /* Greenish color for emphasis */
    font-weight: bold;
}

.card-title {
    color: #2c3e50; /* Dark blue for contrast */
    font-weight: bold;
}

/* Button styles */
.card-submit-btn {
    background-color: #3498db;
    border: none;
    color: white;
    transition: 0.3s ease-in-out;
}

.card-submit-btn:hover {
    background-color: #2980b9; /* Darker blue on hover */
}

</style>

  <style>
       /* Modal Background */
.modal {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.5);
    justify-content: center;
    align-items: center;
}

/* Modal Box */
.modal-content {
    background: white;
    padding: 20px;
    width: 350px;
    border-radius: 10px;
    text-align: center;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
    position: relative;
}

/* Close Button */
.close-btn {
    position: absolute;
    top: 10px;
    right: 15px;
    font-size: 20px;
    cursor: pointer;
}

    </style>
          <!-- ========== App Menu End ========== -->

          <!-- ==================================================== -->
          <!-- Start right Content here -->
          <!-- ==================================================== -->
          <div class="page-content">

<!-- Start Container Fluid -->
<div class="container-xxl">


     <div class="row">
          <div class="col-lg-12">
               <div class="card">
               <div class="crad-header mt-2 m-auto">
                    <h1>Our Package & daily Ads view Income</h1>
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
             <div>
                <p> <?php echo form_error('sponsed_id'); ?></p>
                <p> <?php echo form_error('password'); ?></p>
                <p> <?php echo form_error('roipackselect'); ?></p>
             </div>

              <div class="crad-body mt-2 m-auto  row-border">
                                        
              	<div class="row mt-3">
                    <!-- Card 1 -->
                    <div class="mb-2" style="background-color: green;">
                    	<h2>SILVER PACKAGE</h2>
                    </div>
               
                     <div class="col-12 col-md-4">
                        <div class="card custom-border">
                           <div class="card-body text-center">
                           	 <h5 class="card-title mb-2"> Package ₹999</h5>
							    <small class="d-block mb-2">Daily Ads Income 1.5%</small>
							    <h6>Till 120 days</h6>
							    <input type="hidden" name="amt" value="999">
							    <button class="btn btn-primary card-submit-btn" data-amount="999">Buy</button>
							</div>

                        </div>
                    </div>

                    <!-- Card 2 -->
                    <div class="col-12 col-md-4">
                        <div class="card custom-border">
                           <div class="card-body text-center">
                           	<h5 class="card-title mb-2"> Package ₹2499</h5>
							    <small class="d-block mb-2">Daily Ads Income 1.5%</small>
							    
							     <h6>Till 120 days</h6>
							    <input type="hidden" name="amt" value="2499">
							    <button class="btn btn-primary card-submit-btn" data-amount="2499">Buy</button>
							</div>

                        </div>
                    </div>

                    <!-- Card 3 -->
                     <div class="col-12 col-md-4">
                        <div class="card custom-border">
                           <div class="card-body text-center">
                           	  <h5 class="card-title mb-2"> Package ₹4999</h5>
							    <small class="d-block mb-2">Daily Ads Income 1.5%</small>
							  
							     <h6>Till 120 days</h6>
							    <input type="hidden" name="amt" value="4999">
							    <button class="btn btn-primary card-submit-btn" data-amount="4999">Buy</button>
							</div>

                        </div>
                    </div>

                    <!-- Card 4 -->
                   <div class="col-12 col-md-4">
                        <div class="card custom-border">
                           <div class="card-body text-center">
                           	 <h5 class="card-title mb-2"> Package ₹9999</h5>
							    <small class="d-block mb-2">Daily Ads Income 1.5%</small>
							   
							     <h6>Till 120 days</h6>
							    <input type="hidden" name="amt" value="9999">
							    <button class="btn btn-primary card-submit-btn" data-amount="9999">Buy</button>
							</div>

                        </div>
                    </div>

                    <!-- Card 5 -->
                    <div class="col-12 col-md-4">
                        <div class="card custom-border">
                           <div class="card-body text-center">
                           	 <h5 class="card-title mb-2"> Package ₹24999</h5>
							    <small class="d-block mb-2">Daily Ads Income 1.5%</small>
							   
							     <h6>Till 120 days</h6>
							    <input type="hidden" name="amt" value="24999">
							    <button class="btn btn-primary card-submit-btn" data-amount="24999">Buy</button>
							</div>

                        </div>
                    </div>

                </div>
          </div>

          <div class="crad-body mt-2 row-border">
                                        
              	<div class="row mt-3">
                    <!-- Card 1 -->
                    <div class="mb-2" style="background-color: green;">
                    	<h2>GOLD PACKAGE</h2>
                    </div>
               
                     <div class="col-12 col-md-6">
                        <div class="card custom-border">
                           <div class="card-body text-center">
                           	<h5 class="card-title mb-2"> Package ₹49999</h5>
							    <small class="d-block mb-2">Daily Ads Income 1.5%</small>
							    
							     <h6>Till 130 days</h6>
							    <input type="hidden" name="amt" value="49999">
							    <button class="btn btn-primary card-submit-btn" data-amount="49999">Buy</button>
							</div>

                        </div>
                    </div>

                    <!-- Card 2 -->
                    <div class="col-12 col-md-6">
                        <div class="card custom-border">
                           <div class="card-body text-center">
                           	 <h5 class="card-title mb-2"> Package ₹99999</h5>
							    <small class="d-block mb-2">Daily Ads Income 1.5%</small>
							   <h6>Till 130 days</h6>
							    <input type="hidden" name="amt" value="99999">
							    <button class="btn btn-primary card-submit-btn" data-amount="99999">Buy</button>
							</div>

                        </div>
                    </div>
                </div>
          </div>

          <div class="crad-body mt-2 row-border">
                                        
              	<div class="row mt-3">
                    <!-- Card 1 -->
                    <div class="mb-2" style="background-color: green;">
                    	<h2>DIAMOND PACKAGE</h2>
                    </div>
               
                     <div class="col-12 col-md-6">
                        <div class="card custom-border">
                           <div class="card-body text-center">
                           	    <h5 class="card-title mb-2"> Package ₹249999</h5>
							    <small class="d-block mb-2">Daily Ads Income 1.5%</small>
							
							       <h6>Till 140 days</h6>
							    <input type="hidden" name="amt" value="249999">
							    <button class="btn btn-primary card-submit-btn" data-amount="249999">Buy</button>
							</div>

                        </div>
                    </div>

                    <!-- Card 2 -->
                    <div class="col-12 col-md-6">
                        <div class="card custom-border">
                           <div class="card-body text-center">
                           	   <h5 class="card-title mb-2"> Package ₹499999</h5>
							    <small class="d-block mb-2">Daily Ads Income 1.5%</small>
							 
							       <h6>Till 140 days</h6>
							    <input type="hidden" name="amt" value="499999">
							    <button class="btn btn-primary card-submit-btn" data-amount="499999">Buy</button>
							</div>

                        </div>
                    </div>
                </div>
          </div>
     </div>


</div>

<!-- Modal -->
<div class="modal" id="customModal">
    <div class="modal-content">
        <span class="close-btn" onclick="closeModal()">&times;</span>
        <h4 class="modal-title text-black" id="transactionModalLabel">Activation</h4>
        <form id="submitForm" action="<?php echo base_url();?>top-up" method="POST"  onsubmit="return confirmSubmit();">
            
            
            <div class="form-group mb-3">
                <label class="form-label text-black">Activation Balance</label> 
                <input type="text" name="myamount" class="form-control" value="<?php  echo getfunds($userDetai->user_id); ?>" readonly>
            </div>
            <div class="form-group mb-3">
                <label class="form-label text-black" for="submitAmount">Pack Amt</label>
                <input type="text" class="form-control" name="roipackselect" id="submitAmount" value="" readonly>
            </div>
            <div class="form-group mb-3">
                <label class="form-label text-black" for="userid">User ID</label> <span id="alertmsg" class="ml-2"></span>
                <input class="form-control" type="text"  placeholder="User ID" name="sponsed_id"  id="sponsed_id" onchange="return getsponserdId();" required> 
               
            </div>
            <div class="form-group mb-3">
                <label for="transactionPassword" class="form-label text-black">Enter Transaction Password</label>
                <input type="password" class="form-control" name="tnxpass" id="transactionPassword" required>
            </div>
            <div class="text-center">
                <button type="button" class="btn btn-primary" id="confirmTransaction">Confirm</button>
            </div>
        </form>
    </div>
</div>



<!-- End Container Fluid -->

<?php include('ufooter.php');?>

    <script>

        function closeModal() {
            document.getElementById("customModal").style.display = "none";
        }
    </script>


<script type="text/javascript">
  document.addEventListener("DOMContentLoaded", function() {
    const correctPassword = "<?php echo $userDetai->txn_password; ?>";  // Get password from PHP

    $('.card-submit-btn').on('click', function() {
      const amount = $(this).data('amount');
      $('#submitAmount').val(amount);  // Set the hidden input value for amount
      document.getElementById("customModal").style.display = "flex";
    });

    $('#confirmTransaction').on('click', function() {
      const password = $('#transactionPassword').val().trim();
      const activationBalance = parseFloat($('input[name="myamount"]').val());
      const packAmount = parseFloat($('#submitAmount').val());
      const userID = $('#sponsed_id').val().trim();

      if (!userID) {
        alert('User ID is required!');
        return;
      }
      
      if (!packAmount) {
        alert('Pack amount is required!');
        return;
      }
      
      if (!password) {
        alert('Transaction password is required!');
        return;
      }

      if (activationBalance < packAmount) {
        alert('Low Balance!');
        return;
      }
      
      if (password === correctPassword) {
        $('#customModal').hide();
        $('#submitForm').submit();
      } else {
        alert('Incorrect password!');
      }
    });
  });
</script>

<script>
  function confirmSubmit() {
    return confirm("Are you sure you want to proceed with activation?");
  }
</script>
