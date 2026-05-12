<?php
$title = 'Contact Us';
include('layouts/header.php'); ?>

<!-- Page Header Start -->
<div class="page-header dark-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-12">
                <!-- Page Header Box Start -->
                <div class="page-header-box">
                    <h1 class="text-anime-style-3" data-cursor="">Contact us</h1>
                    <nav class="wow fadeInUp">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="index">home </a>/ Contact Us </li>
                        </ol>
                    </nav>
                </div>
                <!-- Page Header Box End -->
            </div>
        </div>
    </div>
</div>
<!-- Page Header End -->

<!-- Page Contact Us Start -->
<div class="page-contact-us">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <!-- Contact Us Box Start -->
                <div class="contact-us-box">
                    <!-- Contact Us Content Start -->
                    <div class="contact-us-content">
                        <!-- Section Title Start -->
                        <div class="section-title">
                            <h3 class="wow fadeInUp">contact Us</h3>
                            <h2 class="text-anime-style-3" data-cursor="">We're here to help</h2>
                            <p class="wow fadeInUp" data-wow-delay="0.2s">Have a question or need support? Our team is here to help you quickly and efficiently.</p>
                        </div>
                        <!-- Section Title End -->

                        <!-- Contact Info List Start -->
                        <div class="contact-info-list">
                            <!-- Contact Info Item Start -->
                            <div class="contact-info-item wow fadeInUp" data-wow-delay="0.4s">
                                <!-- Icon Box Start -->
                                <div class="icon-box">
                                    <img src="images/icon-phone.svg" alt="icons-phone">
                                </div>
                                <!-- Icon Box End -->

                                <!-- Contact Item Content Start -->
                                <div class="contact-item-content">
                                    <p>contact us</p>
                                    <h3><a href="tel:+919821184620">+91 9821 18 4620</a></h3>
                                </div>
                                <!-- Contact Item Content End -->
                            </div>
                            <!-- Contact Info Item End -->

                            <!-- Contact Info Item Start -->
                            <div class="contact-info-item wow fadeInUp" data-wow-delay="0.6s">
                                <!-- Icon Box Start -->
                                <div class="icon-box">
                                    <img src="images/icon-mail.svg" alt="icons-mail">
                                </div>
                                <!-- Icon Box End -->

                                <!-- Contact Item Content Start -->
                                <div class="contact-item-content">
                                    <p>email us</p>
                                    <h3><a href="mailto:sales@karantelecom.com">sales@karantelecom.com</a></h3>
                                </div>
                                <!-- Contact Item Content End -->
                            </div>
                            <!-- Contact Info Item End -->

                            <!-- Contact Info Item Start -->
                            <div class="contact-info-item wow fadeInUp" data-wow-delay="0.8s">
                                <!-- Icon Box Start -->
                                <div class="icon-box">
                                    <img src="images/icon-location.svg" alt="icons-locations">
                                </div>
                                <!-- Icon Box End -->

                                <!-- Contact Item Content Start -->
                                <div class="contact-item-content">
                                    <p>location</p>
                                    <h3>Unit No. 221, Gundecha Industrial Premises Co.op. Soc. Ltd., Near Big Bazar, Akurli Road, Kandivali (East), Mumabi-400101</h3>
                                </div>
                                <!-- Contact Item Content End -->
                            </div>
                            <!-- Contact Info Item End -->
                        </div>
                        <!-- Contact Info List End -->
                    </div>
                    <!-- Contact Us Content End -->

                    <!-- Contact Us Form Start -->
                    <div class="contact-us-form">
                        <!-- Section Title Start -->
                        <div class="section-title">
                            <h2 class="text-anime-style-3" data-cursor="">Get in touch today</h2>
                        </div>
                        <!-- Section Title End -->

                        <div class="contact-form">
                            <form action="send" method="POST" data-toggle="validator" class="wow fadeInUp" data-wow-delay="0.2s">
                                <div class="row">
                                    <div class="form-group col-md-6 mb-4">
                                        <input type="text" name="fname" class="form-control" id="fname" placeholder="First Name" required>
                                        <div class="help-block with-errors"></div>
                                    </div>

                                    <div class="form-group col-md-6 mb-4">
                                        <input type="text" name="lname" class="form-control" id="lname" placeholder="Last Name" required>
                                        <div class="help-block with-errors"></div>
                                    </div>

                                    <div class="form-group col-md-6 mb-4">
                                        <input type="email" name="email" class="form-control" id="email" placeholder="Email" required>
                                        <div class="help-block with-errors"></div>
                                    </div>

                                    <div class="form-group col-md-6 mb-4">
                                        <input type="text" name="phone" class="form-control" id="phone" placeholder="Phone" required>
                                        <div class="help-block with-errors"></div>
                                    </div>

                                    <div class="form-group col-md-6 mb-4">
                                        <select name="know" class="form-control" id="know">
                                            <option value="" disabled selected>How did you come to know about us?</option>
                                            <option value="Google">Google</option>
                                            <option value="Social Media">Social Media</option>
                                            <option value="Referred">Referred</option>
                                            <option value="Other">Other</option>
                                        </select>
                                    </div>

                                    <div class="form-group col-md-6 mb-4">
                                        <input type="text" name="city" class="form-control" id="city" placeholder="City" required>
                                        <div class="help-block with-errors"></div>
                                    </div>

                                    <div class="form-group col-md-12 mb-4">
                                        <textarea name="message" class="form-control" id="message" rows="3" placeholder="Message"></textarea>
                                        <div class="help-block with-errors"></div>
                                    </div>

                                    <div class="form-group col-md-6 mb-4 recaptcha">
                                        <input type="text" name="hidden_field" style="display:none;" tabindex="-1">
                                        <div class="col-12">
                                            <div class="g-recaptcha" data-theme="light" data-sitekey="6Ld3QJwrAAAAALzMTpXt5QlAHDHhcUkqtWNJVNW6"></div>
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <button type="submit" class="btn-default">Send</button>
                                        <div id="msgSubmit" class="h3 hidden"></div>
                                    </div>


                                </div>
                            </form>
                        </div>
                    </div>
                    <!-- Contact Us Form End -->
                </div>
                <!-- Contact Us Box End -->
            </div>
        </div>
    </div>
</div>
<!-- Page Contact Us End -->

<!-- Google Map Section Start -->
<div class="google-map">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <!-- Google Map IFrame Start -->
                <div class="google-map-iframe">
                    <!-- <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1168.8613995130704!2d72.86005550305934!3d19.2026155758755!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3be7b72308d181bf%3A0x18f34e6166977247!2sGundecha%20Industrial%20Estate%2C%20Kandivali%2C%20Akurli%20Industry%20Estate%2C%20Kandivali%20East%2C%20Mumbai%2C%20Maharashtra%20400101!5e1!3m2!1sen!2sin!4v1753873244732!5m2!1sen!2sin" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe> -->

                        <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d1594.050518581453!2d72.85775846709403!3d19.202064193484638!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3be7b72308ffffff%3A0xf8944227b22b50b2!2sKARAN%20TELECOM%20(Mr%20Rajnikant%20Rathod)%20-%20Kandivali!5e1!3m2!1sen!2sin!4v1755144142078!5m2!1sen!2sin" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
                <!-- Google Map IFrame End -->
            </div>
        </div>
    </div>
</div>
<!-- Google Map Section End -->

<?php include('layouts/footer.php'); ?>