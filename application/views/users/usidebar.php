<div class="adminuiux-wrap">
         <div class="adminuiux-sidebar shadow-sm">
            <div class="adminuiux-sidebar-inner">
               	<ul class="nav flex-column menu-active-line mt-3">
					<li class="nav-item">
						<a href="<?php echo base_url(); ?>dashboard" class="nav-link">
							<i class="menu-icon bi bi-speedometer2"></i> <span class="menu-name">Dashboard</span>
						</a>
					</li>

					<li class="nav-item dropdown">
						<a href="javascript:void(0)" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
							<i class="menu-icon bi bi-person-badge"></i> <span class="menu-name">Profile</span>
						</a>
						<ul class="dropdown-menu">
							<li><a href="<?php echo base_url(); ?>profile" class="dropdown-item"><i class="menu-icon bi bi-person-circle"></i> Profile</a></li>
							<li><a href="<?php echo base_url(); ?>change-password" class="dropdown-item"><i class="menu-icon bi bi-key-fill"></i> Change Password</a></li>
							<li><a href="<?php echo base_url(); ?>change-txn-password" class="dropdown-item"><i class="menu-icon bi bi-shield-lock-fill"></i> Change Transaction Password</a></li>
							<li><a href="<?php echo base_url(); ?>update-bank" class="dropdown-item"><i class="menu-icon bi bi-bank2"></i> Update KYC & Bank Details</a></li>
						</ul>
					</li>


					<li class="nav-item dropdown">
						<a href="javascript:void(0)" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
							<i class="menu-icon bi bi-people-fill"></i> <span class="menu-name">My Team</span>
						</a>
						<ul class="dropdown-menu">
							<li><a href="<?php echo base_url(); ?>myrefrral" class="dropdown-item"><i class="menu-icon bi bi-person-plus"></i> Direct</a></li>
							<li><a href="<?php echo base_url(); ?>binary-tree" class="dropdown-item"><i class="menu-icon bi bi-diagram-3"></i> Binary Team</a></li>
							<li><a href="<?php echo base_url(); ?>my-team" class="dropdown-item"><i class="menu-icon bi bi-diagram-3"></i>Our Team</a></li>
						</ul>
					</li>

					<li class="nav-item dropdown">
						<a href="javascript:void(0)" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
							<i class="menu-icon bi bi-cash-stack"></i> <span class="menu-name">Activation</span>
						</a>
						<ul class="dropdown-menu">
							<li><a href="<?php echo base_url(); ?>top-up" class="dropdown-item"><i class="menu-icon bi bi-credit-card-2-front"></i> Top-Up</a></li>
							<li><a href="<?php echo base_url(); ?>top-up-history" class="dropdown-item"><i class="menu-icon bi bi-clock-history"></i> Top-Up History</a></li>
						</ul>
					</li>

					<li class="nav-item dropdown">
						<a href="javascript:void(0)" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
							<i class="menu-icon bi bi-wallet"></i> <span class="menu-name">Fund</span>
						</a>
						<ul class="dropdown-menu">
							<li><a href="<?php echo base_url(); ?>funds-request" class="dropdown-item"><i class="menu-icon bi bi-box-arrow-in-down"></i> Fund Request</a></li>
							<li><a href="<?php echo base_url(); ?>fund_transfer_active" class="dropdown-item"><i class="menu-icon bi bi-arrow-left-right"></i> Fund Transfer</a></li>
							<li><a href="<?php echo base_url(); ?>fund-transfer-history" class="dropdown-item"><i class="menu-icon bi bi-clock-history"></i> Fund Transfer History</a></li>
							<li><a href="<?php echo base_url(); ?>fund-request-history" class="dropdown-item"><i class="menu-icon bi bi-clock-history"></i> Fund Request History</a></li>
						</ul>
					</li>

					<li class="nav-item dropdown">
						<a href="javascript:void(0)" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
							<i class="menu-icon bi bi-wallet"></i> <span class="menu-name">Purchase</span>
						</a>
						<ul class="dropdown-menu">
							<li><a href="<?php echo base_url(); ?>purchase-request" class="dropdown-item"><i class="menu-icon bi bi-box-arrow-in-down"></i> Purchase Request</a></li>
							<li><a href="<?php echo base_url(); ?>purchase-request-history" class="dropdown-item"><i class="menu-icon bi bi-clock-history"></i> Purchase Request History</a></li>
							<li><a href="<?php echo base_url(); ?>purchase-history" class="dropdown-item"><i class="menu-icon bi bi-clock-history"></i> Purchase History</a></li>
						</ul>
					</li>

					<li class="nav-item dropdown">
						<a href="javascript:void(0)" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
							<i class="menu-icon bi bi-bar-chart-line-fill"></i> <span class="menu-name">Income</span>
						</a>
						<ul class="dropdown-menu">
							<li><a href="<?php echo base_url(); ?>shopping-income" class="dropdown-item"><i class="menu-icon bi bi-bag-check"></i> Shopping Income</a></li>
							<li><a href="<?php echo base_url(); ?>advertisement-income" class="dropdown-item"><i class="menu-icon bi bi-megaphone"></i> Advertisement Income</a></li>
							<li><a href="<?php echo base_url(); ?>binary-income" class="dropdown-item"><i class="menu-icon bi bi-diagram-3-fill"></i> Binary Income</a></li>
							<li><a href="<?php echo base_url(); ?>re-purchase-income-adver" class="dropdown-item"><i class="menu-icon bi bi-cart-check"></i> Re-Purchase Income (Advert..)</a></li>
							<li><a href="<?php echo base_url(); ?>re-purchase-income-binary" class="dropdown-item"><i class="menu-icon bi bi-cart-check"></i> Re-Purchase Income (binary)</a></li>
							<li><a href="<?php echo base_url(); ?>autopool-income" class="dropdown-item"><i class="menu-icon bi bi-infinity"></i> Autopool Income</a></li>
							<li><a href="<?php echo base_url(); ?>royalty-income" class="dropdown-item"><i class="menu-icon bi bi-award"></i> Royalty Income</a></li>
							<li><a href="<?php echo base_url(); ?>award-rewards" class="dropdown-item"><i class="menu-icon bi bi-gift"></i> Award & Rewards</a></li>
							<li><a href="<?php echo base_url(); ?>re-topup-point" class="dropdown-item"><i class="menu-icon bi bi-gift"></i> Re-topup Point</a></li>
						</ul>
					</li>

						<li class="nav-item dropdown">
						<a href="javascript:void(0)" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
							<i class="menu-icon bi bi-wallet"></i> <span class="menu-name">Wallet Statements</span>
						</a>
						<ul class="dropdown-menu">
							<li><a href="<?php echo base_url(); ?>non-working-statement" class="dropdown-item"><i class="menu-icon bi bi-clock-history"></i> Non-Working</a></li>
							<li><a href="<?php echo base_url(); ?>binary-statement" class="dropdown-item"><i class="menu-icon bi bi-clock-history"></i> Binary Re-Purchase</a></li>
							<li><a href="<?php echo base_url(); ?>add-statement" class="dropdown-item"><i class="menu-icon bi bi-clock-history"></i> Advertisement Re-Purchase</a></li>
							<li><a href="<?php echo base_url(); ?>activation-statment" class="dropdown-item"><i class="menu-icon bi bi-clock-history"></i> Activation</a></li>
						</ul>
					</li>

					<li class="nav-item">
						<a href="<?php echo base_url(); ?>pool-status" class="nav-link">
							<i class="menu-icon bi bi-infinity"></i> <span class="menu-name">Autopool Status</span>
						</a>
					</li>


					<li class="nav-item dropdown">
						<a href="javascript:void(0)" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
							<i class="menu-icon bi bi-bank"></i> <span class="menu-name">Withdrawal</span>
						</a>
						<ul class="dropdown-menu">
							<li><a href="<?php echo base_url(); ?>withdrawal" class="dropdown-item"><i class="menu-icon bi bi-cash"></i> Withdrawal Request</a></li>
							<li><a href="<?php echo base_url(); ?>widthrawal-history" class="dropdown-item"><i class="menu-icon bi bi-clock-history"></i> Withdrawal History</a></li>
						</ul>
					</li>

					<li class="nav-item dropdown">
						<a href="javascript:void(0)" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
							<i class="menu-icon bi bi-life-preserver"></i> <span class="menu-name">Support</span>
						</a>
						<ul class="dropdown-menu">
							<li><a href="<?php echo base_url(); ?>support-inbox" class="dropdown-item"><i class="menu-icon bi bi-inbox"></i> Inbox</a></li>
							<li><a href="<?php echo base_url(); ?>support-outbox" class="dropdown-item"><i class="menu-icon bi bi-send"></i> Outbox</a></li>
							<li><a href="<?php echo base_url(); ?>support-email" class="dropdown-item"><i class="menu-icon bi bi-envelope-plus"></i> Write Email</a></li>
						</ul>
					</li>
				</ul>

            </div>
         </div>
