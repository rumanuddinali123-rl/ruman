<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <meta name="description" content="Md Ruman Hossain WevSite, Audio, Video, Photo, Android app, and Application From">
    <meta name="author" content="Md Ruman Hossain">

    <title>Md Ruman Hossain - WebSite & Application</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Unbounded:wght@300;500&display=swap" rel="stylesheet">

    <link href="bootstrap.min.css" rel="stylesheet">
    <link href="bootstrap-icons.css" rel="stylesheet">
    <link href="templatemo-barber-shop.css" rel="stylesheet">
   
    <style>
        /* 3D বাটনের স্টাইল */
        .three-d-home-button {
            position: relative;
            display: block; 
            margin: 15px 15px; 
            background-color: #A09873; 
            color: #fff !important;
            padding: 10px 5px;
            border-radius: 8px;
            text-align: center;
            text-decoration: none;
            box-shadow: 
                0 6px 0 #857D5C, 
                0 8px 8px rgba(0, 0, 0, 0.5); 
            transition: all 0.1s ease;
            font-weight: bold;
            letter-spacing: 1px;
        }

        .three-d-home-button:active {
            background-color: #e74c3c !important; 
            box-shadow: 0 0px 0 #c0392b,
                        0 4px 4px rgba(0, 0, 0, 0.4); 
            transform: translateY(6px); 
        }

        .three-d-home-button:hover {
            background-color: #B5AC89;
        }

        /* ড্রপডাউন ফিক্স ও সুন্দর স্টাইল */
        .dokan-dropdown {
            position: relative;
            z-index: 9999 !important;
        }

        .dropdown-content {
            display: none;
            position: relative;
            background-color: #f9f9f9 !important;
            min-width: 100%;
            margin: 10px 15px;
            border-radius: 8px;
            box-shadow: 0 8px 16px rgba(0,0,0,0.3);
            padding: 10px 0;
            z-index: 9999 !important;
        }

        .dropdown-content.show {
            display: block;
        }

        .dropdown-content a {
            background-color: #f9f9f9 !important;
            color: #333 !important;
            padding: 15px 20px !important;
            margin: 5px 10px;
            display: block;
            text-align: center;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
        }

        .dropdown-content a:hover {
            background-color: #A09873 !important;
            color: white !important;
        }

        /* টেমপ্লেটের কালো ওভারলে পুরোপুরি বন্ধ করা (সমস্যার মূল কারণ) */
        .sidebar::before,
        body::before,
        .section-overlay {
            display: none !important;
            opacity: 0 !important;
            visibility: hidden !important;
        }
    </style>
</head>

