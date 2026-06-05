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
                            <div class="d-flex justify-content-between align-items-center mb-2">
	                            <h3><?php echo $tag;?></h3>
                                <a href="<?php echo base_url('completed-autopool'); ?>" class="btn btn-primary">Complete History</a>

                            </div>
						</div>
                        <div class="card-body pt-2">
                            <div class="table-responsive">
                          <?php

$repeatTimes = [];
$teams = [];

foreach ($get_pool as $mypooldtails) {
    $pool_no = $mypooldtails['pool_no'];

    if (!isset($repeatTimes[$pool_no])) {
        $repeatTimes[$pool_no] = 1;
    } else {
        $repeatTimes[$pool_no]++;
    }

    $table_no = $repeatTimes[$pool_no]; // This is the table number for this pool
    $getvalue = get_value_pooldetials($mypooldtails['id'], $pool_no);

    // Assign to $teams array with pool ID included
    $teams[$pool_no][$table_no] = [
        'pool_id' => $mypooldtails['id'],
        'values' => $getvalue
    ];
}

$pv_req = [2, 4, 8, 16, 32];
$poolamt = [5, 10, 30, 120, 400, 1800, 10000, 60000, 500000, 4000000, 30000000];

foreach ($repeatTimes as $poolNumber => $repeat) {
    $index = $poolNumber - 1;
    if (!isset($poolamt[$index])) continue;

    $amt = $poolamt[$index];
    $pv_value = isset($poolPvValues[$poolNumber]) ? $poolPvValues[$poolNumber] : 0;

    for ($i = 1; $i <= $repeat; $i++) {
        $tableData = isset($teams[$poolNumber][$i]) ? $teams[$poolNumber][$i] : ['pool_id' => '', 'values' => []];
        $mypooid = $tableData['pool_id'];
        $customPVs = $tableData['values'];

        echo '
        <div class="mb-4 border p-3 rounded shadow-sm">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h4 class="mb-0">Pool ' . $poolNumber . ' - Table ' . $i . ' - Pool ID: ' . $mypooid . '</h4>
            </div>
            <table class="table table-bordered text-center table-striped">
                <thead class="text-capitalize bg-light">
                    <tr>
                        <th>PV</th>
                        <th>PV Req</th>
                        <th>Pool Amount</th>
                        <th>Total Income</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>';

        foreach ($pv_req as $key => $pv) {
            $pv_display = isset($customPVs[$key]) ? $customPVs[$key] : 0;
            $totalIncome = $pv * $amt;
            $stry = ($pv_display >= $pv) ? 'complete' : '--';

            echo '
                    <tr>
                        <td>' . $pv_display . '</td>
                        <td>' . $pv . '</td>
                        <td>₹' . number_format($amt) . '</td>
                        <td>₹' . number_format($totalIncome) . '</td>
                        <td>' . $stry . '</td>
                    </tr>';
        }

        echo '
                </tbody>
            </table>
        </div>';
    }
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

