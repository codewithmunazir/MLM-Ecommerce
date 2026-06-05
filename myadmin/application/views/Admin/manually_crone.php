<?php include('admin_header.php');?> 

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0 text-dark">Cron</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="">Manully </a></li>
            <li class="breadcrumb-item active">Run</li>
          </ol>
        </div>
      </div>
    </div>
  </div>

  <!-- Main content -->
  <section class="content">
    <div class="container-fluid">
    
        <div class="row">
            <div class="col-lg-12 col-sm-12">
                   <h3 class="mb-4">Manully Cron Button</h3>
            </div>

            <div class="col-lg-4 col-sm-6">
                <div class="info-box mb-3">
                    <div class="info-box-content">
                        <button class="btn btn-primary w-100" id="dadvitiesment_income">Send Manually Advertisement Income</button>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-sm-6">
                <div class="info-box mb-3">
                    <div class="info-box-content">
                        <button class="btn btn-primary w-100" id="binary_income">Send Manually Binary Income </button>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-sm-6">
                <div class="info-box mb-3">
                    <div class="info-box-content">
                        <button class="btn btn-primary w-100" id="send_Advertisement_Re-Purchase_income">Send Manually Advertisement Re-Purchase Income</button>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-sm-6">
                <div class="info-box mb-3">
                    <div class="info-box-content">
                        <button class="btn btn-primary w-100" id="re_purchase_binary">Send Manually Re-Purchase Binary P.V. Income</button>
                    </div>
                </div>
            </div>
              <div class="col-lg-4 col-sm-6">
                <div class="info-box mb-3">
                    <div class="info-box-content">
                        <button class="btn btn-primary w-100" id="autopool_roi">Send Manually Autopool Income</button>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-sm-6">
                <div class="info-box mb-3">
                    <div class="info-box-content">
                        <button class="btn btn-primary w-100" id="royalty_incomme">Send Manually Royalty Income </button>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-sm-6">
                <div class="info-box mb-3">
                    <div class="info-box-content">
                        <button class="btn btn-primary w-100" id="send_award_reward">Send Manually Award & Rewards</button>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-sm-6">
                <div class="info-box mb-3">
                    <div class="info-box-content">
                        <button class="btn btn-primary w-100" id="send_retopupincome">Send Re-Topup </button>
                    </div>
                </div>
            </div>

            
    
        </div>

      </div>
    </div>
  </section>
</div>

<footer class="main-footer">
  <strong>Copyright &copy; 2024 <a href="">Me</a>.</strong>
  All rights reserved.
</footer>
</div>

<!-- REQUIRED SCRIPTS -->
<script src="<?php echo base_url();?>Assets_s/plugins/jquery/jquery.min.js"></script>
<script src="<?php echo base_url();?>Assets_s/plugins/base_urll.js"></script>
<script src="<?php echo base_url();?>Assets_s/plugins/admin_custom.js"></script>
<script src="<?php echo base_url();?>Assets_s/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="<?php echo base_url();?>Assets_s/plugins/datatables/jquery.dataTables.min.js"></script>
<script src="<?php echo base_url();?>Assets_s/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="<?php echo base_url();?>Assets_s/plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
<script src="<?php echo base_url();?>Assets_s/plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
<script src="<?php echo base_url();?>Assets_s/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>
<script src="<?php echo base_url();?>Assets_s/dist/js/adminlte.js"></script>
<script type="text/javascript">
    
$(document).ready(function() {
    $('#dadvitiesment_income').on('click', function() {
        if (confirm("Are you sure you want to Advertisement Income?")) {
            $.ajax({
                url: main_base_Urll + 'home/create_advertisement_income',
                type: 'POST',
                success: function() {
                    alert('Action executed successfully! Advertisement Income.');
                    location.reload(true);
                },
                error: function() {
                    alert('An error occurred while executing the action.');
                }
            });
        } else {
            alert('Action cancelled.');
        }
    });
});

$(document).ready(function() {
    $('#binary_income').on('click', function() {
        if (confirm("Are you sure you want to Daily Binary Income?")) {
            $.ajax({
                url: main_base_Urll + 'home/pv_matching',
                type: 'POST',
                success: function() {
                    alert('Action executed successfully! Binary Income.');
                    location.reload(true);
                },
                error: function() {
                    alert('An error occurred while executing the action.');
                }
            });
        } else {
            alert('Action cancelled.');
        }
    });
});

$(document).ready(function() {
    $('#send_Advertisement_Re-Purchase_income').on('click', function() {
        if (confirm("Are you sure you want to Advertisement Re-Purchase Income ?")) {
            $.ajax({
                url: main_base_Urll + 'home/advertisement_re_Purchase_Income',
                type: 'POST',
                success: function() {
                    alert('Action executed successfully! Advertisement Re-Purchase Income.');
                    location.reload(true);
                },
                error: function() {
                    alert('An error occurred while executing the action.');
                }
            });
        } else {
            alert('Action cancelled.');
        }
    });
});

$(document).ready(function() {
    $('#re_purchase_binary').on('click', function() {
        if (confirm("Are you sure you want to Re-Purchase Binary P.V. Income?")) {
            $.ajax({
                url: main_base_Urll + 'home/rpv_matching',
                type: 'POST',
                success: function() {
                    alert('Action executed successfully! Re-Purchase Binary P.V. Income.');
                    location.reload(true);
                },
                error: function() {
                    alert('An error occurred while executing the action.');
                }
            });
        } else {
            alert('Action cancelled.');
        }
    });
});

$(document).ready(function() {
    $('#autopool_roi').on('click', function() {
        if (confirm("Are you sure you want to Autopool Income?")) {
            $.ajax({
                url: main_base_Urll + 'home/process_pooll',
                type: 'POST',
                success: function() {
                    alert('Action executed successfully! Autopool Income.');
                    location.reload(true);
                },
                error: function() {
                    alert('An error occurred while executing the action.');
                }
            });
        } else {
            alert('Action cancelled.');
        }
    });
});
$(document).ready(function() {
    $('#royalty_incomme').on('click', function() {
        if (confirm("Are you sure you want to Royalty Income?")) {
            $.ajax({
                url: main_base_Urll + 'home/generate_royal_income',
                type: 'POST',
                success: function() {
                    alert('Action executed successfully! Royalty Income.');
                    location.reload(true);
                },
                error: function() {
                    alert('An error occurred while executing the action.');
                }
            });
        } else {
            alert('Action cancelled.');
        }
    });
});


$(document).ready(function() {
    $('#send_award_reward').on('click', function() {
        if (confirm("Are you sure you want to Award & Rewards?")) {
            $.ajax({
                url: main_base_Urll + 'home/craete_award_rewards',
                type: 'POST',
                success: function() {
                    alert('Action executed successfully! Award & Rewards.');
                    location.reload(true);
                },
                error: function() {
                    alert('An error occurred while executing the action.');
                }
            });
        } else {
            alert('Action cancelled.');
        }
    });
});
$(document).ready(function() {
    $('#send_retopupincome').on('click', function() {
        if (confirm("Are you sure you want to re-topup income?")) {
            $.ajax({
                url: main_base_Urll + 'home/seprate_valuerpv',
                type: 'POST',
                success: function() {
                    alert('Action executed successfully! re-topup income.');
                    location.reload(true);
                },
                error: function() {
                    alert('An error occurred while executing the action.');
                }
            });
        } else {
            alert('Action cancelled.');
        }
    });
});

</script>

</body>
</html>
