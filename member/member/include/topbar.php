<?php
    include_once('include/config.php');
    $id=$_SESSION['id'];
    $query=mysqli_query($conn,"SELECT `name` FROM `member` WHERE `id`='$id'");
    $row=mysqli_fetch_assoc($query);
    $name=$row['name'];
?>
<nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

                    <!-- Sidebar Toggle (Topbar) -->
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>

                    <h5>Library Management System | DiGi-Library (1.0)</h5>
                    <!-- Topbar Navbar -->
                    <ul class="navbar-nav ml-auto">


                        <!-- Nav Item - User Information -->
                       <!-- Nav Item - User Information -->
                       <li class="nav-item dropdown no-arrow">
                            <a class="nav-link" href="logout.php">
                                <span class="mr-2 d-none d-lg-inline text-gray-600 small"><i class="fas fa-power-off text-danger"></i></span>
                            </a>
                        </li>

                    </ul>

                </nav>