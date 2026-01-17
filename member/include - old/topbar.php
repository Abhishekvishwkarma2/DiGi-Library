<?php
    include_once('include/config.php');
    $id=$_SESSION['id'];
    $query=mysqli_query($conn,"SELECT `name` FROM `admin` WHERE `id`='$id'");
    $row=mysqli_fetch_assoc($query);
    $name=$row['name'];
?>
<nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

                    <!-- Sidebar Toggle (Topbar) -->
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>

                    <h5>Library Management System | DiGi-Library (1.0)</h5>
                     <!-- Topbar Search -->
                     <!-- <form
                        class="d-none d-sm-inline-block form-inline mr-auto ml-md-3 my-2 my-md-0 mw-100 navbar-search">
                        <div class="input-group">
                            <input type="text" class="form-control bg-light border-0 small" placeholder="Search for..."
                                aria-label="Search" aria-describedby="basic-addon2">
                            <div class="input-group-append">
                                <button class="btn btn-primary" type="button">
                                    <i class="fas fa-search fa-sm"></i>
                                </button>
                            </div>
                        </div>
                    </form> -->
                    <!-- Topbar Navbar -->
                    <ul class="navbar-nav ml-auto">


                        <!-- Nav Item - User Information -->
                        <li class="nav-item">
                            <a class="nav-link text-dark" href="logout.php">
                                <?php echo $name; ?>
                            </a>
                        </li>
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link" href="logout.php">
                                <span class="mr-2 d-none d-lg-inline text-gray-600 small"><i class="fas fa-power-off text-danger"></i></span>
                            </a>
                        </li>
                      
                    </ul>

                </nav>