    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="utf-8">
        <title>Sunny Day Solar - Home</title>
        <?php include_once "includes/header-links.php"?>
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
    </head>

    <body>

    <div class="page-wrapper bg-black">

        <!-- Preloader -->
        <div class="preloader">
            <div class="loader"></div>
        </div>

        <!-- Main Header-->
        <header class="main-header header-solar-renewable">

            <?php include_once "includes/header.php"?>
        </header>
        <!--End Main Header -->


    <?php include_once "includes/sidebar.php"?>


        <!-- Start Search Popup -->
        <div class="search-popup">
            <button class="close-search style-two"><i class="fas fa-times"></i></button>
            <button class="close-search"><i class="fas fa-arrow-up"></i></button>
            <form method="post" action="">
                <div class="form-group">
                    <input id="search1" type="search" name="search-field" value="" placeholder="Search Here" required="">
                    <button type="submit"><i class="fas fa-search"></i></button>
                </div>
            </form>
        </div>
        <!-- End Search Popup -->


        <!-- Banner Section solar-->
        <div class="banner-section-solar">
            <div class="auto-container">
                <div class="row">
                    <div class="col-xl-12">
                        <div class="banner-content-wrap">
                            <div class="banner-title">
                                <h2>POWER YOUR HOME WITH</h2>
                                <h2><img src="images/solar/circle.png" alt="circle"> SUNNY DAY SOLAR</h2>
                            </div>
                            <div class="banner-btn">
                                <a href="service">Explore Services<i class="fa-solid fa-arrow-right"></i></a>
                            </div>
                            <div class="banner-autor-info">
                                <!-- <div class="autor-img-box">
                                    <div class="author-image"><img src="images/solar/autor1.png" alt="Image"></div>
                                    <div class="author-image"><img src="images/solar/autor2.png" alt="Image"></div>
                                    <div class="autor-number">100+</div>
                                </div> -->
                                <!-- <p class="autor-desc">Satisfaction Customers</p> -->
                                <div class="banner-autor-desc">
                                    <div class="banner-icon">
                                        <img src="images/solar/banner-icon.png" alt="icon">
                                    </div>
                                    <div class="banner-desc">
                                        <p>Perth’s trusted installers for Residential & Commercial Solar, Batteries,
                                            Cleaning, and Maintenance.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--END Banner Section solar -->
        <!-- About Section one -->
        <section class="about-section-one bg-black">
            <div class="auto-container">
                <div class="row about-sec">
                    <div class="col-lg-6">
                        <div class="sec-title">
                            <div class="section-sub-title">
                                <h5 class="sub-title"><img src="images/environment/sub-title-icon.png" alt="sub-icon">About
                                    Us</h5>
                            </div>
                            <div class="section-title">
                                <h1 class="title text-anime-3 text-white">Quality Solar Solutions</h1>
                                <h1 class="title text-anime-3 text-white">For Perth Homes and</h1>
                                <h1 class="title text-anime-3 text-white">Businesses</h1>
                            </div>
                            <div class="section-desc">
                                <p>Sunny Day Solar is Perth's trusted solar installation company, dedicated to providing
                                    reliable, efficient, and sustainable solar energy solutions for residential and commercial properties.</p>
                            </div>
                            <div class="econet-button">
                                <a href="about">More About Us<i class="fa-solid fa-arrow-right"></i><span></span></a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="about-thumb mb-4">
                            <figure class="reveal mb-0"><img src="images/environment/about-thumb.png" alt="about-thumb"></figure>
                        </div>
                        <div class="about-autor-box">
                            <div class="autor-img-box">
                                <!-- <div class="author-image"><img src="images/environment/about-team-img.png" alt="Image">
                                </div>
                                <div class="author-image"><img src="images/environment/about-team-img2.png" alt="Image">
                                </div> -->
                                <div class="autor-number"></div>
                            </div>
                            <div class="autor-desc">
                                <!-- <p>Expert Members</p> -->
                            </div>
                            <!--about counter-->
                            <div class="about-counter">
                                <h3 class="counter">3</h3>
                                <span>+</span>
                                <p>Years Experience</p>
                            </div>
                            <div class="about-arrow">
                                <img src="images/environment/about-arrow-icon.png" alt="arrow-icon">
                            </div>
                        </div>
                    </div>
                    <div class="about-shape1">
                        <img src="images/environment/about-shape.png" alt="about shape">
                    </div>
                </div>
                <div class="row">
                    <div class="col-xl-4 col-lg-4 col-md-6">
                        <div class="single-about-box fade-in">
                            <div class="about-icon">
                                <img src="images/environment/about.png" alt="icon">
                            </div>
                            <div class="about-title">
                                <h1>Residential Solar<br>Installations</h1>
                            </div>
                            <div class="about-arrow">
                                <svg width="23" height="23" viewBox="0 0 23 23" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M11 23C10.1 23 9.10003 22.9 8.20003 22.6C7.70003 22.5 7.30003 21.9 7.50003 21.4C7.60003 20.9 8.20003 20.5 8.70003 20.7C11.8 21.5 15.1 20.6 17.4 18.4C20.9 14.9 20.9 9.19997 17.4 5.69998C13.9 2.19998 8.20003 2.19998 4.70003 5.69998C2.40003 7.99997 1.50003 11.3 2.40003 14.4C2.50003 14.9 2.20003 15.5 1.70003 15.6C1.20003 15.7 0.600027 15.4 0.500027 14.9C-0.599973 11.1 0.500026 6.99997 3.20003 4.19998C7.50003 -0.100024 14.5 -0.100024 18.8 4.19998C23.1 8.49997 23.1 15.5 18.8 19.8C16.7 21.9 13.9 23 11 23ZM4.00003 20C3.70003 20 3.50003 19.9 3.30003 19.7C2.90003 19.3 2.90003 18.7 3.30003 18.3L11.6 9.99997H8.00003C7.40003 9.99997 7.00003 9.59997 7.00003 8.99997C7.00003 8.39997 7.40003 7.99997 8.00003 7.99997H14C14.1 7.99997 14.3 7.99998 14.4 8.09998C14.5 8.09998 14.6 8.19998 14.7 8.29997C14.8 8.39997 14.8 8.49998 14.9 8.59998C15 8.69998 15 8.89997 15 8.99997V15C15 15.6 14.6 16 14 16C13.4 16 13 15.6 13 15V11.4L4.70003 19.7C4.50003 19.9 4.30003 20 4.00003 20Z"
                                        fill="#0C2318"/>
                                </svg>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-4 col-md-6">
                        <div class="single-about-box fade-in">
                            <div class="about-icon">
                                <img src="images/environment/about2.png" alt="icon">
                            </div>
                            <div class="about-title">
                                <h1>Commercial Solar<br>Solutions</h1>
                            </div>
                            <div class="about-arrow">
                                <svg width="23" height="23" viewBox="0 0 23 23" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M11 23C10.1 23 9.10003 22.9 8.20003 22.6C7.70003 22.5 7.30003 21.9 7.50003 21.4C7.60003 20.9 8.20003 20.5 8.70003 20.7C11.8 21.5 15.1 20.6 17.4 18.4C20.9 14.9 20.9 9.19997 17.4 5.69998C13.9 2.19998 8.20003 2.19998 4.70003 5.69998C2.40003 7.99997 1.50003 11.3 2.40003 14.4C2.50003 14.9 2.20003 15.5 1.70003 15.6C1.20003 15.7 0.600027 15.4 0.500027 14.9C-0.599973 11.1 0.500026 6.99997 3.20003 4.19998C7.50003 -0.100024 14.5 -0.100024 18.8 4.19998C23.1 8.49997 23.1 15.5 18.8 19.8C16.7 21.9 13.9 23 11 23ZM4.00003 20C3.70003 20 3.50003 19.9 3.30003 19.7C2.90003 19.3 2.90003 18.7 3.30003 18.3L11.6 9.99997H8.00003C7.40003 9.99997 7.00003 9.59997 7.00003 8.99997C7.00003 8.39997 7.40003 7.99997 8.00003 7.99997H14C14.1 7.99997 14.3 7.99998 14.4 8.09998C14.5 8.09998 14.6 8.19998 14.7 8.29997C14.8 8.39997 14.8 8.49998 14.9 8.59998C15 8.69998 15 8.89997 15 8.99997V15C15 15.6 14.6 16 14 16C13.4 16 13 15.6 13 15V11.4L4.70003 19.7C4.50003 19.9 4.30003 20 4.00003 20Z"
                                        fill="#0C2318"/>
                                </svg>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-4 col-md-6">
                        <div class="single-about-box fade-in">
                            <div class="about-icon">
                                <img src="images/environment/about3.png" alt="icon">
                            </div>
                            <div class="about-title">
                                <h1>Solar Maintenance<br>& Support</h1>
                            </div>
                            <div class="about-arrow">
                                <svg width="23" height="23" viewBox="0 0 23 23" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M11 23C10.1 23 9.10003 22.9 8.20003 22.6C7.70003 22.5 7.30003 21.9 7.50003 21.4C7.60003 20.9 8.20003 20.5 8.70003 20.7C11.8 21.5 15.1 20.6 17.4 18.4C20.9 14.9 20.9 9.19997 17.4 5.69998C13.9 2.19998 8.20003 2.19998 4.70003 5.69998C2.40003 7.99997 1.50003 11.3 2.40003 14.4C2.50003 14.9 2.20003 15.5 1.70003 15.6C1.20003 15.7 0.600027 15.4 0.500027 14.9C-0.599973 11.1 0.500026 6.99997 3.20003 4.19998C7.50003 -0.100024 14.5 -0.100024 18.8 4.19998C23.1 8.49997 23.1 15.5 18.8 19.8C16.7 21.9 13.9 23 11 23ZM4.00003 20C3.70003 20 3.50003 19.9 3.30003 19.7C2.90003 19.3 2.90003 18.7 3.30003 18.3L11.6 9.99997H8.00003C7.40003 9.99997 7.00003 9.59997 7.00003 8.99997C7.00003 8.39997 7.40003 7.99997 8.00003 7.99997H14C14.1 7.99997 14.3 7.99998 14.4 8.09998C14.5 8.09998 14.6 8.19998 14.7 8.29997C14.8 8.39997 14.8 8.49998 14.9 8.59998C15 8.69998 15 8.89997 15 8.99997V15C15 15.6 14.6 16 14 16C13.4 16 13 15.6 13 15V11.4L4.70003 19.7C4.50003 19.9 4.30003 20 4.00003 20Z"
                                        fill="#0C2318"/>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--Emd About Section one -->
        <!-- work process section solar -->
        <section class="work-process-section-solar">
            <div class="auto-container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="sec-title text-center">
                            <div class="section-sub-title">
                                <h5 class="sub-title"><img src="images/environment/sub-title-icon.png" alt="sub-icon">Working
                                    Process</h5>
                            </div>
                            <div class="section-title">
                                <h1 class="title title-anim">Our Simple 3-Step</h1>
                                <h1 class="title title-anim">Solar Installation Process</h1>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-4 col-md-6">
                        <div class="working-process-box first before-transprent after-transprent fade-in">
                            <div class="process-icon">
                                <img src="images/solar-dark/process-icon.png" alt="icon">
                                <div class="process-shape">
                                    <img src="images/environment/process-leaf.png" alt="leaf">
                                </div>
                            </div>
                            <div class="process-content">
                                <h4>Free Consultation</h4>
                                <!-- <p>We start with a comprehensive site assessment and energy audit to design the perfect solar system for your home or business needs.</p> -->
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="working-process-box after-transprent fade-in">
                            <div class="process-icon">
                                <img src="images/environment/process-icon2.png" alt="icon">
                                <div class="process-shape">
                                    <img src="images/environment/process-leaf.png" alt="leaf">
                                </div>
                            </div>
                            <div class="process-content">
                                <h4>System Installation</h4>
                                <!-- <p>Our certified technicians install your solar system with precision and care, ensuring optimal performance and compliance with all safety standards and regulations.</p> -->
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="working-process-box first before-transprent fade-in">
                            <div class="process-icon">
                                <img src="images/environment/process-icon3.png" alt="icon">
                                <div class="process-shape last">
                                    <img src="images/environment/process-leaf.png" alt="leaf">
                                </div>
                            </div>
                            <div class="process-content">
                                <h4>System Activation</h4>
                                <!-- <p>We handle all permits, grid connection, and system testing to ensure your solar system is fully operational and generating clean energy for your property.</p> -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="work-shape solar-tree">
                <img src="images/solar/work-shape.png" alt="work shape">
            </div>
        </section>
        <!-- work process section solar -->
        <!-- marquee section solar -->
        <div class="marquee-section-solar">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="marquee">
                            <div class="marquee-block">
                                <h3><span><img src="images/environment/marquee-icon.png" alt="icon"></span>SOLAR PANELS
                                </h3>
                                <h3><span><img src="images/environment/marquee-icon.png" alt="icon"></span>SOLAR INSTALLATION
                                </h3>
                                <h3><span><img src="images/environment/marquee-icon.png" alt="icon"></span>SOLAR MAINTENANCE
                                </h3>
                                <h3><span><img src="images/environment/marquee-icon.png" alt="icon"></span>SOLAR
                                    SOLUTIONS</h3>
                            </div>
                            <div class="marquee-block">
                                <h3><span><img src="images/environment/marquee-icon.png" alt="icon"></span>SOLAR PANELS
                                </h3>
                                <h3><span><img src="images/environment/marquee-icon.png" alt="icon"></span>SOLAR INSTALLATION
                                </h3>
                                <h3><span><img src="images/environment/marquee-icon.png" alt="icon"></span>SOLAR MAINTENANCE
                                </h3>
                                <h3><span><img src="images/environment/marquee-icon.png" alt="icon"></span>SOLAR
                                    SOLUTIONS</h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- marquee section solar -->
        <!-- service Section solar -->
        <section class="service-section-solar ">
            <div class="auto-container">
                <div class="row align-items-center">
                    <div class="col-lg-6">
                        <div class="sec-title">
                            <div class="section-sub-title">
                                <h5 class="sub-title"><img src="images/environment/sub-title-icon.png" alt="sub-icon">Services
                                </h5>
                            </div>
                            <div class="section-title">
                                <h1 class="title title-anim text-white">Smart, Sustainable, and</h1>
                                <h1 class="title title-anim text-white">Seamless Solar Services</h1>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="section-desc">
                            <p class="title-anim">
                            Our Perth-based team designs, installs, and maintains high-performance solar systems for homes and businesses — helping you achieve reliable energy savings and long-term support.
                            </p>
                        </div>
                        
                    </div>
                </div>
                <div class="row mb-4">
                    <div class="col-lg-12">
                        <div >
                                <p style="color:#9daaa4;" class="mt-2">
                                Pricing and offers apply to single-storey homes within Perth metro and selected WA regions. Estimates vary by property characteristics (e.g., double-storey, roof type, access). Advertised prices include applicable federal and/or state incentives (such as STCs) and are subject to confirmation following site inspection and final system design.
                                </p>
                        </div>    
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="swiper service-solar-active">
                    <div class="swiper-wrapper">
                        <div class="swiper-slide">
                            <div class="col-xl-12">
                                <div class="single-service-box">
                                    <div class="service-thumb">
                                        <figure class="reveal"><img src="images/landing-page/residential.png"
                                                                    alt="service-thumb"></figure>
                                        <div class="service-icon">
                                            <img src="images/solar/service-icon1.png" alt="icon">
                                        </div>
                                    </div>
                                    <div class="service-content">
                                        <h3 class="service-title"><a>Residential Solar</a></h3>
                                        <p>Sunny Day Solar has powered countless Perth homes with tailored residential solar
                                            systems, helping families save money and embrace sustainable living.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="col-xl-12">
                                <div class="single-service-box">
                                    <div class="service-thumb">
                                        <figure class="reveal"><img src="images/landing-page/commercial.png"
                                                                    alt="service-thumb"></figure>
                                        <div class="service-icon">
                                            <img src="images/solar/service-icon2.png" alt="icon">
                                        </div>
                                    </div>
                                    <div class="service-content">
                                        <h3 class="service-title"><a>Commercial Solar</a></h3>
                                        <p>We provide businesses with reliable commercial solar installations that cut
                                            operating costs and support a greener future.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- <div class="swiper-slide">
                            <div class="col-xl-12">
                                <div class="single-service-box">
                                    <div class="service-thumb">
                                        <figure class="reveal"><img src="images/landing-page/off-grid.png"
                                                                    alt="service-thumb"></figure>
                                        <div class="service-icon">
                                            <img src="images/solar/service-icon3.png" alt="icon">
                                        </div>
                                    </div>
                                    <div class="service-content">
                                        <h3 class="service-title"><a>Off-Grid Solar</a></h3>
                                        <p>Sunny Day Solar's off-grid solutions give you complete energy independence with
                                            reliable power, even in remote locations.</p>
                                    </div>
                                </div>
                            </div>
                        </div> -->
                        <div class="swiper-slide">
                            <div class="col-xl-12">
                                <div class="single-service-box">
                                    <div class="service-thumb">
                                        <figure class="reveal"><img src="images/landing-page/solar-battery.png"
                                                                    alt="service-thumb"></figure>
                                        <div class="service-icon">
                                            <img src="images/solar/service-icon4.png" alt="icon">
                                        </div>
                                    </div>
                                    <div class="service-content">
                                        <h3 class="service-title"><a>Solar Battery Systems</a></h3>
                                        <p>Our advanced battery systems store excess energy, ensuring uninterrupted power
                                            during outages and maximizing your solar investment.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="col-xl-12">
                                <div class="single-service-box">
                                    <div class="service-thumb">
                                        <figure class="reveal"><img src="images/landing-page/solar-panel-cleaning.png"
                                                                    alt="service-thumb"></figure>
                                        <div class="service-icon">
                                            <img src="images/solar/service-icon5.png" alt="icon">
                                        </div>
                                    </div>
                                    <div class="service-content">
                                        <h3 class="service-title"><a>Solar Panel Cleaning</a></h3>
                                        <p>With Sunny Day Solar's expert cleaning team, your panels stay spotless,
                                            performing at their best year-round.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="col-xl-12">
                                <div class="single-service-box">
                                    <div class="service-thumb ">
                                        <figure class="reveal"><img src="images/landing-page/solar-system-maintenance.png"
                                                                    alt="service-thumb"></figure>
                                        <div class="service-icon ">
                                            <img src="images/solar/service-icon6.png" alt="icon">
                                        </div>
                                    </div>
                                    <div class="service-content">
                                        <h3 class="service-title"><a>Solar System Maintenance</a></h3>
                                        <p>We offer full-service maintenance for all solar power systems, keeping your
                                            investment efficient and long-lasting.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="col-xl-12">
                                <div class="single-service-box">
                                    <div class="service-thumb">
                                        <figure class="reveal"><img src="images/landing-page/ev-charger-installation.png"
                                                                    alt="service-thumb"></figure>
                                        <div class="service-icon">
                                            <img src="images/solar/service-icon7.png" alt="icon">
                                        </div>
                                    </div>
                                    <div class="service-content">
                                        <h3 class="service-title"><a>EV Charger Installation</a></h3>
                                        <p>Sunny Day Solar makes the switch to electric vehicles easy with fast, reliable EV
                                            charger installations for homes and businesses.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="econet-service-arrow-box">
                        <button class="slider-prev" tabindex="0" aria-label="Previous slide">
                            <i class="fa-solid fa-arrow-left-long"></i>
                        </button>
                        <button class="slider-next" tabindex="0" aria-label="Next slide">
                            <i class="fa-solid fa-arrow-right-long"></i>
                        </button>
                    </div>
                </div>
            </div>
        </section>
        <!-- service Section solar -->

        <!-- why choose section one -->
        <section class="why-choose-section-one">
            <div class="auto-container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="sec-title text-center">
                            <div class="section-sub-title">
                                <h5 class="sub-title"><img src="images/environment/sub-title-icon.png" alt="sub-icon">Why
                                    Choose Us</h5>
                            </div>
                            <div class="section-title">
                                <h1 class="title text-white text-anime-3">Why Choose Sunny Day</h1>
                                <h1 class="title text-white text-anime-3">Solar for Your Home & Business</h1>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row align-items-center">
                    <div class="col-xl-6 col-lg-12">
                        <div class="why-choose-wrapper">
                            <div class="why-choose-thumb">
                                <figure class="reveal"><img src="images/environment/why-choose-thumb.png" alt="thumb">
                                </figure>

                                <!-- <div class="why-choose-counter">
                                    <div class="icon"><i class="fa-solid fa-badge-check"></i></div>
                                    <h3 class="counter">100</h3>
                                    <span>+</span>
                                    <p>Finished Works</p>
                                </div> -->
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-12">
                        <div class="why-choose-box">
                            <div class="choose-title text-white">
                                <h1 class="text-anime-3">Expert Solar Installation</h1>
                                <h1 class="text-anime-3">and Ongoing Maintenance</h1>
                            </div>
                            <div class="single-choose-box fade-in">
                                <div class="choose-wrap">
                                    <div class="choose-icon">
                                        <img src="images/environment/why-choose-item-icon.png" alt="icon">
                                    </div>
                                    <div class="title">
                                        <h2>Premium Solar Equipment</h2>
                                    </div>
                                </div>
                                <div class="choose-desc">
                                    <p>
                                    We install industry-rated tier-one solar panels and high-efficiency inverters from trusted brands to deliver reliable performance and long-term value.
                                    </p>
                                </div>
                            </div>
                            <div class="single-choose-box fade-in">
                                <div class="choose-wrap">
                                    <div class="choose-icon active">
                                        <img src="images/environment/why-choose-item-icon2.png" alt="icon">
                                    </div>
                                    <div class="title">
                                        <h2>Licensed Local Installers</h2>
                                    </div>
                                </div>
                                <div class="choose-desc">
                                    <p>
                                    Our appropriately licensed Perth-based electricians and solar technicians install every system to strict safety standards, ensuring a neat finish, optimal output, and strong energy savings.
                                    </p>
                                </div>
                            </div>
                            <div class="single-choose-box fade-in">
                                <div class="choose-wrap">
                                    <div class="choose-icon">
                                        <img src="images/environment/why-choose-item-icon3.png" alt="icon">
                                    </div>
                                    <div class="title">
                                        <h2>Warranty & Support</h2>
                                    </div>
                                </div>
                                <div class="choose-desc">
                                    <p>
                                    Enjoy comprehensive product and workmanship warranties, plus responsive after-sales support and optional performance checks to keep your system running efficiently.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="why-choose-shape1">
                    <img src="images/environment/why-choose-shape.png" alt="choose-shape">
                </div>
                <div class="why-choose-shape2">
                    <img src="images/environment/why-choose-shape2.png" alt="choose-shape2">
                </div>
            </div>
        </section>
        <!-- why choose section one -->


        <!-- testimonial section solar -->
        <!-- <section class="testimonial-section-solar">
            <div class="auto-container">
                <div class="row align-items-center">
                    <div class="col-xl-6">
                        <div class="sec-title">
                            <div class="section-sub-title">
                                <h5 class="sub-title"><img src="images/environment/sub-title-icon.png" alt="sub-icon">Testimonials
                                </h5>
                            </div>
                            <div class="section-title">
                                <h1 class="title text-white title-anim">Real Stories from Our</h1>
                                <h1 class="title text-white title-anim">Real Customers</h1>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-6">
                            <div class="section-desc">
                            <p class="title-anim">Discover why Perth homeowners and businesses trust Sunny Day Solar for their solar energy needs. Read real reviews from our satisfied customers.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="swiper testi-solar-active">
                    <div class="swiper-wrapper">
                        <div class="swiper-slide">
                            <div class="col-lg-12">
                                <div class="single-testi-box" data-cursor-text="View">
                                    <div class="testi-autor-box">
                                        
                                        <div class="testi-autor-content">
                                            <h5 class="autor-title">Jack Thompson</h5>
                                            <p class="autor-desi">Homeowner — <span>Subiaco, WA</span></p>
                                        </div>
                                    </div>
                                    <div class="testi-ratting">
                                        <div class="testi-number">
                                            <span>5.00</span>
                                        </div>
                                        <div class="ratting">
                                            <ul>
                                                <li><i class="fa-solid fa-star"></i></li>
                                                <li><i class="fa-solid fa-star"></i></li>
                                                <li><i class="fa-solid fa-star"></i></li>
                                                <li><i class="fa-solid fa-star"></i></li>
                                                <li><i class="fa-solid fa-star"></i></li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="testi-desc">
                                        <p>" Sunny Day Solar installed our 6.6kW system last year. Our electricity bills dropped from $400 to $80 monthly! The team was professional and the system looks great on our roof. "</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="col-lg-12">
                                <div class="single-testi-box" data-cursor-text="View">
                                    <div class="testi-autor-box">
                                    
                                        <div class="testi-autor-content">
                                            <h5 class="autor-title">Ben O'Connor</h5>
                                            <p class="autor-desi">Business Owner — <span>Fremantle, WA</span></p>
                                        </div>
                                    </div>
                                    <div class="testi-ratting">
                                        <div class="testi-number">
                                            <span>5.00</span>
                                        </div>
                                        <div class="ratting">
                                            <ul>
                                                <li><i class="fa-solid fa-star"></i></li>
                                                <li><i class="fa-solid fa-star"></i></li>
                                                <li><i class="fa-solid fa-star"></i></li>
                                                <li><i class="fa-solid fa-star"></i></li>
                                                <li><i class="fa-solid fa-star"></i></li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="testi-desc">
                                        <p>" Sunny Day Solar installed our 6.6kW system last year. Our electricity bills dropped from $400 to $80 monthly! The team was professional and the system looks great on our roof. "</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="col-lg-12">
                                <div class="single-testi-box" data-cursor-text="View">
                                    <div class="testi-autor-box">
                                        
                                        <div class="testi-autor-content">
                                            <h5 class="autor-title">Priya Nair</h5>
                                            <p class="autor-desi">Property Manager — <span>Joondalup, WA</span></p>
                                        </div>
                                    </div>
                                    <div class="testi-ratting">
                                        <div class="testi-number">
                                            <span>5.00</span>
                                        </div>
                                        <div class="ratting">
                                            <ul>
                                                <li><i class="fa-solid fa-star"></i></li>
                                                <li><i class="fa-solid fa-star"></i></li>
                                                <li><i class="fa-solid fa-star"></i></li>
                                                <li><i class="fa-solid fa-star"></i></li>
                                                <li><i class="fa-solid fa-star"></i></li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="testi-desc">
                                        <p>" Sunny Day Solar delivered a seamless strata-approved installation for our complex. Communication was clear, the site was tidy, and generation has exceeded estimates. "</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="col-lg-12">
                                <div class="single-testi-box" data-cursor-text="View">
                                    <div class="testi-autor-box">
                                        
                                        <div class="testi-autor-content">
                                            <h5 class="autor-title">Tom Williams</h5>
                                            <p class="autor-desi">Cafe Owner — <span>Mount Lawley, WA</span></p>
                                        </div>
                                    </div>
                                    <div class="testi-ratting">
                                        <div class="testi-number">
                                            <span>5.00</span>
                                        </div>
                                        <div class="ratting">
                                            <ul>
                                                <li><i class="fa-solid fa-star"></i></li>
                                                <li><i class="fa-solid fa-star"></i></li>
                                                <li><i class="fa-solid fa-star"></i></li>
                                                <li><i class="fa-solid fa-star"></i></li>
                                                <li><i class="fa-solid fa-star"></i></li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="testi-desc">
                                        <p>" We chose Sunny Day Solar for a rooftop system at our cafe. Install was fast, clean, and we’re saving around $500 per month on power. "</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="col-lg-12">
                                <div class="single-testi-box" data-cursor-text="View">
                                    <div class="testi-autor-box">
                                        
                                        <div class="testi-autor-content">
                                            <h5 class="autor-title">Aaliyah Murphy</h5>
                                            <p class="autor-desi">Homeowner — <span>Bayswater, WA</span></p>
                                        </div>
                                    </div>
                                    <div class="testi-ratting">
                                        <div class="testi-number">
                                            <span>5.00</span>
                                        </div>
                                        <div class="ratting">
                                            <ul>
                                                <li><i class="fa-solid fa-star"></i></li>
                                                <li><i class="fa-solid fa-star"></i></li>
                                                <li><i class="fa-solid fa-star"></i></li>
                                                <li><i class="fa-solid fa-star"></i></li>
                                                <li><i class="fa-solid fa-star"></i></li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="testi-desc">
                                        <p>" Sunny Day Solar recommended a 6.6kW package that fit our budget. Install was neat, and our quarterly bill is down more than 70%. "</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="col-lg-12">
                                <div class="single-testi-box" data-cursor-text="View">
                                    <div class="testi-autor-box">
                                        
                                        <div class="testi-autor-content">
                                            <h5 class="autor-title">Ngoc Tran</h5>
                                            <p class="autor-desi">Warehouse Manager — <span>Welshpool, WA</span></p>
                                        </div>
                                    </div>
                                    <div class="testi-ratting">
                                        <div class="testi-number">
                                            <span>5.00</span>
                                        </div>
                                        <div class="ratting">
                                            <ul>
                                                <li><i class="fa-solid fa-star"></i></li>
                                                <li><i class="fa-solid fa-star"></i></li>
                                                <li><i class="fa-solid fa-star"></i></li>
                                                <li><i class="fa-solid fa-star"></i></li>
                                                <li><i class="fa-solid fa-star"></i></li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="testi-desc">
                                        <p>" The 20kW system has cut our daytime usage significantly. Great communication, tidy work, and no downtime for operations. "</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="col-lg-12">
                                <div class="single-testi-box" data-cursor-text="View">
                                    <div class="testi-autor-box">
                                        
                                        <div class="testi-autor-content">
                                            <h5 class="autor-title">Jack Thompson</h5>
                                            <p class="autor-desi">Homeowner — <span>Subiaco, WA</span></p>
                                        </div>
                                    </div>
                                    <div class="testi-ratting">
                                        <div class="testi-number">
                                            <span>5.00</span>
                                        </div>
                                        <div class="ratting">
                                            <ul>
                                                <li><i class="fa-solid fa-star"></i></li>
                                                <li><i class="fa-solid fa-star"></i></li>
                                                <li><i class="fa-solid fa-star"></i></li>
                                                <li><i class="fa-solid fa-star"></i></li>
                                                <li><i class="fa-solid fa-star"></i></li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="testi-desc">
                                        <p>" Sunny Day Solar installed our 6.6kW system last year. Our electricity bills dropped from $400 to $80 monthly! The team was professional and the system looks great on our roof. "</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="col-lg-12">
                                <div class="single-testi-box" data-cursor-text="View">
                                    <div class="testi-autor-box">
                                        
                                        <div class="testi-autor-content">
                                            <h5 class="autor-title">Ben O'Connor</h5>
                                            <p class="autor-desi">Business Owner — <span>Fremantle, WA</span></p>
                                        </div>
                                    </div>
                                    <div class="testi-ratting">
                                        <div class="testi-number">
                                            <span>5.00</span>
                                        </div>
                                        <div class="ratting">
                                            <ul>
                                                <li><i class="fa-solid fa-star"></i></li>
                                                <li><i class="fa-solid fa-star"></i></li>
                                                <li><i class="fa-solid fa-star"></i></li>
                                                <li><i class="fa-solid fa-star"></i></li>
                                                <li><i class="fa-solid fa-star"></i></li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="testi-desc">
                                        <p>" Sunny Day Solar installed our 6.6kW system last year. Our electricity bills dropped from $400 to $80 monthly! The team was professional and the system looks great on our roof. "</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="econet-solar-arrow-box">
                        <button class="slider-prev" tabindex="0" aria-label="Previous slide">
                            <i class="fa-solid fa-arrow-left-long"></i>
                        </button>
                        <button class="slider-next" tabindex="0" aria-label="Next slide">
                            <i class="fa-solid fa-arrow-right-long"></i>
                        </button>
                    </div>
                </div>
            </div>
            <div class="testi-shape">
                <img src="images/solar/testi-shape.png" alt="shape">
            </div>
        </section> -->
        <!-- testimonial section solar -->

        <!-- contact section solar -->
        <section class="contact-section-solar index_page py-5">
            <div class="row">
                <div class="col-xl-6">
                    <div class="contact-thumb">
                        <figure class="reveal"><img src="images/solar/contact-thumb.png" alt="contact thumb"></figure>
                        <!-- <div class="contact-autor-info">
                            <div class="autor-img-box">
                                <div class="author-image"><img src="images/solar/contact-autor1.png" alt="Image"></div>
                                <div class="author-image"><img src="images/solar/contact-autor2.png" alt="Image"></div>
                                <div class="autor-number">100+</div>
                            </div>
                            <p class="autor-desc">Satisfied Perth Customers</p>
                        </div> -->
                    </div>
                </div>
                <div class="col-xl-6">
                    <?php include_once "includes/form.php"?>
                </div>
            </div>
        </section>

        <!-- contact section solar -->


        <!--brand area one-->
        <!-- <div class="brand-area-one">
            <div class="row">
                <div class="col-lg-12">
                    <div class="sec-title text-center">
                        <div class="section-sub-title">
                            <h5 class="sub-title"><img src="images/environment/sub-title-icon.png" alt="sub-icon">Best
                                Brands</h5>
                        </div>
                        <div class="section-title">
                            <h1 class="title text-anime-3">Brands We Trust & Install</h1>
                        </div>
                    </div>
                </div>
            </div>
            <div class="auto-container">
                <div class="row">
                    <div class="swiper band-active">
                        <div class="swiper-wrapper">
                            <div class="swiper-slide">
                                <div class="col-lg-12">
                                    <div class="brand-box">
                                        <div class="brand-thumb">
                                            <img src="images/brands/longi.png" alt="Longi Solar">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="col-lg-12">
                                    <div class="brand-box">
                                        <div class="brand-thumb">
                                            <img src="images/brands/qcells.png" alt="Qcells">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="col-lg-12">
                                    <div class="brand-box">
                                        <div class="brand-thumb">
                                            <img src="images/brands/fronus.png" alt="Fronius">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="col-lg-12">
                                    <div class="brand-box">
                                        <div class="brand-thumb">
                                            <img src="images/brands/sun-power.png" alt="SunPower">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="col-lg-12">
                                    <div class="brand-box">
                                        <div class="brand-thumb">
                                            <img class="huawei" src="images/brands/huawei.png" alt="Huawei">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="col-lg-12">
                                    <div class="brand-box">
                                        <div class="brand-thumb">
                                            <img src="images/brands/lg.png" alt="LG Solar">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="col-lg-12">
                                    <div class="brand-box">
                                        <div class="brand-thumb">
                                            <img src="images/brands/ja-solar.png" alt="JA Solar">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="col-lg-12">
                                    <div class="brand-box">
                                        <div class="brand-thumb">
                                            <img src="images/brands/aleo.png" alt="Aleo Solar">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="col-lg-12">
                                    <div class="brand-box">
                                        <div class="brand-thumb">
                                            <img src="images/brands/tesla.png" alt="Tesla Solar">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="col-lg-12">
                                    <div class="brand-box">
                                        <div class="brand-thumb">
                                            <img src="images/brands/good-we.png" alt="GoodWe">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="col-lg-12">
                                    <div class="brand-box">
                                        <div class="brand-thumb">
                                            <img src="images/brands/jinko.png" alt="JinkoSolar">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div> -->
        <!--brand area one-->


        <?php include_once "includes/footer.php" ?>

        <!-- Scroll To Top -->
        <div class="scroll-to-top scroll-to-target" data-target="html"><span class="fa fa-angle-up"></span></div>

        <script src="js/jquery.js"></script>
        <script src="js/popper.min.js"></script>
        <script src="js/bootstrap.min.js"></script>
        <script src="js/magnific.js"></script>
        <script src="js/wow.js"></script>
        <script src="js/appear.js"></script>
        <script src="js/swiper.min.js"></script>
        <script src="js/jquery.counterup.min.js"></script>
        <script src="js/waypoints.min.js"></script>
        <script src="js/nice-select.js"></script>
        <script src="js/gsap.min.js"></script>
        <script src="js/ScrollTrigger.min.js"></script>
        <script src="js/ScrollToPlugin.min.js"></script>
        <script src="js/ScrollSmoother.min.js"></script>
        <script src="js/SplitText.js"></script>
        <script src="js/cusor-text.js"></script>
        <script src="js/script.js"></script>

    </div>
    </body>

    </html>