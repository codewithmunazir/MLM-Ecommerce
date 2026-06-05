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
                  <?php  
                        $lasttooppp=top_Date_get($userDetai->user_id);
                        if(!empty($lasttooppp))
                        {
                            $ii=1;
                            $poolno=$lasttooppp->pool_no;
                            $idno=$lasttooppp->id;
                            $nummber=get_topup_row_count($idno, $poolno);
}else{
                            $ii=0;
                            $nummber=0;
                            $poolno=1;
                        }
//echo $nummber;
$pool_userval = [0, 2, 6, 14, 30, 62];

if ($numberrecieve <= 5) {
    $get_lopvele = $numberrecieve;
} else {
    $get_lopvele = (($numberrecieve - 1) % 5) + 1;
}


$actuacust=$pool_userval[$get_lopvele];
$gant=$nummber-$actuacust;
if($gant>0)
{

}




?>

                        <div class="card-body pt-2">
                            <!-- <h4>Autopool Status</h4>
                            <h4>pool number<?php //echo $poolnumber;?></h4>
                            <h4>Recieve <?php// echo $numberrecieve;?></h4> -->
							<div class="table-responsive">
							<table class="table table-bordered text-center table-striped ">
								<thead class="text-capitalize">
                                 <tr>
                                    
                                    <th>Team</th>
                                    <th>Team Req</th>
                                    <th>Pool Amount</th>
                                    <th>Total Income</th>
                                    <th>Status</th>
                                 </tr>
                              </thead>
                              <tbody>
                                <?php
                                $nnn =abs($nummber-$actuacust);

                                if($nnn>60)
                                {
                                    $mycoustom=$nnn-60;
                                }else{
                                    $mycoustom=$nnn;
                                }
$first_zero_replaced = false; 
                                                $i = 1;
                                                $pool_number = 1;  // Start pool headings from 2, per your example

                                                foreach ($get_team_table as $tvalue) {
                                                    $s = $i++;

                                                    // Default team value
                                                    $team = 0;

                                                    // Determine cycling value: 2, 4, 8, 16, 32, then repeat
                                                    $position = (($s - 1) % 5) + 1;
                                                    $cycle_value = pow(2, $position);

                                                    if ($numberrecieve >= $s) {
                                                        $team = $cycle_value;
                                                        $stmystatus='<td class="text-green">Complete</td>';
                                                    } else {
                                                       // $team = 0;
                                                        $stmystatus='<td class="text-yellow">---</td>';
                                                
                                                        if (!$first_zero_replaced) {
                                                                $team = $mycoustom;
                                                                $first_zero_replaced = true; // set flag so it won't replace again
                                                            } else {
                                                                $team = 0;
                                                            }
                                                    }
                                                ?>
                                                    <tr>
                                                      
                                                        <td><?= $team; ?></td>
                                                        <td><?= $tvalue['required_team']; ?></td>
                                                        <td><?= $tvalue['amt']; ?></td>
                                                        <td><?= $tvalue['tt_income']; ?></td>
                                                        <?php echo $stmystatus;?>
                                                        
                                                    </tr>
                                                <?php
                                                    // Insert pool heading every 5 rows
                                                    if ($s % 5 == 0) {
                                                ?>
                                                    <tr>
                                                        <td colspan="6"><h1><ul>Pool <?= $pool_number; ?><ul></h1></td>
                                                    </tr>
                                                <?php
                                                        $pool_number++;
                                                    }
                                                }
                                                ?>

                                
                              </tbody>
							</table>
							</div>
                        </div>

                        


                     </div>
                  </div>

               </div>
            </div>
         </main>
      </div>
      <?php include('ufooter.php'); ?>

