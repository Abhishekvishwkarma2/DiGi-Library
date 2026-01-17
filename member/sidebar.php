<?php
    include_once('include/config.php');
    $id=$_SESSION['id'];
    $query=mysqli_query($conn,"SELECT `role` FROM `admin` WHERE `id`='$id'");
    $row=mysqli_fetch_assoc($query);
    $role=$row['role'];
?>
<style>
     .sidebar-dark .nav-item.active .nav-link {
    color: #000 !important;
    background-color: #fff !important;
    border-top-left-radius: 30px;
    border-bottom-left-radius: 30px;
    
} 
.sidebar-dark .nav-item.active .nav-link i {
    color: #000 !important;
} 
</style>
<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
<div class="sidebar-brand-text mx-3 text-center">
                    <span class="text-white" style="font-size: 20px;
                    font-weight: 600;">DiGi-Library</br><a href="https://www.idscloud.in/" class="text-white text-center" style="text-decoration:none;"><span style="font-size:12px;">by IDS PVT LTD</span></a></span>
                    
                </div>
            <!-- Sidebar - Brand -->
            <!-- <a class="sidebar-brand d-flex align-items-center justify-content-center" href="dashboard.php"> -->
                <!-- <div class="sidebar-brand-icon rotate-n-15">
                <!-- <img src="images/book_logo.png" style="width:70px;"> 
                </div> -->
              
               

            <!-- </a> -->

            <!-- Divider -->
            <hr class="sidebar-divider my-0">

            <!-- Nav Item - Dashboard -->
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
            <?php
                }
            ?>
            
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
            <li class="nav-item">
                <a class="nav-link" href="books.php">
                    <i class="fas fa-book"></i>
                    <span>Books</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="book_issue.php">
                    <i class="fas fa-book-open"></i>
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
                    <i class="fas fa-book-open"></i>
                    <span>Receive</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="book_return_register.php">
                    <i class="fas fa-book-open"></i>
                    <span>Issued/Return Register</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="fine_register.php">
                    <i class="fas fa-book-open"></i>
                    <span>Fine Register</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="pending_books.php">
                    <i class="fas fa-book-reader"></i>
                    <span>Pending Books</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="group_fine.php">
                    <i class="fas fa-user"></i>
                    <span>Group/Fine Master</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="search_books.php">
                    <i class="fas fa-search"></i>
                    <span>Search Books</span>
                </a>
            </li>

        </ul>