<body>
    <div class="container-fluid">
        <div class="row">
            <button class="navbar-toggler d-md-none collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#sidebarMenu" aria-controls="sidebarMenu" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <nav id="sidebarMenu" class="col-3 col-sm-4 col-md-4 col-lg-3 d-block sidebar p-0">
                <div class="position-sticky sidebar-sticky d-flex flex-column justify-content-center align-items-center">
                    <a class="navbar-brand" href="index.php">
                        <img src="images/rubel.png" class="logo-image img-fluid" alt="">
                    </a>

                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link click-scroll three-d-home-button" href="#section_1">Home</a>
                        </li>
        
                        <li class="nav-item">
                            <a class="nav-link click-scroll three-d-home-button" href="#section_2">Our Story</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link click-scroll three-d-home-button" href="#section_3">Services</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link click-scroll three-d-home-button" href="#section_4">Price List</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link click-scroll three-d-home-button" href="#section_5">Contact</a>
                        </li>
                        
                        <div class="nav-item dokan-dropdown">
                            <a class="nav-link click-scroll three-d-home-button dropdown-btn" href="javascript:void(0)" onclick="toggleDropdown(event, this)">
                                আমাদের দোকানসমূহ
                            </a>
                            
                            <div class="dropdown-content">
                                <a class="nav-link click-scroll dropdown-item" href="dokan_1/dokan_inbeter.html">Dokan (Electronics)</a>
                                <a class="nav-link click-scroll dropdown-item" href="dokan_2/dokan_2.html">Dokan (Fashion)</a>
                                <a class="nav-link click-scroll dropdown-item" href="dokan_3/dokan_3.html">Dokan (Books)</a>
                            </div>
                        </div>

                        <div class="nav-item idcard-dropdown">
                            <a class="nav-link click-scroll three-d-home-button dropdown-btn" href="javascript:void(0)" onclick="toggleDropdown(event, this)">
                                আমাদের আইডিকার্ডসমূহ
                                
                                </a>
                            
                            <div class="dropdown-content">
                                <a class="nav-link click-scroll dropdown-item" href="idcard/idcard.html">ID Card(1)</a>
                                <a class="nav-link click-scroll dropdown-item" href="idcard/idcardrumanali1.html">ID Card(2)</a>
                                <a class="nav-link click-scroll dropdown-item" href="idcard/idcardrumanali2.html">ID Card(3)</a>
                                <a class="nav-link click-scroll dropdown-item" href="idcard/idcardrumanali3.html">ID Card(4)</a>
                                <a class="nav-link click-scroll dropdown-item" href="idcard/idcardrumanali4.html">ID Card(5)</a>
                                <a class="nav-link click-scroll dropdown-item" href="idcard/idcardrumanali5.html">ID Card(6)</a>
                                <a class="nav-link click-scroll dropdown-item" href="idcard/idcardrumanali6.html">ID Card(7)</a>
                                <a class="nav-link click-scroll dropdown-item" href="idcard/idcardrumanali7.html">ID Card(8)</a>
                                <a class="nav-link click-scroll dropdown-item" href="idcard/idcardrumanali8.html">ID Card(9)</a>
                                <a class="nav-link click-scroll dropdown-item" href="idcard/idcardrumanali9.html">ID Card(10)</a>
                                <a class="nav-link click-scroll dropdown-item" href="idcard/idcard10.html">ID Card-11</a>
                            </div>
                        </div>

                        <li class="nav-item">
                            <a class="nav-link click-scroll three-d-home-button" href="Result-sheet/result-1.html">Result Sheet-1</a>
                            <li class="nav-item">
                            <a class="nav-link click-scroll three-d-home-button" href="Result-sheet/result-2.html">Result Sheet-2</a>
                        </li>
                        
                        <li class="nav-item">
                            <a class="nav-link click-scroll three-d-home-button" href="Media-File/video.php">Media Gallary</a>
                        </li>
                        
                        <li class="nav-item">
                            <a class="nav-link click-scroll three-d-home-button" href="WevsiteLook/index.php">Look Media Gallary</a>
                        </li>
                        
                        <li class="nav-item">
                            <a class="nav-link click-scroll three-d-home-button" href="#booking-section">From</a>
                        </li>
                        
                        <li class="nav-item">
                            <a class="nav-link click-scroll three-d-home-button" href="date-and-time/date_address.html">Date Information</a>
                        </li>
                        
                        <li class="nav-item">
                            <a class="nav-link click-scroll three-d-home-button" href="date-and-time/date_photo.html">Date of Time</a>
                        </li>
                        
                        <li class="nav-item">
                            <a class="nav-link click-scroll three-d-home-button" href="Cv-File/cv_form.html">Application From</a>
                        </li>
                    </ul>
                </div>
            </nav>
                
            <div class="col-9 col-sm-8 col-md-8 ms-sm-auto col-lg-9 p-0">
                <!-- বাকি সেকশনগুলো ঠিক আগের মতোই -->
                <section class="hero-section d-flex justify-content-center align-items-center" id="section_1">
                    <div class="container">
                        <div class="row">
                            <div class="col-lg-8 col-12">
                                <h1 class="text-white mb-lg-3 mb-4"><strong>Md Ruman <em>Hossain</em></strong></h1>
                                <p class="text-black">Md Ruman Hossain WevSite, Audio, Video, Photo, Android app, and Application From</p>
                                <br>
                                <a class="btn custom-btn custom-border-btn custom-btn-bg-white smoothscroll me-2 mb-2" href="#section_2">About Us</a>
                                <a class="btn custom-btn smoothscroll mb-2" href="#section_3">What we do</a>
                            </div>
                        </div>
                    </div>

                    <div class="custom-block d-lg-flex flex-column justify-content-center align-items-center">
                        <img src="images/vintage-chair-barbershop.jpg" class="custom-block-image img-fluid" alt="">
                        <h4><strong class="text-white">Ruman hossain ! Md Ruman Hossain.</strong></h4>
                        <a href="#booking-section" class="smoothscroll btn custom-btn custom-btn-italic mt-3">Md Ruman Hossain</a>
                    </div>
                </section>

                <section class="about-section section-padding" id="section_2">
                    <div class="container">
                        <div class="row">
                            <div class="col-lg-12 col-12 mx-auto">
                                <h2 class="mb-4">Md Ruman Hossain</h2>
                                <div class="border-bottom pb-3 mb-5">
                                    <p>Md Ruman Hossain WevSite, Audio, Video, Photo, Android app, and Application From.</p>
                                </div>
                            </div>

                            <h6 class="mb-5">Meet Babers</h6>

                            <div class="col-lg-5 col-12 custom-block-bg-overlay-wrap me-lg-5 mb-5 mb-lg-0">
                                <img src="images/barber/2rubel.jpg" class="custom-block-bg-overlay-image img-fluid" alt="">
                                <div class="team-info d-flex align-items-center flex-wrap">
                                    <p class="mb-0">Ruman</p>
                                    <ul class="social-icon ms-auto">
                                        <li class="social-icon-item"><a href="#" class="social-icon-link bi-facebook"></a></li>
                                        <li class="social-icon-item"><a href="#" class="social-icon-link bi-instagram"></a></li>
                                        <li class="social-icon-item"><a href="#" class="social-icon-link bi-whatsapp"></a></li>
                                    </ul>
                                </div>
                            </div>

                            <div class="col-lg-5 col-12 custom-block-bg-overlay-wrap mt-4 mt-lg-0 mb-5 mb-lg-0">
                                <img src="images/barber/22rubel.jpg" class="custom-block-bg-overlay-image img-fluid" alt="">
                                <div class="team-info d-flex align-items-center flex-wrap">
                                    <p class="mb-0">Ruman</p>
                                    <ul class="social-icon ms-auto">
                                        <li class="social-icon-item"><a href="#" class="social-icon-link bi-facebook"></a></li>
                                        <li class="social-icon-item"><a href="#" class="social-icon-link bi-instagram"></a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="featured-section section-padding">
                    <div class="section-overlay"></div>
                    <div class="container">
                        <div class="row">
                            <div class="col-lg-10 col-12 mx-auto">
                                <h2 class="mb-3">Md Ruman Hossain</h2>
                                <p>Md Ruman Hossain WevSite, Audio, Video, Photo, Android app, and Application From</p>
                                <strong>Md Ruman</strong>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="services-section section-padding" id="section_3">
                    <div class="container">
                        <div class="row">
                            <div class="col-lg-12 col-12">
                                <h2 class="mb-5">Md Ruman Hossain</h2>
                            </div>

                            <div class="col-lg-6 col-12 mb-4">
                                <div class="services-thumb">
                                    <img src="images/services/woman-cutting-hair-man-salon.jpg" class="services-image img-fluid" alt="">
                                    <div class="services-info d-flex align-items-end">
                                        <h4 class="mb-0">Video</h4>
                                        <strong class="services-thumb-price">$00.00</strong>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-6 col-12 mb-4">
                                <div class="services-thumb">
                                    <img src="images/services/hairdresser-grooming-their-client.jpg" class="services-image img-fluid" alt="">
                                    <div class="services-info d-flex align-items-end">
                                        <h4 class="mb-0">Audio</h4>
                                        <strong class="services-thumb-price">$00.00</strong>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-6 col-12 mb-4 mb-lg-0">
                                <div class="services-thumb">
                                    <img src="images/services/hairdresser-grooming-client.jpg" class="services-image img-fluid" alt="">
                                    <div class="services-info d-flex align-items-end">
                                        <h4 class="mb-0">Photo</h4>
                                        <strong class="services-thumb-price">$00.00</strong>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-6 col-12">
                                <div class="services-thumb">
                                    <img src="images/services/boy-getting-haircut-salon-front-view.jpg" class="services-image img-fluid" alt="">
                                    <div class="services-info d-flex align-items-end">
                                        <h4 class="mb-0">Apk</h4>
                                        <strong class="services-thumb-price">$00.00</strong>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="booking-section section-padding" id="booking-section">
                    <div class="container">
                        <div class="row">
                            <div class="col-lg-10 col-12 mx-auto">
                                <form action="save_booking.php" method="post" class="custom-form booking-form" id="bb-booking-form" role="form">
                                    <div class="text-center mb-5">
                                        <h2 class="mb-1">Application From / Booking Form</h2>
                                        <p>অনুগ্রহ করে ফর্মটি পূরণ করুন এবং আমরা দ্রুত আপনার সাথে যোগাযোগ করব</p>
                                    </div>

                                    <div class="booking-form-body">
                                        <div class="row">
                                            <div class="col-lg-6 col-12">
                                                <input type="text" name="full-name" id="bb-name" class="form-control" placeholder="Full name" required>
                                            </div>

                                            <div class="col-lg-6 col-12">
                                                <input type="tel" class="form-control" name="bb-phone" placeholder="Mobile 01X-XXX-XXXX">
                                            </div>
                                        
                                            <div class="col-lg-6 col-12">
                                                <label for="bb-time" class="form-label text-white-50">পছন্দের সময় (Time)</label>
                                                <input class="form-control" type="time" name="bb-time" id="bb-time" value="18:30" required>
                                            </div>

                                            <div class="col-lg-6 col-12">
                                                <label for="bb-file-type" class="form-label text-white-50">পছন্দের সার্ভিস (Select File/Service)</label>
                                                <select class="form-select form-control" name="bb-file-type" id="bb-file-type">
                                                    <option selected>Select File</option>
                                                    <option value="Video Song">Video Song</option>
                                                    <option value="Audio Song">Audio Song</option>
                                                    <option value="Photo">Photo</option>
                                                    <option value="Apk">Apk</option>
                                                </select>
                                            </div>

                                            <div class="col-lg-6 col-12">
                                                <label for="bb-date" class="form-label text-white-50">তারিখ (Date)</label>
                                                <input type="date" name="bb-date" id="bb-date" class="form-control" required>
                                            </div>

                                            <div class="col-lg-6 col-12">
                                                <label for="bb-number" class="form-label text-white-50">সংখ্যা (Number of People)</label>
                                                <input type="number" name="bb-number" id="bb-number" class="form-control" placeholder="Number of People" required>
                                            </div>
                                        </div>

                                        <textarea name="bb-message" rows="3" class="form-control mt-3" id="bb-message" placeholder="Comment (Optionals)"></textarea>

                                        <div class="col-lg-4 col-md-10 col-8 mx-auto">
                                            <button type="submit" class="form-control mt-4">Submit</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="price-list-section section-padding" id="section_4">
                    <div class="container">
                        <div class="row">
                            <div class="col-lg-8 col-12">
                                <div class="price-list-thumb-wrap">
                                    <div class="mb-4">
                                        <h2 class="mb-2">Md Ruman Hossain</h2>
                                        <strong>R+L $00</strong>
                                    </div>

                                    <div class="price-list-thumb">
                                        <h6 class="d-flex">Video Song <span class="price-list-thumb-divider"></span> <strong>$00.00</strong></h6>
                                    </div>
                                    <div class="price-list-thumb">
                                        <h6 class="d-flex">Audio Song <span class="price-list-thumb-divider"></span> <strong>$00.00</strong></h6>
                                    </div>
                                    <div class="price-list-thumb">
                                        <h6 class="d-flex">Photo <span class="price-list-thumb-divider"></span> <strong>$00.00</strong></h6>
                                    </div>
                                    <div class="price-list-thumb">
                                        <h6 class="d-flex">Apk <span class="price-list-thumb-divider"></span> <strong>$00.00</strong></h6>
                                    </div>
                                    <div class="price-list-thumb">
                                        <h6 class="d-flex">All / Media <span class="price-list-thumb-divider"></span> <strong>$00.00</strong></h6>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-4 col-12 custom-block-bg-overlay-wrap mt-5 mb-5 mb-lg-0 mt-lg-0 pt-3 pt-lg-0">
                                <img src="images/vintage-chair-barbershop.jpg" class="custom-block-bg-overlay-image img-fluid" alt="">
                            </div>
                        </div>
                    </div>
                </section>

                <section class="contact-section" id="section_5">
                    <div class="section-padding section-bg">
                        <div class="container">
                            <div class="row">
                                <div class="col-lg-8 col-12 mx-auto">
                                    <h2 class="text-center">Md Ruman Hossain</h2>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="section-padding">
                        <div class="container">
                            <div class="row">
                                <div class="col-lg-6 col-12">
                                    <h5 class="mb-3"><strong>Md Ruman</strong> Hossain</h5>
                                    <p class="text-white d-flex mb-1">
                                        <a href="tel: 120-240-3600" class="site-footer-link">
                                            Md Ruman Hossain WevSite, Audio, Video, Photo, Android app, and Application From
                                        </a>
                                    </p>
                                    <p class="text-white d-flex">
                                        <a href="mailto:info@yourgmail.com" class="site-footer-link"></a>
                                    </p>

                                    <ul class="social-icon">
                                        <li class="social-icon-item"><a href="#" class="social-icon-link bi-facebook"></a></li>
                                        <li class="social-icon-item"><a href="#" class="social-icon-link bi-twitter"></a></li>
                                        <li class="social-icon-item"><a href="#" class="social-icon-link bi-instagram"></a></li>
                                        <li class="social-icon-item"><a href="#" class="social-icon-link bi-youtube"></a></li>
                                        <li class="social-icon-item"><a href="#" class="social-icon-link bi-whatsapp"></a></li>
                                    </ul>
                                </div>

                                <div class="col-lg-5 col-12 contact-block-wrap mt-5 mt-lg-0 pt-4 pt-lg-0 mx-auto">
                                    <div class="contact-block">
                                        <h6 class="mb-0">
                                            <i class="custom-icon bi-shop me-3"></i>
                                            <strong>Ruman</strong>
                                            <span class="ms-auto">Md Ruman Hossain</span>
                                        </h6>
                                    </div>
                                </div>

                                <div class="col-lg-12 col-12 mx-auto mt-5 pt-5">
                                    <iframe class="google-map" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3650.123456789!2d90.123456789!3d23.123456789!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMjPCsDA3JzI5LjQiTiA5MMKwMDcnMjkuNCJF!5e0!3m2!1sen!2sbd!4v1673886261201!5m2!1sen!2sbd" width="100%" height="300" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <footer class="site-footer">
                    <div class="container">
                        <div class="row">
                            <div class="col-lg-12 col-12">
                                <h4 class="site-footer-title mb-4">Md Ruman Hossain</h4>
                            </div>

                            <div class="col-lg-4 col-md-6 col-11">
                                <div class="site-footer-thumb">
                                    <strong class="mb-1">Ruman</strong>
                                    <p>Md Ruman Hossain WevSite, Audio, Video, Photo, Android app, and Application From</p>
                                </div>
                            </div>

                            <div class="col-lg-4 col-md-6 col-11">
                                <div class="site-footer-thumb">
                                    <strong class="mb-1">Md Ruman</strong>
                                    <p>Md Ruman Hossain WevSite, Audio, Video, Photo, Android app</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </footer>
            </div>
        </div>
    </div>

    <!-- ড্রপডাউন জাভাস্ক্রিপ্ট -->
    <script>
        function toggleDropdown(event, element) {
            event.preventDefault();
            event.stopPropagation(); // বাইরের ক্লিক ইভেন্ট বন্ধ করা
            const dropdown = element.nextElementSibling;
            dropdown.classList.toggle('show');
        }

        // বাইরে ক্লিক করলে সব ড্রপডাউন বন্ধ
        document.addEventListener('click', function() {
            document.querySelectorAll('.dropdown-content.show').forEach(function(el) {
                el.classList.remove('show');
            });
        });

        // ড্রপডাউনের ভিতর ক্লিক করলে বন্ধ না হয়
        document.querySelectorAll('.dokan-dropdown').forEach(function(el) {
            el.addEventListener('click', function(e) {
                e.stopPropagation();
            });
        });
    </script>

    <!-- Bootstrap JS (যদি প্রয়োজন হয়) -->
    <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>