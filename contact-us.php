<?php include'header.php';?>

        <!-- page-title start-->
        <div class="prt-page-title-row bg-img6">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="title-box text-center">
                            <div class="page-title-heading">
                                <h1 class="title">Contact us</h1>
                            </div>
                            <!-- /.page-title-captions -->
                            <div class="breadcrumb-wrapper">
                                
                               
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
            <section class="prt-row contact-section position-relative bg-img1 overflow-hidden clearfix">
                <div class="container">
                    <div class="row align-items-center">
                        <div class="col-lg-6">
                            <div class="section-title">
                                <div class="title-heading">
                                    <h2 class="title">Get in touch</h2>
                                </div>
                            </div>
                            <div class="prt-section-desc">
                                <p class="mb-20">Unlock the potential of your IT landscape and contact Us today and start your the transformation journey!</p>
                            </div>
                            <div class="row mt-40 res-991-mt-30">
                                <div class="col-xl-4 col-sm-5">
                                    <div class="prt-contact-link">
                                        <p><a href="tel:+12345678900"> (0001) 985 457 8998</a></p>
                                    </div>
                                </div>
                                <div class="col-xl-6 col-sm-6">
                                    <div class="prt-contact-link">
                                        <h3><a href="mailto:info@agenzio.com" class="text-decoration-underline"> info@agenzio.com</a></h3>
                                    </div>
                                </div>
                            </div>
                            <div class="social-icons">
                                <ul class="contact-social-icons mb-40 mt-40 res-991-mt-30 res-991-mb-30">
                                    <li class="contact-social-icons-item">
                                        <a href="#" target="_blank" class="contact-social-icons-link"><i class="ti-facebook"></i></a>
                                    </li>
                                    <li class="contact-social-icons-item">
                                        <a href="#" target="_blank" class="contact-social-icons-link"> <i class="flaticon-twitter"></i> </a>
                                    </li>
                                    <li class="contact-social-icons-item">
                                        <a href="#" target="_blank" class="contact-social-icons-link ti"> <i class="ti-instagram"></i> </a>
                                    </li>
                                    <li class="contact-social-icons-item">
                                        <a href="#" target="_blank" class="contact-social-icons-link "><i class="ti-dribbble  "></i></a>
                                    </li>
                                </ul>
                            </div>
                            <div class="google_map">
                                <iframe src="https://maps.google.com/maps?q=London%20Eye%2C%20London%2C%20United%20Kingdom&t=m&z=10&output=embed&iwloc=near" width="600" height="550"></iframe>
                            </div>
                        </div>
                        <div class="col-lg-6 res-991-mt-40">
                            <div class="contact-form-block">
                              <form class="wrap-form query_form-1" id="contactdata">
    <div class="row">
        <div class="col-lg-12 col-md-6 col-sm-12">
            <span class="text-input">
                <label>Name*</label>
                <input type="text" name="name" placeholder="Your name" required>
            </span>
        </div>

        <div class="col-lg-12 col-md-6 col-sm-12">
            <span class="text-input">
                <label>Email*</label>
                <input type="email" name="email" placeholder="Email address" required>
            </span>
        </div>

        <div class="col-lg-12 col-md-12 col-sm-12">
            <span class="text-input">
                <label>Company*</label>
                <input type="text" name="company" placeholder="Enter your company" required>
            </span>
        </div>

        <div class="col-lg-12">
            <span class="text-input">
                <label>Message*</label>
                <textarea name="message" cols="50" rows="4" placeholder="Enter your message" required></textarea>
            </span>
        </div>

        <div class="col-lg-12">
            <div class="row align-items-center">
                <div class="col-sm-4 pr-0">
                    <button class="mt-30" type="submit">Submit now</button>
                </div>
                <div class="col-sm-8 mt-30 pl-0">
                    <label>Want to work together? Let's collaborate!</label>
                </div>
            </div>
        </div>
    </div>
</form>

<!-- ✅ Include jQuery and SweetAlert -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$(document).ready(function () {
    $("#contactdata").on("submit", function (e) {
        e.preventDefault();
        var formData = new FormData(this);

        $.ajax({
            url: "contactajax.php",  
            type: "POST",
            data: formData,
            contentType: false,
            processData: false,
            success: function (response) {
                Swal.fire({
                    icon: "success",
                    title: "Success!",
                    text: response
                });
                $("#contactdata")[0].reset();
            },
            error: function () {
                Swal.fire({
                    icon: "error",
                    title: "Oops...",
                    text: "Something went wrong!"
                });
            }
        });
    });
});
</script>

                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <!-- service-section end-->
            <!-- marquee-section-start-->
            <section class="prt-row padding_zero-section marquee-section-3 bg-base-grey overflow-hidden clearfix">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-lg-12 p-0">
                            <div class="marquee-block overflow-hidden style1">
                                <div class="marquee style1">
                                    <div class="marquee-content">
                                        <div class="prt-icon-list-item">
                                            <div class="prt-icon-type-image">
                                                <img src="images/star-img.png" alt="single-img">
                                            </div>
                                            <div class="marquee-text"> Transform ideas</div>
                                        </div>
                                        <div class="prt-icon-list-item">
                                            <div class="prt-icon-type-image">
                                                <img src="images/star-img.png" alt="single-img">
                                            </div>
                                            <div class="marquee-text">Inspired creativity</div>
                                        </div>
                                        <div class="prt-icon-list-item">
                                            <div class="prt-icon-type-image">
                                                <img src="images/star-img.png" alt="single-img">
                                            </div>
                                            <div class="marquee-text">Design creativity</div>
                                        </div>
                                        <div class="prt-icon-list-item">
                                            <div class="prt-icon-type-image">
                                                <img src="images/star-img.png" alt="single-img">
                                            </div>
                                            <div class="marquee-text"> Transform ideas</div>
                                        </div>
                                        <div class="prt-icon-list-item">
                                            <div class="prt-icon-type-image">
                                                <img src="images/star-img.png" alt="single-img">
                                            </div>
                                            <div class="marquee-text">Inspired creativity</div>
                                        </div>
                                        <div class="prt-icon-list-item">
                                            <div class="prt-icon-type-image">
                                                <img src="images/star-img.png" alt="single-img">
                                            </div>
                                            <div class="marquee-text">Design creativity</div>
                                        </div>
                                        <div class="prt-icon-list-item">
                                            <div class="prt-icon-type-image">
                                                <img src="images/star-img.png" alt="single-img">
                                            </div>
                                            <div class="marquee-text"> Transform ideas</div>
                                        </div>
                                        <div class="prt-icon-list-item">
                                            <div class="prt-icon-type-image">
                                                <img src="images/star-img.png" alt="single-img">
                                            </div>
                                            <div class="marquee-text">Inspired creativity</div>
                                        </div>
                                        <div class="prt-icon-list-item">
                                            <div class="prt-icon-type-image">
                                                <img src="images/star-img.png" alt="single-img">
                                            </div>
                                            <div class="marquee-text">Design creativity</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <!--marquee-section-end-->



        </div>

<?php include'footer.php';?>
