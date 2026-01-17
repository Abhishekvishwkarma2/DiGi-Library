<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<meta name="description" content="">
<meta name="author" content="">
<title>Library Management System | DiGi-Library (1.0)</title>
<!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.0/css/bootstrap.min.css" integrity="sha512-P5MgMn1jBN01asBgU0z60Qk4QxiXo86+wlFahKrsQf37c9cro517WzVSPPV1tDKzhku2iJ2FVgL67wG03SGnNA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<!-- <link rel="icon" href="https://jsdc.org.in/wp-content/uploads/2021/09/cropped-top-icon-1-32x32.png" type="image/icon type"> -->
<link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
<link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
<link href="css/lms.min.css" rel="stylesheet">
  <style>
    html,
    body {
      height: 100%;
      overflow-x: hidden;
    }

    #wrapper {
      min-height: 100vh;
    }

    /* Sidebar */
    #sidebar {
      width: 250px;
      background: linear-gradient(180deg, #3B56D3 0%, #1A36A6 100%);
      color: #cfd9ff;
      position: fixed;
      top: 56px;
      left: 0;
      height: calc(100vh - 56px);
      overflow-y: auto;
      padding-top: 1rem;
      transition: all 0.3s;
      z-index: 1020;
    }

    #sidebar.toggled {
      margin-left: -250px;
    }

    /* Sidebar links */
    #sidebar .nav-link {
      color: rgba(255, 255, 255, 0.75);
      font-size: 14px;
      padding: 12px 20px;
      display: flex;
      align-items: center;
      gap: 12px;
      transition: color 0.3s ease;
    }

    #sidebar .nav-link i {
      font-size: 18px;
      opacity: 0.6;
      transition: opacity 0.3s ease;
    }

    /* Hover and active state */
    #sidebar .nav-link:hover,
    #sidebar .nav-item.active .nav-link {
      color: #fff;
    }

    #sidebar .nav-link:hover i,
    #sidebar .nav-item.active .nav-link i {
      opacity: 1;
    }

    /* Sidebar brand text style */
    .sidebar-brand-text {
      font-weight: 600;
      font-size: 20px;
      color: white;
      padding-left: 20px;
      margin-bottom: 1rem;
      user-select: none;
    }

    /* Content Wrapper */
    #content-wrapper {
      display: flex;
      flex-direction: column;
      min-height: calc(100vh - 56px);
      margin-left: 250px;
      margin-top: 56px;
      transition: all 0.3s;
    }

    #content {
      flex: 1;
      padding-bottom: 60px;
    }

    /* Mobile responsiveness */
    @media (max-width: 991.98px) {
      #sidebar {
        margin-left: -250px;
      }

      #sidebar.toggled {
        margin-left: 0;
      }

      #content-wrapper {
        margin-left: 0;
      }
    }
         .nav-item.active .nav-link {
    color: #000 !important;
    background-color: #fff !important;
    border-top-left-radius: 30px;
    border-bottom-left-radius: 30px;
    
} 
.nav-item.active .nav-link i {
    color: #000 !important;
} 
  </style>