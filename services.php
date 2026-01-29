<?php include 'header.php'; ?>
<?php include 'server.php'; ?>
        <!-- header end -->
        <!-- page-title start-->
        <div class="prt-page-title-row bg-img6">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="title-box text-center">
                            <div class="page-title-heading">
                                <h1 class="title">Services</h1>
                            </div>
                            <!-- /.page-title-captions -->
                            <div class="breadcrumb-wrapper">
                                <span>
                           <a title="Homepage" href="index.html "><i class="ti ti-home mr-10"></i>Home</a>
                           </span>
                                <span class="prt-bread-sep">: :</span>
                                <span>Services</span>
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
            <!-- service-section-start-->
            <section class="prt-row service-section position-relative bg-img1 overflow-hidden clearfix">
                <div class="container">
                    <div class="row align-items-center">
                        <div class="col-lg-6">
                            <div class="section-title">
                                <div class="title-heading">
                                    <h2 class="title">Giving your business some original ideas</h2>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="prt-section-desc">
                                <p class="m-0" style="color:#fff;">Connecting the realms of Earth and space, our mission bridges exploration and innovation to inspire a new frontier of possibilities.</p>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-65 res-991-mt-30">
                                                                 <?php
                                            include 'server.php'; // Database connection
                                            
                                           $sql = "SELECT id, message_text FROM messages ORDER BY id ASC";

                                            
                                            $result = $conn->query($sql);
                                            
                                            if ($result->num_rows > 0) {
                                                while ($row = $result->fetch_assoc()) {
                                            ?>
                                                    
                                                     <div class="col-lg-3 col-sm-6 mb-90 res-991-mt-40  res-991-mb-50">
                                                        <div class="featured-icon-box icon-align-top-content style1">
                                                            <div class="featured-icon-box-inner">
                                                                <div class="bg_icon">
                                                                    <div class="prt-icon-type-image">
                                                                        <img src="images/services/service-02.jpg" alt="service-img">
                                                                    </div>
                                                                </div>
                                                                <div class="featured-content p-0">
                                                                    <div class="featured-content-inner">
                                                                        <div class="featured-title">
                                                                            <h3 class="m-0 mt_5"> <?php echo htmlspecialchars($row['message_text']); ?></h3>
                                                                        </div>
                                                                        <div class="prt-btn-inner-waprre">
                                                                           <a class="btn-inlin" href="service-details.php?id=<?php echo $row['id']; ?>"></a>

                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                            <?php
                                                }
                                            } else {
                                                // echo "<p><p>";
                                            }
                                            
                                            $conn->close();
                                            ?>  
                        
                        
                        
                        
                        
                        <!--------------------------------------------------------------------------------------------------------------------------------->
                       
                    </div>
                </div>
            </section>
            <!-- service-section end-->
            <!-- marquee-section-start-->
         
            <!--marquee-section-end-->

            <!-- service-section-start-->
            <section class="prt-row about-section-02 position-relative bg-img1 overflow-hidden clearfix">
                <div class="container">
                    <div class="row align-items-center">
                        <div class="col-lg-6 res-991-mb-20">
                            <div class="section-title">
                                <div class="title-heading">
                                    <h2 class="title">Get the one stop IT<br> solution at our center</h2>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-12">
                            <div class="prt-section-desc">
                                <p class="m-0">Web designing in a powerful way of just not a profession, however for our Company. We have a tendency to believe the idea that smart looking.</p>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-12 mt-15 res-991-mt-30">
                            <div class="prt-tabs prt-tab-style-01 mb-30">
                                <ul class="tabs clearfix">
                                    <li class="tab active" data-filter="tabs1"><a href="#"><i class=" flaticon flaticon-report"></i><span>HiTech</span></a></li>
                                    <li class="tab" data-filter="tabs1"><a href="#"><i class=" flaticon-process"></i><span>Media</span></a></li>
                                    <li class="tab" data-filter="tabs2"><a href="#"><i class=" flaticon-data"></i><span>Industrial</span></a></li>
                                    <li class="tab" data-filter="tabs1"><a href="#"><i class=" flaticon-global-1"></i><span>Banking</span></a></li>
                                    <li class="tab" data-filter="tabs2"><a href="#"><i class=" flaticon-mobile-app"></i><span>Web design</span></a></li>
                                    <li class="tab" data-filter="tabs1"><a href="#"><i class="  flaticon-analytics"></i><span>Web development</span></a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="row align-items-center">
                        <div class="col-lg-6">
                            <div class="team-card tabs1">
                                <div class="prt-single-image-wrapper">
                                    <img src="images/single-img-05.jpg" width="1330" height="478" class="img-fluid" alt="image">
                                </div>
                            </div>
                            <div class="team-card tabs2">
                                <div class="prt-single-image-wrapper">
                                    <img src="images/single-img-06.jpg" width="1330" height="478" class="img-fluid" alt="image">
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 res-991-mt-30">
                            <div class="featured-detail">
                                <h3 class="featured-title-h3">Awaited IT support &amp; solutions for your business</h3>
                                <p>Empowering the businesses with advanced technology solutions to tackle modern digital challenges and opportunities.</p>
                                <div class="row mt-20 align-items-center">
                                    <div class="col-sm-4 res-375-pt-15">
                                        <div class="prt-single-image-wrapper">
                                            <img src="images/single-img-07.jpg" width="618" height="363" class="img-fluid" alt="single-img">
                                        </div>
                                    </div>
                                    <div class="col-sm-8 res-575-mt-30">
                                        <div class="prt-section-desc">
                                            <p class="m-0">
                                                It leverages emerging tech for customized solutions that boost efficiency, productivity, business performance, quality, and business support systems.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <ul>
                                    <li>
                                        <i class="fas fa-arrow-right" aria-hidden="true"></i>
                                        <span>Explore & adopt latest technologies that align with business goals.</span>
                                    </li>
                                    <li>
                                        <i class="fas fa-arrow-right" aria-hidden="true"></i>
                                        <span> Continuously adapt solutions methods for evolving tech trends.  </span>
                                    </li>
                                    <li>
                                        <i class="fas fa-arrow-right" aria-hidden="true"></i>
                                        <span>Plan tech integration aligned with lasting business strategies.</span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>

                </div>
            </section>
            <!-- service-section end-->

        </div>
        <!-- site-main start -->
       <?php include 'footer.php'; ?>