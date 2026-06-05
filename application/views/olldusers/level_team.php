<?php include('uheader.php');?>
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
                            <div class="card-body">
                                <h5 class="card-title anchor mb-1" id="overview">
                                   
                                </h5>
                                <p class="sub-header">
                                 Inbox 
                                </p>
                              
                                <div>
                                    <div class="py-3">
                                    <div class="table-responsive text-success">
                                    <table id="datatable-example" class="table table-centered auto-index">
                                    <thead>
    <tr>
                                          <th scope="col">S.no</th>
                        <th scope="col">UserId</th>
                        <th scope="col">Full Name</th>
                        <th scope="col">Sponsor</th>
                        <!--  <th scope="col">Deposit Date</th>-->
                      <th scope="col">Deposit Amount</th>
                        <th scope="col">Registrtion Date</th>
                        <th scope="col">Rank</th>
                        <th scope="col">level</th>
                                 
    </tr>
  </thead>
  <tbody>
           <!--  -->
             <?php 
              usort($data, function($a, $b) {
        // Compare registration dates and times
        return strtotime($b['register_date']) - strtotime($a['register_date']);
    });
  $ii=0;
      $items = [];
      foreach ($data as $row) {
          $items[$row['user_id']] = $row;
          $items[$row['user_id']]['children'] = [];
          }
          function buildSubTree(&$items, $parentId = null) {
          $branch = [];
          foreach ($items as &$item) {
              if ($item['sponserd_id'] == $parentId) {
                  $children = buildSubTree($items, $item['user_id']);
                  if ($children) {
                      $item['children'] = $children;
                  }
                  $branch[] = $item;
              }
          }
          return $branch;
      }  
// To build the entire tree:
$tree = buildSubTree($items);
// To build a specific subtree (e.g., starting from node with id = 2):
$subTree = buildSubTree($items, $userId);
        function printTree($tree, $level = 1) {
           
            //print_r($tree);
              foreach ($tree as $node) {
            $i=1;
           ?>
            <tr>
            <td></td>
            <td><?php echo $node['user_id'];?></td>
            <td><?php echo $node['fullname'];?></td>
            <td><?php echo $node['sponserd_id'];?></td>
          <!--  <td><?php// echo  "diposite date";//$myref['id'];?></td>-->
            <td> ₹
                 <?php
            $yt=gettopopsum($node['user_id']);
                            if(!empty($yt))
                            {
                                echo $yt;
                            }
                            else{
                                echo "0.00";
                            }

                            ?>
            </td> 
            <td><?php echo $node['register_date'];?></td>
             <td><?php echo  fetch_rank_by_id($node['royalty']);?></td>
            <td> L-<?php echo $level; ?></td> 
          </tr><?php
    
         // echo $level;
          //echo " ".$node['fullname'];
          //echo "<br>"; 
                  //echo str_repeat("-", $level) . $node['name'] . "\n";
                  if (!empty($node['children'])) {
                      printTree($node['children'], $level + 1);
                  }
    $i++;          }
              
          }
          
          printTree($subTree);
        ?> 
                               

  </tbody>
</table>
    </div>

                                    </div>
                                   

                                </div>
                            </div>
                        </div>

          </div>
     </div>


</div>
<!-- End Container Fluid -->

       <?php include('ufooter.php');?>
