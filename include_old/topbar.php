 <?php
    include_once('include/config.php');
    $id=$_SESSION['id'];
    $query=mysqli_query($conn,"SELECT `name` FROM `admin` WHERE `id`='$id'");
    $row=mysqli_fetch_assoc($query);
    $name=$row['name'];
?>
 <nav class="navbar navbar-light bg-white fixed-top shadow-sm d-flex justify-content-between align-items-center px-3">
  <div class="d-flex align-items-center">
    <button class="btn btn-light d-lg-none me-3" id="sidebarToggle">
      <i class="fas fa-bars"></i>
    </button>
    <span style="font-size:12px !important;">Library Management System | DiGi-Library (1.0)</span>
  </div>

  <ul class="navbar-nav d-flex flex-row align-items-center mb-0">
    <li class="nav-item d-none d-lg-block mr-4">
  <a class="nav-link" href="#">  <?php echo $name; ?></a>
</li>
<li class="nav-item">
  <a class="nav-link p-0 ms-4" href="logout.php" title="User Profile">
    <i class="fas fa-power-off fa-sm fa-fw text-danger"></i>
  </a>
</li>
  </ul>
</nav>