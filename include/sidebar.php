 <?php
    include_once('include/config.php');
    $id=$_SESSION['id'];
    $query=mysqli_query($conn,"SELECT `role` FROM `admin` WHERE `id`='$id'");
    $row=mysqli_fetch_assoc($query);
    $role=$row['role'];
?>
		<div class="sidebar" data-background-color="dark">
			<div class="sidebar-logo">
				<!-- Logo Header -->
				<div class="logo-header" data-background-color="dark">

					<a href="index.html" class="logo">
						<img src="assets/img/DigiLbrary.png" alt="navbar brand" class="navbar-brand" style="width:90%;">
					</a>
					<div class="nav-toggle">
						<button class="btn btn-toggle toggle-sidebar">
							<i class="gg-menu-right"></i>
						</button>
						<button class="btn btn-toggle sidenav-toggler">
							<i class="gg-menu-left"></i>
						</button>
					</div>
					<button class="topbar-toggler more">
						<i class="gg-more-vertical-alt"></i>
					</button>

				</div>
				<!-- End Logo Header -->	
			</div>	
			<div class="sidebar-wrapper scrollbar scrollbar-inner">
				<div class="sidebar-content">
					<ul class="nav nav-secondary">
						<li class="nav-item">
							<a href="dashboard.php">
								<i class="fas fa-home"></i>
								<p>Dashboard</p>
							</a>
						</li>
						<?php
                if($role == "superadmin"){
            ?>
						<li class="nav-item">
							<a href="software_licensing.php">
								<i class="fas fa-home"></i>
								<p>Software Licensing</p>
							</a>
						</li>
						<li class="nav-item">
							<a href="member_deleted_logs.php">
								<i class="fas fa-home"></i>
								<p>Member Deleted Logs</p>
							</a>
						</li>
						<li class="nav-item">
							<a href="books_deleted_logs.php">
								<i class="fas fa-home"></i>
								<p>Books Deleted Logs</p>
							</a>
						</li>
						<li class="nav-item">
							<a href="issue_return_deleted_logs.php">
								<i class="fas fa-home"></i>
								<p>Issue/return Deleted Logs</p>
							</a>
						</li>
						 <?php
                }
            ?>
            <?php
                if($role == "subadmin"){
            ?>
						<li class="nav-item">
							<a href="changed_password.php">
								<i class="fas fa-home"></i>
								<p>Change Password</p>
							</a>
						</li>
						 <?php
                }
            ?>
            <?php
                if($role != "subadmin"){
            ?>
						<li class="nav-item">
							<a href="add_subadmin.php">
								<i class="fas fa-home"></i>
								<p>Add Subadmin</p>
							</a>
						</li>
						<li class="nav-item">
							<a href="changed_password.php">
								<i class="fas fa-home"></i>
								<p>Change Password</p>
							</a>
						</li>
						<li class="nav-item">
							<a href="member.php">
								<i class="fas fa-home"></i>
								<p>Members</p>
							</a>
						</li>
						 <?php
                }
            ?>
						<li class="nav-item">
							<a href="books.php">
								<i class="fas fa-home"></i>
								<p>Books</p>
							</a>
						</li>
						  <?php
                if($role != "subadmin"){
            ?>
						<li class="nav-item">
							<a href="search_books.php">
								<i class="fas fa-home"></i>
								<p>Search Books</p>
							</a>
						</li>
						<li class="nav-item">
							<a href="book_issue.php">
								<i class="fas fa-home"></i>
								<p>Issue</p>
							</a>
						</li>
						<li class="nav-item">
							<a href="receive_books.php">
								<i class="fas fa-home"></i>
								<p>Receive</p>
							</a>
						</li>
						<li class="nav-item">
							<a href="book_return_register.php">
								<i class="fas fa-home"></i>
								<p>Issued/Return Register</p>
							</a>
						</li>



						<li class="nav-item">
							<a href="fine_register.php">
								<i class="fas fa-home"></i>
								<p>Fine Register</p>
							</a>
						</li>
						<li class="nav-item">
							<a href="pending_books.php">
								<i class="fas fa-home"></i>
								<p>Pending Books</p>
							</a>
						</li>
						<li class="nav-item">
							<a href="group_fine.php">
								<i class="fas fa-home"></i>
								<p>Group/Fine Master</p>
							</a>
						</li>
						 <?php
                }
            ?>
            <?php
                if($role == "subadmin"){
            ?>
						<li class="nav-item">
							<a href="book_added_by_me.php">
								<i class="fas fa-home"></i>
								<p>Book Added by Me</p>
							</a>
						</li>
						 <?php
                }
            ?>
            <?php
                if($role == "admin"){
            ?>
						<li class="nav-item">
							<a href="book_added_by_user.php">
								<i class="fas fa-home"></i>
								<p>Book Added by User</p>
							</a>
						</li>
						<?php
                }
            ?>
            <?php
                if($role == "admin"){
            ?>
						<li class="nav-item">
							<a href="backup.php">
								<i class="fas fa-home"></i>
								<p>Backup</p>
							</a>
						</li>
<?php } ?>
					</ul>
				</div>
			</div>
		</div>