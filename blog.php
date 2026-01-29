<?php include'header.php';?>
        <!-- header end -->
        <!-- page-title start-->
        <div class="prt-page-title-row bg-img6">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="title-box text-center">
                            <div class="page-title-heading">
                                <h1 class="title">Blog</h1>
                            </div>
                            <!-- /.page-title-captions -->
                            <div class="breadcrumb-wrapper">
                                <span>
                           <a title="Homepage" href="index.html "><i class="ti ti-home mr-10"></i>Home</a>
                           </span>
                                <span class="prt-bread-sep">: :</span>
                                <span>Blog</span>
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
            <!--blog-section strat-->
            <section class="prt-row blog-section-02 overflow-hidden clearfix">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12 m-auto text-center mb-30 res-767-mb-15   ">
                            <div class="section-title">
                                <div class="title-heading">
                                    <h2 class="title">Grow your <span>business</span> forward by our <br> best marketing work</h2>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row ">
                        
                                  <?php
include 'server.php';
$sql = "SELECT * FROM blogs ORDER BY id DESC LIMIT 6";
$result = $conn->query($sql);
?>

<div class="row">
    <?php if ($result->num_rows > 0): ?>
        <?php while($row = $result->fetch_assoc()): ?>
            <div class="col-lg-4 col-md-6 mb-40">
                <div class="featured-imagebox featured-imagebox-post style1">
                    <div class="featured-imagebox-inner">

                        <!-- Blog Meta Info -->
                        <div class="post-meta">
                            <span class="prt-meta-line category">
                                <a href="#"><?php echo htmlspecialchars($row['category']); ?></a>
                            </span>
                            <div class="author-image">
                                <img src="admin/uploads/1759552870_Group%201000008815.png" width="150" height="150" class="img-fluid" alt="Author">
                            </div>
                            <span class="prt-meta-line vcard">
                                <span>By</span>
                                <a href="#">Relax Mode</a>
                            </span>
                        </div>

                        <!-- Blog Thumbnail -->
                        <div class="prt-post-thumbnail featured-thumbnail mt-15">
                            <img class="img-fluid" src="admin/<?php echo htmlspecialchars($row['image']); ?>" alt="Blog Image">
                        </div>

                        <!-- Blog Content -->
                        <div class="featured-content featured-content-post">
                            <div class="featured-title">
                                <h3>
                                    <a href="blog-details.php?id=<?php echo $row['id']; ?>">
                                        <?php echo htmlspecialchars($row['title']); ?>
                                    </a>
                                </h3>
                            </div>
                            <p><?php echo substr(htmlspecialchars($row['description']), 0, 100); ?>...</p>
                        </div>

                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p>No blogs found.</p>
    <?php endif; ?>
</div>

