<?php include('uheader.php');?>
          <!-- ========== App Menu End ========== -->

          <!-- ==================================================== -->
          <!-- Start right Content here -->
          <!-- ==================================================== -->
          <div class="page-content">

<!-- Start Container Fluid -->
<div class="container-xxl">
                <div class="row">
                    <div class="col-lg-12 col-sm-12 grid-margin stretch-card m-auto"></div>
                  <div class="col-lg-6 col-sm-12 grid-margin stretch-card m-auto">
                    <div class="row">
                           
                           
                            <div class="col-xl-12 col-sm-12 mb-1" style="display: none;" id="amounfield">
                              <div class="card">
                                <div class="card-body px-4">
                                  <h4 class="fs-18 font-w600 mb-1 text-nowrap">  Balance</br><span class="text-primary"><span id="nameincome"></span></h4>
                                  
                                        <div class="d-flex align-items-end justify-content-between">
                                    <!--<span><small class="text-primary">76</small> left from target</span>-->
                                          <h4 class="mb-0 fs-32 font-w800" >₹ <span id="balancemy"></span></h4> 
                                                
                                        </div>
                                         <p id="workcondi" style="display: none;">Working wallet used 80% for Activation & 20% for withdrawal with activation deduction 5% & withdrawal deduction 10%.  </p>
                                        <p id="nonworkcondi" style="display: none;">Non-working wallet used for Activation & withdrawal with activation deduction 0% & withdrawal deduction 5%.</p>
                                        <?php $all_working_income=get_all_income_valactivation($userDetai->user_id);
                                $get_succes_woking_widh=get_width_income_success($userDetai->user_id);
                                //
                                 $get_acti_wwamt=get_mywamt_inactiva($userDetai->user_id);
              $req_amt_valid_could=$all_working_income * 0.20;  
              $get_succes_woking_w=$get_succes_woking_widh+$get_acti_wwamt;
              $twenty_percent = ($req_amt_valid_could-$get_succes_woking_w);
                                
                                $get_activation=(get_user_balance_w($userDetai->user_id)-$twenty_percent);
                                $eighty_percent = $get_activation;

                                ?>
                               <div  id="card_footer" style="display: none;">
                                 <h5 >20% Withdrawal  balance: ₹ <?php echo $twenty_percent;?></h5>
                                 
                                 <h5 >80% Activation : ₹ <?php echo $eighty_percent;?> </h5> 
                                
                                 
                              </div>
                                </div>
                                
                              </div>
                            </div>
                    </div>
            </div>
          </div>
          <div class="row mt-2">
            <div class="col-lg-6 col-sm-12 grid-margin stretch-card m-auto">
                <div class="card">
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
                  <div class="card-body">
                    <form class="forms-sample" action="<?php echo base_url();?>withdrawal-request" method="POST" onsubmit="return validateWalletSelection();">
                        <input type="hidden" id="amt_nonwithdrw" value="<?php echo get_user_balance($userDetai->user_id);?>">
                        <input type="hidden" id="amt_nonworkActi" value="<?php echo get_user_balance($userDetai->user_id);?>">
                        <input type="hidden" id="amt_workwithdrw" value="<?php echo $twenty_percent;?>">
                        <input type="hidden" id="amt_workactivation" value="<?php echo $eighty_percent?>">
                                <?php echo form_error('select_wallete_val'); ?>
                                <div class="form-group mb-3">
                                      <label class="mb-1" for="incomeuvalue"><strong>Select Wallet</strong></label>
                                      <select class="default-select form-control wide mb-3" onchange="incomewallate()" id="incomeuvalue" name="select_wallete_val">
                                                  <option value="">Select Wallet</option>
                                                   <option value="Non-working ax_tbl_nonworking <?php echo get_user_balance($userDetai->user_id);?>">Non Working Wallet </option>
                                                   <option value="Working direct_wallet <?php echo get_user_balance_w($userDetai->user_id);?>">Working Wallet </option>
                                                 </select>
                                                  
                                </div>
                              <div class="form-group mb-3">
                                 <?php echo form_error('widthrawal_type'); ?>
                                  <label class="mb-1 " for="wtype"><strong>Fund Withdrawal</strong></label>
                                 
                                  <select class="default-select form-control" name="widthrawal_type" id="wtype" onchange="widtype()">
                                      <option value="">--Select--</option>
                                      <option value="Withdrawal">Withdrawal</option>
                                      <option value="Activation">Self Activation</option>
                                  </select>
                              </div>
                                            
                              <div class="form-group mb-3" id="withh_div" style="display: none;"></div>
                              <!-- Currency Type Selection -->
                               <!-- Currency Type Selection -->
                                 <?php echo form_error('currency'); ?>
                              <div class="form-group mb-3" id="currency_div" style="display: none;">
                                  <label class="mb-1 form-label" for="currency"><strong>Select Currency</strong></label>
                                  <select class="default-select form-control" name="currency" id="currency">
                                      <!-- Options will be dynamically added here -->
                                  </select>
                              </div>


                              <div class="form-group mb-3">
                                  <label class="mb-1 form-label" for="amount"><strong>Enter Amount</strong>  <div id="displayAmount" style="margin-top: 10px; font-weight: bold; color:white;"></div></label>
                                  <input type="number" name="mywidrowamt" id="amount" placeholder="Enter amount" class="form-control" oninput="showAmount()">
                                 
                                  <?php echo form_error('mywidrowamt'); ?>
                              </div>

                             <div class="form-group mb-3">
                                        <label class="mb-1" for="withdrawmtnxpass"><strong>Transaction Password</strong></label>
                                        <?php echo form_error('mtnxpass'); ?>
                                       
                                         <div class="input-group">
                                               <?php echo form_input(['class'=>'form-control','type'=>'password','id'=>'withdrawmtnxpass', 'name'=>'mtnxpass','placeholder'=>'Enter transaction Password']);?> 
                                                <span class="input-group-text" onclick="togglePassword('withdrawmtnxpass', this)"  style="cursor: pointer;">
                                                    <i class="bi bi-eye"></i>
                                                </span>
                                               
                                            </div>
                                    </div>

                              <input type="submit" value="Request" class="btn btn-primary text-center">
                          </form>

                    

    
    </div>
    <?php
    $myroyalty = $userDetai->royalty;
