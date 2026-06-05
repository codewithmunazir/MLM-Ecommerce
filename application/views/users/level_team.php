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
							<table class="table table-bordered text-center auto-index table-striped " id="example">
								<thead class="text-capitalize">
									<tr>
										<th>SN.</th>
										<th >Userid</th>
										<th >Parent ID</th>
										<th >Sponsor ID</th>
										<th >Position</th>
										<th >Joining Date</th>
										
										
									</tr>
								</thead>
								<tbody>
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
										<td><?php echo $node['parent_idd'];?></td>
										<td><?php echo $node['sponserd_id'];?></td>
										<td><?php echo  $node['actual_position'];?></td>
										<td><?php echo $node['register_date'];?></td>
										<!--<td> $-->
									<?php
										// $yt=gettopopsum($node['user_id']);
										// 	if(!empty($yt))
										// 	{
										// 		echo $yt;
										// 	}
										// 	else{
										// 		echo "0.00";
										// 	}

											?>
										<!--</td>-->  
									
										<!-- <td> L-<?php //echo $level; ?></td>  -->
									</tr>
									<?php if (!empty($node['children'])) {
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
         </main>
      </div>
      <?php include('ufooter.php'); ?>