<?php $conn->close(); ?>

                          
                        <!--<div class="col-lg-4 col-md-6 mb-40">-->
                        <!--    <div class="featured-imagebox featured-imagebox-post style1">-->
                        <!--        <div class=" featured-imagebox-inner ">-->
                        <!--            <div class="post-meta">-->
                        <!--                <span class="prt-meta-line category">-->
                        <!--            <a href="blog.html">Consultancy</a>-->
                        <!--            <a href="blog.html">Marketing</a>-->
                        <!--         </span>-->
                        <!--                <div class="author-image">-->
                        <!--                    <img src="images/blog/blog-01.jpg" width="150" height="150" class="img-fluid" alt="">-->
                        <!--                </div>-->
                        <!--                <span class="prt-meta-line vcard">-->
                        <!--            <span>Post</span>-->
                        <!--                <a href="blog.html">Alex</a>-->
                        <!--                </span>-->

                        <!--            </div>-->
                        <!--            <div class="prt-post-thumbnail featured-thumbnail mt-15">-->
                        <!--                <a href="blog-details.html">-->
                        <!--         <img class="img-fluid" width="600" height="520" src="images/blog/blog-02.jpg" alt="image">-->
                        <!--         </a>-->
                        <!--            </div>-->
                        <!--            <div class="featured-content featured-content-post">-->
                        <!--                <div class="featured-title">-->
                        <!--                    <h3><a href="blog-details.html">Get the best themes and templates for the fitness and food category</a></h3>-->
                        <!--                </div>-->

                        <!--            </div>-->
                        <!--        </div>-->
                        <!--    </div>-->
                        <!--</div>-->
                        <!--<div class="col-lg-4 col-md-6 mb-40">-->
                        <!--    <div class="featured-imagebox featured-imagebox-post style1">-->
                        <!--        <div class=" featured-imagebox-inner ">-->
                        <!--            <div class="post-meta">-->
                        <!--                <span class="prt-meta-line category">-->
                        <!--            <a href="blog.html">Cyber data</a>-->
                        <!--            <a href="blog.html">Digital</a>-->
                        <!--         </span>-->
                        <!--                <div class="author-image">-->
                        <!--                    <img src="images/blog/blog-01.jpg" width="150" height="150" class="img-fluid" alt="">-->
                        <!--                </div>-->
                        <!--                <span class="prt-meta-line vcard">-->
                        <!--            <span>Post</span>-->
                        <!--                <a href="blog.html">Alex</a>-->
                        <!--                </span>-->

                        <!--            </div>-->
                        <!--            <div class="prt-post-thumbnail featured-thumbnail mt-15">-->
                        <!--                <a href="blog-details.html">-->
                        <!--         <img class="img-fluid" width="600" height="520" src="images/blog/blog-03.jpg" alt="image">-->
                        <!--         </a>-->
                        <!--            </div>-->
                        <!--            <div class="featured-content featured-content-post">-->
                        <!--                <div class="featured-title">-->
                        <!--                    <h3><a href="blog-details.html">Get the best templates and themes for the several services</a></h3>-->
                        <!--                </div>-->

                        <!--            </div>-->
                        <!--        </div>-->
                        <!--    </div>-->
                        <!--</div>-->
                        <!--<div class="col-lg-4 col-md-6 res-991-mb-40">-->
                        <!--    <div class="featured-imagebox featured-imagebox-post style1">-->
                        <!--        <div class=" featured-imagebox-inner ">-->
                        <!--            <div class="post-meta">-->
                        <!--                <span class="prt-meta-line category">-->
                        <!--            <a href="blog.html">Cyber data</a>-->
                        <!--            <a href="blog.html">Design</a>-->
                        <!--         </span>-->
                        <!--                <div class="author-image">-->
                        <!--                    <img src="images/blog/blog-01.jpg" width="150" height="150" class="img-fluid" alt="">-->
                        <!--                </div>-->
                        <!--                <span class="prt-meta-line vcard">-->
                        <!--            <span>Post</span>-->
                        <!--                <a href="blog.html">Alex</a>-->
                        <!--                </span>-->

                        <!--            </div>-->
                        <!--            <div class="prt-post-thumbnail featured-thumbnail mt-15">-->
                        <!--                <a href="blog-details.html">-->
                        <!--         <img class="img-fluid" width="600" height="520" src="images/blog/blog-04.jpg" alt="image">-->
                        <!--         </a>-->
                        <!--            </div>-->
                        <!--            <div class="featured-content featured-content-post">-->
                        <!--                <div class="featured-title">-->
                        <!--                    <h3><a href="blog-details.html">Get the best wordPress theme for the construction business</a></h3>-->
                        <!--                </div>-->

                        <!--            </div>-->
                        <!--        </div>-->
                        <!--    </div>-->
                        <!--</div>-->
                        <!--<div class="col-lg-4 col-md-6 res-767-mb-40">-->
                        <!--    <div class="featured-imagebox featured-imagebox-post style1">-->
                        <!--        <div class=" featured-imagebox-inner ">-->
                        <!--            <div class="post-meta">-->
                        <!--                <span class="prt-meta-line category">-->
                        <!--            <a href="blog.html">Consultancy</a>-->
                        <!--            <a href="blog.html">Security</a>-->
                        <!--         </span>-->
                        <!--                <div class="author-image">-->
                        <!--                    <img src="images/blog/blog-01.jpg" width="150" height="150" class="img-fluid" alt="">-->
                        <!--                </div>-->
                        <!--                <span class="prt-meta-line vcard">-->
                        <!--            <span>Post</span>-->
                        <!--                <a href="blog.html">Alex</a>-->
                        <!--                </span>-->

                        <!--            </div>-->
                        <!--            <div class="prt-post-thumbnail featured-thumbnail mt-15">-->
                        <!--                <a href="blog-details.html">-->
                        <!--         <img class="img-fluid" width="600" height="520" src="images/blog/blog-05.jpg" alt="image">-->
                        <!--         </a>-->
                        <!--            </div>-->
                        <!--            <div class="featured-content featured-content-post">-->
                        <!--                <div class="featured-title">-->
                        <!--                    <h3><a href="blog-details.html">Get the best themes and templates for the medical service</a></h3>-->
                        <!--                </div>-->

                        <!--            </div>-->
                        <!--        </div>-->
                        <!--    </div>-->
                        <!--</div>-->
                        <!--<div class="col-lg-4 col-md-6">-->
                        <!--    <div class="featured-imagebox featured-imagebox-post style1">-->
                        <!--        <div class=" featured-imagebox-inner ">-->
                        <!--            <div class="post-meta">-->
                        <!--                <span class="prt-meta-line category">-->
                        <!--            <a href="blog.html">Design</a>-->
                        <!--         </span>-->
                        <!--                <div class="author-image">-->
                        <!--                    <img src="images/blog/blog-01.jpg" width="150" height="150" class="img-fluid" alt="">-->
                        <!--                </div>-->
                        <!--                <span class="prt-meta-line vcard">-->
                        <!--            <span>Post</span>-->
                        <!--                <a href="blog.html">Alex</a>-->
                        <!--                </span>-->

                        <!--            </div>-->
                        <!--            <div class="prt-post-thumbnail featured-thumbnail mt-15">-->
                        <!--                <a href="blog-details.html">-->
                        <!--         <img class="img-fluid" width="600" height="520" src="images/blog/blog-06.jpg" alt="image">-->
                        <!--         </a>-->
                        <!--            </div>-->
                        <!--            <div class="featured-content featured-content-post">-->
                        <!--                <div class="featured-title">-->
                        <!--                    <h3><a href="blog-details.html">Get the best themes and templates for the farming services</a></h3>-->
                        <!--                </div>-->

                        <!--            </div>-->
                        <!--        </div>-->
                        <!--    </div>-->
                        <!--</div>-->

                    </div>
                </div>
            </section>
            <!--blog-section end-->

        </div>
        <!-- site-main start -->
<?php include'footer.php';?>