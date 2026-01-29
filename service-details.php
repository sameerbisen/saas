  <?php
include 'server.php';

if (isset($_GET['id'])) {
    $service_id = intval($_GET['id']); // this matches messages.id

    // Fetch post from posts table where service_id = messages.id
    $sql = "SELECT content, image FROM posts WHERE service_id = $service_id LIMIT 1";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $post = $result->fetch_assoc();
    } else {
        echo "<h2>Service details not found.</h2>";
        exit;
    }
} else {
    echo "<h2>No service ID provided.</h2>";
    exit;
}

$conn->close();
?>
<?php
include 'server.php';

if (isset($_GET['id'])) {
    $service_id = intval($_GET['id']);

    // Prepared statement for safety
    $stmt = $conn->prepare("SELECT content, image FROM posts WHERE service_id = ? LIMIT 1");
    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }
    $stmt->bind_param("i", $service_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {
        $post = $result->fetch_assoc();
    } else {
        echo "<h2>Service details not found.</h2>";
        exit;
    }
    $stmt->close();
} else {
    echo "<h2>No service ID provided.</h2>";
    exit;
}

$conn->close();
?>

<?php include'header.php';?>

        <!-- header end -->
        <!-- page-title start-->
        <div class="prt-page-title-row bg-img6">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="title-box text-center">
                            <div class="page-title-heading">
                                <h1 class="title">Service details </h1>
                            </div>
                            <!-- /.page-title-captions -->
                            <div class="breadcrumb-wrapper">
                                <span>
                           <a title="Homepage" href="index.html "><i class="ti ti-home mr-10"></i>Home</a>
                           </span>
                                <span class="prt-bread-sep">: :</span>
                                <span>Service details </span>
                            </div>
                        </div>
                    </div>
                    <!-- /.col-md-12 -->
                </div>
                <!-- /.row -->
            </div>
            <!-- /.container -->
        </div>
        <!-- page-title end-->
        <!-- site-main start -->
        <div class="site-main overflow-hidden">

            <!-- progress-bar-section-start -->
           <section class="prt-row progress-bar-section clearfix">
    <div class="container">
        <div class="row ">

            <!-- Image from posts.image -->
            <div class="col-lg-6 ">
                <div class="prt-single-image-wrapper">
                    <img src="admin/uploads/<?php echo htmlspecialchars($post['image']); ?>" height="550" width="1300" alt="Service Image" class="img-fluid border-rad_30">
                </div>
            </div>

            <!-- Content from posts.content -->
            <div class="col-lg-6 res-991-mt-30 pl-30 res-991-pl-15">
                <div class="" style="color:#fff; ">
                    <?php echo $post['content']; // content is HTML from Summernote ?>
                </div>
            </div>

        </div>
    </div>
