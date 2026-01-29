<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="keywords" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <title>Relax Mode | The  SaaS Based Solution  </title>
    <link rel="shortcut icon" href="Group 1000008815.png">
    <link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="css/animate.css">
    <link rel="stylesheet" type="text/css" href="css/all.min.css">
    <link rel="stylesheet" type="text/css" href="css/fontello.css">
    <link rel="stylesheet" type="text/css" href="css/flaticon.css">
    <link rel="stylesheet" type="text/css" href="css/flaticon_mycollection.css">
    <link rel="stylesheet" type="text/css" href="css/themify-icons.css">
    <link rel="stylesheet" type="text/css" href="css/font-awesome.css">
    <link rel="stylesheet" type="text/css" href="css/aos.css">
    <link rel="stylesheet" type="text/css" href="css/wow.css">
    <link rel="stylesheet" type="text/css" href="css/slick.css">
    <link rel="stylesheet" type="text/css" href="css/prettyPhoto.css">
    <link rel="stylesheet" type="text/css" href="css/shortcodes.css">
    <link rel="stylesheet" type="text/css" href="css/main.css">
    <link rel="stylesheet" type="text/css" href="css/select2.min.css">
    <link rel="stylesheet" type="text/css" href="css/megamenu.css">
    <link rel="stylesheet" type="text/css" href="css/responsive.css">
</head>
<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>

<body>
    <div class="page">
        <div class="main-box">
            <!-- header start -->
          <header id="masthead" class=" header prt-header-style-01 sticky-top" style="background-color: rgba(0, 0, 0, 0.7); height:90px;">
<script>
  const header = document.getElementById('masthead');
  let lastScrollTop = 0;
  let ticking = false;
  const threshold = 10; // Minimum scroll in px to trigger show/hide

  function onScroll() {
    const scrollTop = window.pageYOffset || document.documentElement.scrollTop;

    if (Math.abs(scrollTop - lastScrollTop) < threshold) {
      // Ignore small scrolls
      ticking = false;
      return;
    }

    if (scrollTop > lastScrollTop) {
      // Scrolling down → hide header
      header.style.transform = 'translateY(-100%)';
    } else {
      // Scrolling up → show header
      header.style.transform = 'translateY(0)';
    }

    lastScrollTop = scrollTop <= 0 ? 0 : scrollTop;
    ticking = false;
  }

  window.addEventListener('scroll', function() {
    if (!ticking) {
      window.requestAnimationFrame(onScroll);
      ticking = true;
    }
  });
</script>

<style>
  #masthead {
  background-color: rgba(0, 0, 0, 0.7);
  position: sticky;
  top: 0;
  z-index: 1000;
  transition: transform 0.4s ease;
  /* transform will slide the header up/down */
}

</style>
                <!-- site-header-menu -->
                <div id="site-header-menu" class="site-header-menu">
                    <div class="site-header-menu-inner">
                        <div class="container-fluid prt-contain-wrapper">
                            <div class="row mr-0">
                                <div class="col-lg-12 pr-0">
                                    <!--site-navigation -->
                                    <div class="site-navigation d-flex align-items-center">
                                        <!-- site-branding -->
                                        <div class="site-branding  me-auto">
                                            <h1><a class="home-link" href="/" title="Medisat" rel="home">
                                       <img id="logo-img" class="img-fluid d-block mx-auto" src="Group 1000008815.png" alt="logo-img">
<style>
    @media (max-width: 767.98px) {
  #logo-img {
    max-width: 60px; /* adjust for mobile */
    height: auto;
  }
}

</style>
                                       </a>
                                            </h1>
                                        </div>
                                        <!-- site-branding end -->
                                        <!-- menu-link -->
                                        <div class="menu-link">
                                            <div class="btn-show-menu-mobile menubar menubar--squeeze">
                                                <span class="menubar-box">
                                       <span class="menubar-inner"></span>
                                                </span>
                                            </div>
                                            <!-- menu -->
                                            <nav class="main-menu menu-mobile" id="menu">
                                               <ul class="menu">
    <li class="mega-menu-item <?php if($current_page == 'index.php'){echo 'active';} ?>">
        <a href="index.php">Home</a>
    </li>
    <li class="mega-menu-item <?php if($current_page == 'aboutus.php'){echo 'active';} ?>">
        <a href="aboutus.php">About us</a>
    </li>
    <li class="mega-menu-item <?php if($current_page == 'services.php'){echo 'active';} ?>">
        <a href="services.php">Services</a>
    </li>
    <li class="mega-menu-item <?php if($current_page == 'blog.php'){echo 'active';} ?>">
        <a href="blog.php">Blog</a>
    </li>
    <li class="mega-menu-item <?php if($current_page == 'contact-us.php'){echo 'active';} ?>">
        <a href="contact-us.php">Contact us</a>
    </li>
</ul>

                                            </nav>
                                            <!-- menu end -->
                                        </div>
                                        <!-- menu-link end-->
                                        <!-- site-navigation end-->
                                        <!-- header_extra -->
                                        <div class="header_extra d-flex">
                                            <div class="prt-btn-waprre">
                                                <a href="contact-us.html">Get in touch</a>
                                            </div>
                                        </div>
                                        <!-- header_extra -->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- site-header-menu end-->
            </header>