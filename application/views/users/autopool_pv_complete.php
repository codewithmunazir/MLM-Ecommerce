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
                            <div class="table-responsive">
                           <?php
$pv_req = [2, 4, 8, 16, 32, 0];
$poolamt = [0, 5, 10, 30, 120, 400, 1800, 10000, 60000, 500000, 4000000, 30000000];

foreach ($get_pool as $i => $mypooldtails) {
    // echo "<pre>";
    // print_r($mypooldtails);
    // Corrected variable name
    $mypoolid = $mypooldtails['pool_id'];
    $poolNumber = $mypooldtails['pool_no'];
    $pollamt = isset($poolamt[$poolNumber]) ? $poolamt[$poolNumber] : 0;

echo '<div class="mb-4 border p-3 rounded shadow-sm">
    <div class="d-flex justify-content-between align-items-center mb-2">
        <h4 class="mb-0">Pool ID: ' . $mypoolid . ' - Pool: ' . $poolNumber . '</h4>
    </div>

    <table class="table table-bordered text-center table-striped">
        <thead class="text-capitalize bg-light">
            <tr>
                <th>Sr.</th>
                <th>PV</th>
                <th>PV Req</th>
                <th>Pool Amount</th>
                <th>Total Income</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>';

foreach ($mypooldtails['pool_data'] as $key => $pv) {
    $credit = $pv['credit'];
    $debit = $pv['debit'];
    $amtt = $credit > 0 ? $credit : $debit;
    $status = $credit > 0 ? 'Complete' : 'Upgrade';
    $pvm = isset($pv_req[$key]) ? $pv_req[$key] : 0;
    $level = $pv['level'];

    $pmnn = ($pvm == 0) ? '--' : $pvm;

    if ($key <= 4) {
        echo '<tr>
            <td>' . $level . '</td>
            <td>' . $pmnn . '</td>
            <td>' . $pmnn . '</td>
            <td>₹' . number_format($pollamt) . '</td>
            <td>₹' . number_format($amtt) . '</td>
            <td>' . $status . '</td>
        </tr>';
    }
}

echo '    </tbody>
    </table>

    <div class="d-flex justify-content-center align-items-center mt-3 gap-3">
        <h4>- ₹' . number_format($amtt) . '</h4>
        <h4>' . $status . ' Pool</h4>
    </div>
</div>';
}
?>



                            </div>
                        </div>

                        


                     </div>
                  </div>

               </div>
            </div>
         </main>
      </div>
      <?php include('ufooter.php'); ?>