</section>

            <!-- progress-bar-section-end -->

            <!-- procedure-section-start -->
            <!--<section class="prt-row procedure-section-02 clearfix">-->
            <!--    <div class="procedure-overlay"> </div>-->
            <!--    <div class="container">-->
            <!--        <div class="row align-items-center">-->
            <!--            <div class="col-lg-9">-->
            <!--                <div class="section-title">-->
            <!--                    <div class="title-heading">-->
            <!--                        <h2 class="title">Join us in our four easy & <br> simple steps</h2>-->
            <!--                    </div>-->
            <!--                </div>-->
            <!--            </div>-->
            <!--            <div class="col-lg-3 res-991-mt-30">-->
            <!--                <div class="prt-btn-waprre text-end">-->
            <!--                    <a href="contact-us.html" class="prt-btn prt-btn-style-fill prt-btn-color-gradientcolor">More details</a>-->
            <!--                </div>-->
            <!--            </div>-->
            <!--        </div>-->
            <!--        <div class="row">-->
            <!--            <div class="col-lg-12 col-md-12 position-relative">-->
            <!--                <div class="featured-procedure-style1 active">-->
            <!--                    <div class="featured-box-info">-->
            <!--                        <div class="featured-imagebox featured-imagebox-procedure style1">-->
            <!--                            <div class="featured-content mt-5">-->
            <!--                                <div class="process-num">-->
            <!--                                    <span class="number"></span>-->
            <!--                                </div>-->
            <!--                                <div class="featured-title">-->
            <!--                                    <h3>Website design and development</h3>-->
            <!--                                </div>-->
            <!--                                <div class="featured-desc">-->
            <!--                                    <p class="m-0">Transform your vision into reality with our expert website design and development services</p>-->
            <!--                                </div>-->

            <!--                                <div class="btn-inner">-->
            <!--                                    <a href="service-details.html" target="_self" class="btn-wrapper prt-btn-color-whitecolor"><i class="ti-arrow-right"></i>-->
            <!--                           </a>-->
            <!--                                </div>-->
            <!--                            </div>-->
            <!--                            <div class="featured-thumbnail">-->
            <!--                                <img src="images/step-img/step-img1.jpg" alt="service-img" class="img-fluid">-->
            <!--                            </div>-->
            <!--                        </div>-->
            <!--                    </div>-->
            <!--                </div>-->
            <!--                <div class="featured-procedure-style1">-->
            <!--                    <div class="featured-box-info">-->
            <!--                        <div class="featured-imagebox featured-imagebox-procedure style1">-->
            <!--                            <div class="featured-content mt-5">-->
            <!--                                <div class="process-num">-->
            <!--                                    <span class="number"></span>-->
            <!--                                </div>-->
            <!--                                <div class="featured-title">-->
            <!--                                    <h3>Network infrastructure management</h3>-->

            <!--                                </div>-->
            <!--                                <div class="featured-desc">-->
            <!--                                    <p class="m-0">Elevate your operations with our proficient network infrastructure management solutions</p>-->
            <!--                                </div>-->

            <!--                                <div class="btn-inner">-->
            <!--                                    <a href="service-details.html" target="_self" class="btn-wrapper prt-btn-color-whitecolor"><i class="ti-arrow-right"></i>-->
            <!--                           </a>-->
            <!--                                </div>-->
            <!--                            </div>-->
            <!--                            <div class="featured-thumbnail">-->
            <!--                                <img src="images/step-img/step-img2.png" alt="service-img" class="img-fluid">-->
            <!--                            </div>-->
            <!--                        </div>-->
            <!--                    </div>-->
            <!--                </div>-->
            <!--                <div class="featured-procedure-style1">-->
            <!--                    <div class="featured-box-info">-->
            <!--                        <div class="featured-imagebox featured-imagebox-procedure style1">-->
            <!--                            <div class="featured-content mt-5">-->
            <!--                                <div class="process-num">-->
            <!--                                    <span class="number"></span>-->
            <!--                                </div>-->
            <!--                                <div class="featured-title">-->
            <!--                                    <h3>Data storage and management</h3>-->

            <!--                                </div>-->
            <!--                                <div class="featured-desc">-->
            <!--                                    <p class="m-0">Safeguard, organize, and optimize your data with our comprehensive storage and management solutions</p>-->
            <!--                                </div>-->

            <!--                                <div class="btn-inner">-->
            <!--                                    <a href="service-details.html" target="_self" class="btn-wrapper prt-btn-color-whitecolor"><i class="ti-arrow-right"></i>-->
            <!--                           </a>-->
            <!--                                </div>-->
            <!--                            </div>-->
            <!--                            <div class="featured-thumbnail">-->
            <!--                                <img src="images/step-img/step-img3.jpg" alt="service-img" class="img-fluid">-->
            <!--                            </div>-->
            <!--                        </div>-->
            <!--                    </div>-->
            <!--                </div>-->
            <!--                <div class="featured-procedure-style1">-->
            <!--                    <div class="featured-box-info">-->
            <!--                        <div class="featured-imagebox featured-imagebox-procedure style1">-->
            <!--                            <div class="featured-content mt-5">-->
            <!--                                <div class="process-num">-->
            <!--                                    <span class="number"></span>-->
            <!--                                </div>-->
            <!--                                <div class="featured-title">-->
            <!--                                    <h3>Hardware and software support</h3>-->

            <!--                                </div>-->
            <!--                                <div class="featured-desc">-->
            <!--                                    <p class="m-0">Empowering your technology with the top-tier hardware and software support solutions</p>-->
            <!--                                </div>-->

            <!--                                <div class="btn-inner">-->
            <!--                                    <a href="service-details.html" target="_self" class="btn-wrapper prt-btn-color-whitecolor"><i class="ti-arrow-right"></i>-->
            <!--                           </a>-->
            <!--                                </div>-->
            <!--                            </div>-->
            <!--                            <div class="featured-thumbnail">-->
            <!--                                <img src="images/step-img/step-img2.png" alt="service-img" class="img-fluid">-->
            <!--                            </div>-->
            <!--                        </div>-->
            <!--                    </div>-->
            <!--                </div>-->
            <!--            </div>-->
            <!--        </div>-->
            <!--    </div>-->
            <!--</section>-->
            <!-- procedure-section-end -->

            <!--testimonials-section strat-->
            <!--<section class="prt-row testimonials-section clearfix">-->
            <!--    <div class="container">-->
            <!--        <div class="row">-->
            <!--            <div class="testimonials prt-right-span items-center col-lg-12">-->

            <!--                <div class=" row pr-0 slick_slider" data-slick='{"slidesToShow": 1,"slidesToScroll": 1,"arrows":false,"dots":false,"autoplay":true,"infinite":true,"responsive":[{"breakpoint":1400,"settings":{"slidesToShow":1}},{"breakpoint":1025,"settings":{"slidesToShow":1}},{"breakpoint":767,"settings":{"slidesToShow":1}}]}'>-->
            <!--                    <div class="prt-box-col-wrapper p-0">-->
                                    <!-- testimonial-avatar-main -->
            <!--                        <div class="testimonial style1">-->
            <!--                            <div class="testimonial-info-inner">-->
            <!--                                <div class="testimonial-avatar position-relative">-->
            <!--                                    <div class="testimonial-img">-->
            <!--                                        <img width="91" height="91" class="img-fluid" src="images/testimonial/testimonial-01.jpg" alt="testimonial-img">-->
            <!--                                    </div>-->
            <!--                                    <div class="testimonial-caption">-->
            <!--                                        <h3 class="testimonial-author-name">John marthin</h3>-->
            <!--                                        <span class="testimonial-box-footer">Marketing manager</span>-->
            <!--                                    </div>-->
            <!--                                </div>-->
            <!--                                <div class="testimonial-caption position-relative">-->
            <!--                                    <blockquote class="testimonial-text">I love this theme and the designer made it so easy for you to add pre-made sections through Wpbakery page builder.</blockquote>-->
            <!--                                </div>-->
            <!--                            </div>-->
            <!--                        </div>-->
            <!--                    </div>-->
            <!--                    <div class="prt-box-col-wrapper p-0">-->
                                    <!-- testimonial-avatar-main -->
            <!--                        <div class="testimonial style1">-->
            <!--                            <div class="testimonial-info-inner">-->
            <!--                                <div class="testimonial-avatar position-relative">-->
            <!--                                    <div class="testimonial-img">-->
            <!--                                        <img width="91" height="91" class="img-fluid" src="images/testimonial/testimonial-02.jpg" alt="testimonial-img">-->
            <!--                                    </div>-->
            <!--                                    <div class="testimonial-caption">-->
            <!--                                        <h3 class="testimonial-author-name">Leon mayer</h3>-->
            <!--                                        <span class="testimonial-box-footer">CEO of business</span>-->
            <!--                                    </div>-->
            <!--                                </div>-->
            <!--                                <div class="testimonial-caption position-relative">-->
            <!--                                    <blockquote class="testimonial-text">Excellent theme that is easy to use and navigate once you learn how it works and optimized and loaded fast without the.</blockquote>-->
            <!--                                </div>-->
            <!--                            </div>-->
            <!--                        </div>-->
            <!--                    </div>-->
            <!--                    <div class="prt-box-col-wrapper p-0">-->
                                    <!-- testimonial-avatar-main -->
            <!--                        <div class="testimonial style1">-->
            <!--                            <div class="testimonial-info-inner">-->
            <!--                                <div class="testimonial-avatar position-relative">-->
            <!--                                    <div class="testimonial-img">-->
            <!--                                        <img width="91" height="91" class="img-fluid" src="images/testimonial/testimonial-01.jpg" alt="testimonial-img">-->
            <!--                                    </div>-->
            <!--                                    <div class="testimonial-caption">-->
            <!--                                        <h3 class="testimonial-author-name">John marthin</h3>-->
            <!--                                        <span class="testimonial-box-footer">Marketing manager</span>-->
            <!--                                    </div>-->
            <!--                                </div>-->
            <!--                                <div class="testimonial-caption position-relative">-->
            <!--                                    <blockquote class="testimonial-text">I love this theme and the designer made it so easy for you to add pre-made sections through Wpbakery page builder.</blockquote>-->
            <!--                                </div>-->
            <!--                            </div>-->
            <!--                        </div>-->
            <!--                    </div>-->
            <!--                </div>-->
            <!--            </div>-->
            <!--        </div>-->
            <!--    </div>-->
            <!--</section>-->
            <!--testimonials-section END-->

        </div>
        <!-- site-main start -->
        <!-- footer start -->
        <!--<footer class="footer widget-footer overflow-hidden clearfix">-->
        <!--    <div class="footer-overly"> </div>-->
        <!--    <div class="first-footer">-->
        <!--        <div class="container ">-->
        <!--            <div class="row">-->
        <!--                <div class=" col-xs-12 col-sm-12 col-md-12 col-lg-7">-->
        <!--                    <div class="widget widget_newsletter footer-widget-box clearfix">-->
        <!--                        <div class="section-title">-->
        <!--                            <div class="title-heading">-->
        <!--                                <h2 class="title">Start your IT <span>business</span><br> journey with us</h2>-->
        <!--                            </div>-->
        <!--                        </div>-->
        <!--                    </div>-->
        <!--                </div>-->
        <!--                <div class="col-xs-12 col-sm-12 col-md-12 col-lg-5 mt-15">-->
        <!--                    <div class="widget widget_newsletter footer-widget-box clearfix">-->
        <!--                        <div class="widget-form">-->
        <!--                            <form id="subscribe-form" class="newsletter-form" method="post" action="#" data-mailchimp="true">-->
        <!--                                <div class="mailchimp-inputbox clearfix" id="subscribe-content">-->
        <!--                                    <input type="email" name="email" placeholder="Email address" required="">-->
        <!--                                    <button class="prt-btn-inline" type="submit">-->
        <!--                            <i class="ti-arrow-right"></i>-->
        <!--                            </button>-->
        <!--                                </div>-->
        <!--                                <p class="cookies">-->
        <!--                                    <input type="checkbox" name="cookies-consent" id="cookies-consent1">-->
        <!--                                    <label for="cookies-consent1">I agree to the Privacy Policy and give my permission to process my personal data for the purposes. </label>-->
        <!--                                </p>-->
        <!--                            </form>-->
        <!--                        </div>-->
        <!--                    </div>-->
        <!--                </div>-->
        <!--            </div>-->
        <!--        </div>-->
        <!--    </div>-->
        <!--    <div class="second-footer">-->
        <!--        <div class="container ">-->
        <!--            <div class="prt-container-for-footer">-->
        <!--                <div class="row">-->
        <!--                    <div class="col-xs-12 col-sm-12 col-md-5 col-lg-5 widget-area">-->
        <!--                        <div class="widget widget_text footer-widget-box">-->
        <!--                            <h3 class="widget-title-h3">Services</h3>-->
        <!--                            <ul class="footer-menu-list">-->
        <!--                                <li class="footer-menu-item"><a href="service-details.html" class="footer-menu-item-link">Make appointment</a></li>-->
        <!--                                <li class="footer-menu-item"><a href="#" class="footer-menu-item-link">Free consultation</a></li>-->
        <!--                                <li class="footer-menu-item"><a href="#" class="footer-menu-item-link">Department</a></li>-->
        <!--                                <li class="footer-menu-item"><a href="about-us.html" class="footer-menu-item-link">About company</a></li>-->
        <!--                                <li class="footer-menu-item"><a href="portfolio-details.html" class="footer-menu-item-link">Our case studies</a></li>-->
        <!--                                <li class="footer-menu-item"><a href="#" class="footer-menu-item-link">Free consultation</a></li>-->
        <!--                                <li class="footer-menu-item"><a href="#" class="footer-menu-item-link">Meet our experts</a></li>-->
        <!--                                <li class="footer-menu-item"><a href="#" class="footer-menu-item-link">Business growth</a></li>-->
        <!--                                <li class="footer-menu-item"><a href="service-details.html" class="footer-menu-item-link">IT management</a></li>-->
        <!--                                <li class="footer-menu-item"><a href="service-details-style2.html" class="footer-menu-item-link">Software dev</a></li>-->
        <!--                            </ul>-->
        <!--                        </div>-->
        <!--                    </div>-->
        <!--                    <div class="col-xs-4 col-sm-4 col-md-2 col-lg-2 col-xl-2  first-widget-area widget-area">-->
        <!--                        <div class="footer-widget-box prt-pl">-->
        <!--                            <h3 class="widget-title-h3">Company</h3>-->
        <!--                            <ul class="menu-footer-link">-->
        <!--                                <li><a href="about-us.html">About</a></li>-->
        <!--                                <li><a href="contact-us.html">Why us</a></li>-->
        <!--                                <li><a href="#">Team</a></li>-->
        <!--                                <li><a href="#">Careers</a></li>-->
        <!--                                <li><a href="#">Certifications</a></li>-->
        <!--                            </ul>-->
        <!--                        </div>-->
        <!--                    </div>-->
        <!--                    <div class="col-xs-4 col-sm-4 col-md-2 col-lg-2 col-xl-2  first-widget-area widget-area">-->
        <!--                        <div class="footer-widget-box prt-pl">-->
        <!--                            <h3 class="widget-title-h3">Resources</h3>-->
        <!--                            <ul class="menu-footer-link">-->
        <!--                                <li><a href="blog.html">Blog</a></li>-->
        <!--                                <li><a href="portfolio-details.html">Case study</a></li>-->
        <!--                                <li><a href="#">FAQ</a></li>-->
        <!--                                <li><a href="#">Events</a></li>-->
        <!--                            </ul>-->
        <!--                        </div>-->
        <!--                    </div>-->
        <!--                    <div class="col-xs-4 col-sm-4 col-md-2 col-lg-2 col-xl-2  first-widget-area widget-area">-->
        <!--                        <div class="footer-widget-box prt-pl">-->
        <!--                            <h3 class="widget-title-h3">Who we are</h3>-->
        <!--                            <ul class="menu-footer-link">-->
        <!--                                <li><a href="#">Success stories</a></li>-->
        <!--                                <li><a href="#">Awards</a></li>-->
        <!--                                <li><a href="contact-us.html">Contacts</a></li>-->
        <!--                            </ul>-->
        <!--                        </div>-->
        <!--                    </div>-->
        <!--                </div>-->
        <!--            </div>-->
        <!--        </div>-->
        <!--    </div>-->
<?php include'footer.php';?>