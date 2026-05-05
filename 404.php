<?php
$title = '404 Page';
include('layouts/header.php'); ?>

<!-- error section start -->
<div class="error-page">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <!-- Error Page Image Start -->
                <div class="error-page-image wow fadeInUp">
                    <img src="images/img/404-error-img.png" alt="404">
                </div>
                <!-- Error Page Image End -->

                <!-- Error Page Content Start -->
                <div class="error-page-content">
                    <div class="section-title">
                        <h2 class="text-anime-style-3" data-cursor="-opaque">Oops!page not found</h2>
                    </div>
                    <div class="error-page-content-body">
                        <p class="wow fadeInUp" data-wow-delay="0.2s">The page you are looking for does not exist.</p>
                        <a class="btn-default wow fadeInUp" data-wow-delay="0.4s" href="index">back to home</a>
                    </div>
                </div>
                <!-- Error Page Content End -->
            </div>
        </div>
    </div>
</div>
<!-- error section end -->


<?php include('layouts/footer.php'); ?>