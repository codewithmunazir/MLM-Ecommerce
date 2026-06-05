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
							<?php if(!empty($top_up_id)) {
								$pppmsg=$top_up_id;  
								}
								else{
								$pppmsg='';  
								
								}?>
								<div id="showwmsg" data-custom="<?php echo $pppmsg;?>"></div>
							<div class="card mt-5 body-bg">
								<div class="card-header">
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
							<div class="card-body">

							<div class="personal-informations-from-item">
								
                        </div>
                     </div>
                  </div>

               </div>
            </div>
         </main>

      </div>
      
                     <script>
        document.addEventListener("click", function() {
            var dataInfo=ubase_Url+'top-up'; 
            window.location.href =dataInfo; // Redirects to the homepage
        });
        
        $(document).ready(function(){
        
            $("#exampleModalCenteredScrollable").modal('show');

            //$("#exampleModalLong").modal('show');
        });
        
</script>
      <?php include('ufooter.php'); ?>
 