?>
<script>
    const myRoyalty = <?= $myroyalty ?>;
</script>


</div>
<!-- End Container Fluid -->
<!-- Modal: Withdrawal Blocked -->
<div class="modal fade" id="popupp_modewl" tabindex="-1" role="dialog" aria-labelledby="popupp_modewlLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header text-white"  style="background: #524843;">
        <h5 class="modal-title" id="popupp_modewlLabel">Withdrawal Policy</h5>
        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
       	Withdrawal Policy: <strong>Diamond</strong>, <strong>Crown</strong>, and <strong>President</strong> fund use only for <strong>self-activation</strong>.
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-danger" data-dismiss="modal">OK</button>
      </div>
    </div>
  </div>
</div>


       <?php include('ufooter.php');?>
  <script>
  $(document).ready(function () {
    $('#popupp_modewl').on('hidden.bs.modal', function () {
        location.reload();
    });

    $('.close, .btn-danger').on('click', function () {
        $('#popupp_modewl').modal('hide'); // Hide modal
    });
});

  </script>   

<script>
    // myRoyalty passed from PHP like: const myRoyalty = <?= $userDetai->royalty ?>;
    function incomewallate() {
        const sentence = $('#incomeuvalue').val();
        if (!sentence) {
            $('#amounfield').hide();
            alert('Please select a wallet first.');
            return;
        }

        const words = sentence.split(" ");
        const incomedetlss1 = words[0];
        const incomedetlss3 = words[2];

        $('#amounfield').show();
        $('#balancemy').html(incomedetlss3);
        $('#nameincome').html(`<span>${incomedetlss1} wallet</span>`);

        if (incomedetlss1 === 'Working') {
            $('#card_footer').show();
            $('#nonworkcondi').hide();
            $('#workcondi').show();
        } else {
            $('#card_footer').hide();
            $('#nonworkcondi').show();
            $('#workcondi').hide();
        }
    }

    function widtype() {
        const selectedWallet = $('#incomeuvalue').val();
        if (!selectedWallet) {
            alert('Please select a wallet first.');
            $('#wtype').val("");
            return;
        }

        const selectValue = document.getElementById('wtype').value;
        const currencyDiv = document.getElementById("currency_div");
        const currencySelect = document.getElementById("currency");
        const wordss = selectedWallet.split(" ");
        const walletTyperrt = `${wordss[0]} ${wordss[1]}`;

        document.getElementById("withh_div").innerHTML = "";
        document.getElementById("withh_div").style.display = "none";

        if (!selectValue) {
            alert('Please select a Fund Withdrawal first.');
            $('#wtype').val("");
            return;
        }

        if (walletTyperrt === "Working direct_wallet" && selectValue === 'Withdrawal') {
            document.getElementById("withh_div").style.display = "block";
            const radioHTML = `
                <label><b>ON Withdrawal</b></label>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="working_withdr" value="0" required checked>
                    <label class="form-check-label">Bank Withdrawal</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="working_withdr" value="1" required>
                    <label class="form-check-label">Self Activation</label>
                </div>
            `;
            document.getElementById("withh_div").innerHTML = radioHTML;
        } else {
            const inputHTML = `<input class="form" type="hidden" name="working_withdr" value="0">`;
            document.getElementById("withh_div").innerHTML = inputHTML;
        }

        currencySelect.innerHTML = "";

        if (selectValue === "Withdrawal") {
            currencyDiv.style.display = "block";
            updateCurrencyOptions(['INR', 'USDT']);
        } else if (selectValue === "Activation") {
            currencyDiv.style.display = "block";
            updateCurrencyOptions(['INR']);
        } else {
            currencyDiv.style.display = "none";
        }
    }

    function updateCurrencyOptions(options) {
        const currencySelect = document.getElementById("currency");
        currencySelect.innerHTML = '';
        options.forEach(option => {
            const newOption = document.createElement('option');
            newOption.value = option;
            newOption.textContent = option;
            currencySelect.appendChild(newOption);
        });

        currencySelect.addEventListener('change', function () {
            const amountField = document.getElementById('amount');
            if (currencySelect.value === "USDT") {
                amountField.value = '';
            }
        });
    }

    function showAmount() {
        const currency = document.getElementById("currency").value;
        const depositAmount = parseFloat(document.getElementById("amount").value) || 0;
        const inrRate = 90;
        const inrValueElement = document.getElementById("displayAmount");

        if (depositAmount <= 0) {
            alert('Please enter a valid deposit amount!');
            document.getElementById('amount').value = '';
            return;
        }

        if (currency === "INR") {
            inrValueElement.innerText = `Amount: ₹ ${depositAmount.toFixed(2)}`;
        } else if (currency === "USDT") {
            const inrEquivalent = parseFloat((depositAmount / inrRate).toFixed(2));
            inrValueElement.innerText = `USDT BEP-20 : $ ${inrEquivalent.toFixed(2)}`;
        } else {
            alert('Please select a Fund Withdrawal!');
            document.getElementById('amount').value = '';
            inrValueElement.innerText = '';
        }
    }

    function validateWalletSelection() {
        const selectedWallet = document.getElementById('incomeuvalue').value;
        const selectedType = document.getElementById('wtype').value;
        const selectedCurrency = document.getElementById('currency').value;
        const main_amt = parseFloat(document.getElementById('amount').value);

        const amt_nonwithdrw = parseFloat(document.getElementById('amt_nonwithdrw').value);
        const amt_nonworkActi = parseFloat(document.getElementById('amt_nonworkActi').value);
        const amt_workwithdrw = parseFloat(document.getElementById('amt_workwithdrw').value);
        const amt_workactivation = parseFloat(document.getElementById('amt_workactivation').value);

        const partss = selectedWallet.split(' ');
        const walletTyper = `${partss[0]} ${partss[1]}`;

   var workingWithdrInput = document.querySelector('input[name="working_withdr"]:checked') || document.querySelector('input[name="working_withdr"]');
var workingWithdrValue = workingWithdrInput ? workingWithdrInput.value : null;

        // 🚫 Royalty-based withdrawal block
        if (myRoyalty > 2 && selectedType === "Withdrawal" && workingWithdrValue==0) {
             $('#popupp_modewl').modal('show');
             return false;
            // alert("Type: " + selectedType + " | Selected working_withdr value: " + workingWithdrValue);
            // alert(myRoyalty);
        }

        if (!confirm("Are you sure you want to submit this form?")) {
            return false;
        }
        if (selectedType === "Withdrawal" && workingWithdrValue == 0 && main_amt > 10000) {
            alert("Maximum withdrawal amount limit 10000.");
            return false;
        }
        else if (
            (selectedType === "Withdrawal" && workingWithdrValue == 1 && main_amt > 50000) ||
            (selectedType === "Activation" && workingWithdrValue == 0 && main_amt > 50000)
        ) {
            alert("Maximum Self activation amount limit 50000.");
            return false;
        }

        if (walletTyper === "Non-working ax_tbl_nonworking" || walletTyper === "Working direct_wallet") {
            if (selectedType === "Withdrawal" || selectedType === "Activation") {
                if (selectedCurrency === "USDT" || selectedCurrency === "INR") {
                    if (walletTyper === "Non-working ax_tbl_nonworking") {
                        if (selectedType === "Withdrawal" && main_amt > amt_nonwithdrw) {
                            alert("The withdrawal amount exceeds your balance.");
                            return false;
                        } else if (selectedType === "Activation" && main_amt > amt_nonworkActi) {
                            alert("The activation amount exceeds your balance.");
                            return false;
                        }
                    } else if (walletTyper === "Working direct_wallet") {
                        if (selectedType === "Withdrawal" && (main_amt > amt_workwithdrw || main_amt > amt_workactivation)) {
                            alert("The withdrawal amount exceeds your balance and Withdrawal limit.");
                            return false;
                        } else if (selectedType === "Activation" && main_amt > amt_workactivation) {
                            alert("The activation amount exceeds your balance.");
                            return false;
                        }
                    }
                    return true;
                } else {
                    alert("Please select a valid currency (USDT or INR).");
                    return false;
                }
            } else {
                alert("Please select a valid action type (Withdrawal or Self Activation).");
                return false;
            }
        } else {
            alert("Invalid wallet type selected. Please select a valid wallet (Non-working Wallet or Working).");
            return false;
        }
    }
</script>

