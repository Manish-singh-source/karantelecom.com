<?php
$title = 'Request A Quote';
include('layouts/header.php'); ?>

<!-- Page Header Start -->
<div class="page-header dark-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-12">
                <!-- Page Header Box Start -->
                <div class="page-header-box">
                    <h1 class="text-anime-style-3" data-cursor="">Request A Quote</h1>
                    <nav class="wow fadeInUp">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="index">home </a>/ Request A Quote</li>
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
                    <div class="">
                        <!-- Section Title Start -->
                        <div class="section-title">
                            <h3 class="wow fadeInUp">Request A Quote</h3>
                            <h2 class="text-anime-style-3" data-cursor="">Tell Us What You Need</h2>
                            <p class="wow fadeInUp" data-wow-delay="0.2s">Share your requirements and we'll get back to you with a detailed estimate.</p>
                        </div>
                        <!-- Section Title End -->

                        <!-- Contact Us Form Start -->
                        <div class="">
                            <div class="contact-form">
                                <form action="send1" method="POST" data-toggle="validator" class="wow fadeInUp" data-wow-delay="0.2s">
                                    <div class="row d-flex justify-content-start">
                                        <div class="form-group col-md-4 mb-4">
                                            <input type="text" name="fullname" class="form-control" id="fullname" placeholder="Full Name" required>
                                            <div class="help-block with-errors"></div>
                                        </div>

                                        <div class="form-group col-md-4 mb-4">
                                            <input type="email" name="email" class="form-control" id="email" placeholder="Email ID" required>
                                            <div class="help-block with-errors"></div>
                                        </div>

                                        <div class="form-group col-md-4 mb-4">
                                            <input type="text" name="phone" class="form-control" id="phone" placeholder="Phone No" required>
                                            <div class="help-block with-errors"></div>
                                        </div>

                                        <div class="form-group col-md-4 mb-4">
                                            <input type="text" name="companyname" class="form-control" id="companyname" placeholder="Company Name" required>
                                            <div class="help-block with-errors"></div>
                                        </div>

                                        <div class="form-group col-md-4 mb-4">
                                            <input type="text" name="industrytype" class="form-control" id="industrytype" placeholder="Industry Type" required>
                                            <div class="help-block with-errors"></div>
                                        </div>

                                        <div class="form-group col-md-4 mb-4">
                                            <input type="text" name="budget" class="form-control" id="budget" placeholder="Budget Range" required>
                                            <div class="help-block with-errors"></div>
                                        </div>

                                        <!-- <div class="form-group col-md-4 mb-4">
                                            <select name="budget" class="form-control" id="budget" required>
                                                <option value="" disabled selected>-- Select Budget Range --</option>
                                                <option value="Under ₹5,000">Under ₹5,000</option>
                                                <option value="₹5,000 - ₹10,000">₹5,000 - ₹10,000</option>
                                                <option value="₹10,000 - ₹25,000">₹10,000 - ₹25,000</option>
                                                <option value="₹25,000 - ₹50,000">₹25,000 - ₹50,000</option>
                                                <option value="Above ₹50,000">Above ₹50,000</option>
                                            </select>
                                            <div class="help-block with-errors"></div>
                                        </div> -->

                                        <div class="form-group col-md-4 mb-4">
                                            <select name="service" class="form-control" id="service" required>
                                                <option value="" disabled selected>-- Select Service Type --</option>
                                                <option value="Buy">Buy</option>
                                                <option value="Service">Service</option>
                                                <option value="Rental">Rental</option>
                                            </select>
                                            <div class="help-block with-errors"></div>
                                        </div>

                                        <div class="form-group col-md-4 mb-4">
                                            <select name="product" class="form-control" id="product">
                                                <option value="" disabled selected>-- Select Product --</option>

                                                <optgroup label="Paper Shredders">
                                                    <option value="XP514">XP514</option>
                                                    <option value="XP516">XP516</option>
                                                    <option value="XP418">XP418</option>
                                                    <option value="XP420">XP420</option>
                                                    <option value="XP422">XP422</option>
                                                    <option value="XP426">XP426</option>
                                                </optgroup>

                                                <optgroup label="Printers & Copiers">
                                                    <option value="Hp Laser MFP 118FNW">Hp Laser MFP 118FNW</option>
                                                    <option value="Hp Laserjet MFP M7265DN">Hp Laserjet MFP M7265DN</option>
                                                    <option value="Hp Laser MFP 4104DW">Hp Laser MFP 4104DW</option>
                                                    <option value="Hp Laserjet Pro MFP M329DW">Hp Laserjet Pro MFP M329DW</option>
                                                    <option value="Hp Laserjet Pro MFP 438NDA">Hp Laserjet Pro MFP 438NDA</option>
                                                    <option value="Hp Laserjet MFP M42625DN">Hp Laserjet MFP M42625DN</option>
                                                    <option value="Pantum Laser M7105DN Mono">Pantum Laser M7105DN Mono</option>
                                                </optgroup>
                                            </select>
                                        </div>

                                        <div class="form-group col-md-4 mb-4">
                                            <select name="solution" class="form-control" id="solution">
                                                <option value="" disabled selected>-- Select Solutions --</option>
                                                <option value="Printing Solutions">Printing Solutions</option>
                                                <option value="Commercial Display Solutions">Commercial Display Solutions</option>
                                                <option value="Wireless Meeting Room Solutions">Wireless Meeting Room Solutions</option>
                                                <option value="Audio/Video Conferencing Solutions">Audio/Video Conferencing Solutions</option>
                                            </select>
                                        </div>

                                        <div class="form-group col-md-4 mb-4">
                                            <select name="know" class="form-control" id="know">
                                                <option value="" disabled selected>How did you come to know about us?</option>
                                                <option value="Google">Google</option>
                                                <option value="Social Media">Social Media</option>
                                                <option value="Referred">Referred</option>
                                                <option value="Other">Other</option>
                                            </select>
                                        </div>

                                        <div class="form-group col-md-4 mb-4">
                                            <input type="text" name="city" class="form-control" id="city" placeholder="City" required>
                                            <div class="help-block with-errors"></div>
                                        </div>

                                        <div class="form-group col-md-12 mb-5">
                                            <textarea name="message" class="form-control" id="message" rows="3" placeholder="Message" required></textarea>
                                            <div class="help-block with-errors"></div>
                                        </div>

                                        <div class="form-group col-md-6 mb-4">
                                            <input type="text" name="hidden_field" style="display:none;" tabindex="-1">
                                            <div class="col-12">
                                                <div class="g-recaptcha" data-sitekey="6Ld3QJwrAAAAALzMTpXt5QlAHDHhcUkqtWNJVNW6"></div>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <button type="submit" class="btn-default">Send Message</button>
                                            <div id="msgSubmit" class="h3 hidden"></div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <!-- Contact Us Form End -->
                    </div>
                    <!-- Contact Us Content End -->


                </div>
                <!-- Contact Us Box End -->
            </div>
        </div>
    </div>
</div>
<!-- Page Contact Us End -->

<?php include('layouts/footer.php'); ?>