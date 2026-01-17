 <?php
    include_once('include/config.php');
    $id=$_SESSION['id'];
    $query=mysqli_query($conn,"SELECT `role` FROM `admin` WHERE `id`='$id'");
    $row=mysqli_fetch_assoc($query);
    $role=$row['role'];
?>
<nav id="sidebar">
       <div class="sidebar-brand-text">
    <a href="#" style="color: white; font-weight: 600; font-size: 20px; padding-left: 20px; text-decoration: none; user-select: none;">
      DiGi-Library <small style="font-weight: normal; font-size: 12px; display: block;margin-left:32px;">by IDS PVT LTD</small>
    </a>
  </div>
      <ul class="nav flex-column">
         <li class="nav-item">
                <a class="nav-link" href="dashboard.php">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <?php
                if($role == "superadmin"){
            ?>
            <li class="nav-item">
                <a class="nav-link" href="software_licensing.php">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Software Licensing</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="member_deleted_logs.php">
                    <i class="fas fa-fw fa-user-times"></i>
                    <span>Member Deleted Logs</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="books_deleted_logs.php">
                    <i class="fas fa-fw fa-book-dead"></i>
                    <span>Books Deleted Logs</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="issue_return_deleted_logs.php">
                    <i class="fas fa-fw fa-exchange-alt"></i>
                    <span>Issue/return Deleted Logs</span>
                </a>
            </li>
            <!-- <li class="nav-item">
                <a class="nav-link" href="client_name.php">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Client Name</span>
                </a>
            </li> -->
            <?php
                }
            ?>
            <?php
                if($role == "subadmin"){
            ?>
            <li class="nav-item">
                <a class="nav-link" href="changed_password.php">
                    <i class="fas fa-user-tie"></i>
                    <span>Change Password</span>
                </a>
            </li>
            <?php
                }
            ?>
            <?php
                if($role != "subadmin"){
            ?>
            <li class="nav-item">
                <a class="nav-link" href="add_subadmin.php">
                    <i class="fas fa-user-tie"></i>
                    <span>Add Subadmin</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="change_password.php">
                    <i class="fas fa-fingerprint"></i>
                    <span>Change Password</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="member.php">
                    <i class="fas fa-user"></i>
                    <span>Members</span>
                </a>
            </li>
            <?php
                }
            ?>
            <li class="nav-item">
                <a class="nav-link" href="books.php">
                    <i class="fas fa-book"></i>
                    <span>Books</span>
                </a>
            </li>
            <?php
                if($role != "subadmin"){
            ?>
            <li class="nav-item">
                <a class="nav-link" href="search_books.php">
                    <i class="fas fa-search"></i>
                    <span>Search Books</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="book_issue.php">
                    <i class="fas fa-file-export"></i>
                    <span>Issue</span>
                </a>
            </li>
            <!-- <li class="nav-item">
                <a class="nav-link" href="book_issue_register.php">
                    <i class="fas fa-book-open"></i>
                    <span>Book Issue Register</span>
                </a>
            </li> -->
            <li class="nav-item">
                <a class="nav-link" href="receive_books.php">
                    <i class="fas fa-file-import"></i>
                    <span>Receive</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="book_return_register.php">
                    <i class="fas fa-exchange-alt"></i>
                    <span>Issued/Return Register</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="fine_register.php">
                    <i class="fas fa-rupee-sign"></i>
                    <span>Fine Register</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="pending_books.php">
                    <i class="fas fa-pause"></i>
                    <span>Pending Books</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="group_fine.php">
                    <i class="fas fa-users"></i>
                    <span>Group/Fine Master</span>
                </a>
            </li>
            <?php
                }
            ?>
            <?php
                if($role == "subadmin"){
            ?>
            <li class="nav-item">
                <a class="nav-link" href="book_added_by_me.php">
                    <i class="fas fa-users"></i>
                    <span>Book Added by Me</span>
                </a>
            </li>
            <?php
                }
            ?>
            <?php
                if($role == "admin"){
            ?>
            <li class="nav-item">
                <a class="nav-link" href="book_added_by_user.php">
                    <i class="fas fa-users"></i>
                    <span>Book Added by User</span>
                </a>
            </li>
            <?php
                }
            ?>
            <?php
                if($role == "admin"){
            ?>
            <li class="nav-item">
                <a class="nav-link" href="backup.php">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Backup</span>
                </a>
            </li>
            <?php
                }
            ?>
      </ul>
    </nav>