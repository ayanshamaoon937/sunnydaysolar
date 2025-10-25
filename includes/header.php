<!-- Header Lower -->
<div class="header-lower">
            <!-- Main box -->
            <div class="main-box">
                <div class="logo-box">
                    <div class="logo">
                        <a href="index"><img src="images/logo.png" alt="" title="econet"></a>
                    </div>
                </div>

                <!--Nav Box-->
                <div class="nav-outer">

                    <nav class="nav main-menu">
                        <ul class="navigation">

                            <li><a href="index">Home</a></li>
                            <li><a href="about">About Us</a></li>
                            <li><a href="service">Services</a></li>
                        </ul>
                    </nav>
                    <!-- Main Menu End-->

                    <div class="outer-box">
                        <div class="menu-btn">
                            <a href="contact" class="theme-btn btn-style-one"><span
                                        class="btn-title">Get a Quote <i class="fa-solid fa-arrow-right"></i></span></a>
                        </div>

                        <!-- Mobile Nav toggler -->
                        <div class="mobile-nav-toggler"><span class="icon lnr-icon-bars"></span></div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Header Lower -->

        <!-- Mobile Menu  -->
        <div class="mobile-menu">
            <div class="menu-backdrop"></div>

            <!--Here Menu Will Come Automatically Via Javascript / Same Menu as in Header-->
            <nav class="menu-box">
                <div class="upper-box">
                    <div class="nav-logo">
                        <a href="index"><img src="images/logo-white.png" alt=""></a>
                    </div>
                    <div class="close-btn"><i class="icon fa fa-times"></i></div>
                </div>

                <ul class="navigation clearfix">
                    <!--Keep This Empty / Menu will come through Javascript-->
                    <li id="mobile-contact-link"><a href="contact">Contact</a></li>
                </ul>
                <ul class="contact-list-one">
                    <li>
                        <!-- Contact Info Box -->
                        <div class="contact-info-box">
                            <i class="icon lnr-icon-phone-handset"></i>
                            <span class="title">Call Now</span>
                            <a href="tel:+61406393776">+61 406 393 776</a>
                        </div>
                    </li>
                    <li>
                        <!-- Contact Info Box -->
                        <div class="contact-info-box">
                            <span class="icon lnr-icon-envelope1"></span>
                            <span class="title">Send Email</span>
                            <a href="mailto:Sunnydaysolar22@gmail.com">Sunnydaysolar22@gmail.com</a>
                        </div>
                    </li>
                    <li>
                        <!-- Contact Info Box -->
                        <div class="contact-info-box">
                            <span class="icon lnr-icon-clock"></span>
                            <span class="title">Working Hours</span> Mon - Sat 8:00 - 6:30, Sunday - CLOSED
                        </div>
                    </li>
                </ul>


                <ul class="social-links">
                    <li><a target="_blank"  href="https://www.facebook.com/share/166fW2CKfJ/?mibextid=wwXIfr"><i class="fab fa-facebook-f"></i></a></li>
                    <li><a target="_blank" href="https://www.instagram.com/sunnydaysolar23?igsh=MXdtcDhzNTI3YzYzbQ=="><i class="fab fa-instagram"></i></a></li>
                </ul>
            </nav>
        </div>
        <!-- End Mobile Menu -->

        <script>
        (function() {
            // Ensure Contact link appears at the end after JS populates the menu
            function moveContactToEnd() {
                var nav = document.querySelector('.mobile-menu .navigation');
                var contact = document.getElementById('mobile-contact-link');
                if (nav && contact) {
                    nav.appendChild(contact);
                }
            }
            document.addEventListener('DOMContentLoaded', moveContactToEnd);
            // Also try after a tick in case the menu is populated asynchronously
            setTimeout(moveContactToEnd, 300);
        })();
        </script>


        <!-- Sticky Header  -->
        <div class="sticky-header">
            <div class="auto-container">
                <div class="inner-container">
                    <!--Logo-->
                    <div class="logo">
                        <a href="index"><img src="images/logo.png" alt=""></a>
                    </div>

                    <!--Right Col-->
                    <div class="nav-outer">
                        <!-- Main Menu -->
                        <nav class="main-menu">
                            <div class="navbar-collapse show collapse clearfix d-flex align-items-center ">
                                <ul class="navigation clearfix">
                                    <!--Keep This Empty / Menu will come through Javascript-->
                                </ul>
                                <div class="outer-box">
                                    <div class="menu-btn">
                                        <a href="contact" class="theme-btn btn-style-one"><span class="btn-title">Get a Quote <i
                                                        class="fa-solid fa-arrow-right"></i></span></a>
                                    </div>

                                    <!-- Mobile Nav toggler -->
                                    <div class="mobile-nav-toggler"><span class="icon lnr-icon-bars"></span></div>
                                </div>
                            </div>
                        </nav>
                        <!-- Main Menu End-->

                        <!--Mobile Navigation Toggler-->
                        <div class="mobile-nav-toggler"><span class="icon lnr-icon-bars"></span></div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Sticky Menu -->