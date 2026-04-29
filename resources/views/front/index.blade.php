<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <title>VSAHHA - Virtual Sahha Solutions</title>
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="VSahha is an Irish company founded to make Telehealth accessible for all.">
    <meta name="keywords" content="Telemedicine, Medical Records Management, Online Appointments, Remote Healthcare, Virtual Consultations">
    <meta name="author" content="designet web agency">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <!-- Favicon -->
    <link rel="shortcut icon" href="{{ asset('assets/images/favicon.ico') }}">

    <!-- CSS -->
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
    <link href="{{ asset('assets/libs/tiny-slider/tiny-slider.css') }}" rel="stylesheet">

    <link href="{{ asset('assets/libs/@iconscout/unicons/css/line.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('assets/libs/@mdi/font/css/materialdesignicons.min.css') }}" rel="stylesheet" type="text/css">

    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/app.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/custom.min.css') }}">

    <style>
        body {
            overflow-x: hidden;
        }

        .rbk_Sign_up {
            color: #fff;
            background-color: #45a6a8;
            border-color: #45a6a8;
            padding: 8px 20px;
            border-radius: 5px;
            box-shadow: 6px 5px 9px -1px gainsboro;
        }

        .rbk_Sign_in {
            color: #45a6a8;
            background-color: #fff;
            border: 1px solid #45a6a8;
            padding: 8px 20px;
            border-radius: 5px;
            box-shadow: 6px 5px 9px -1px gainsboro;
            margin-right: 5px;
        }

        .rbk_icons {
            width: 70px;
            display: inline-block;
        }

        .rbk_paddingTopBottom {
            padding-top: 20px;
            padding-bottom: 20px;
        }

        .rbk_logoFooter {
            width: 180px;
            max-width: 100%;
        }

        .hero-section {
            padding: 120px 0 80px;
        }

        .hero-title {
            font-size: 52px;
            font-weight: 700;
            line-height: 1.2;
            color: #0f172a;
        }

        .hero-title .text-main {
            color: #45a6a8;
        }

        .hero-text {
            font-size: 18px;
            color: #64748b;
            line-height: 1.8;
            margin-top: 25px;
        }

        .main-btn {
            background-color: #45a6a8;
            color: #fff;
            border: 1px solid #45a6a8;
            border-radius: 8px;
            padding: 12px 24px;
            display: inline-block;
            text-decoration: none;
            font-weight: 600;
            margin-top: 25px;
        }

        .main-btn:hover {
            background-color: #378a8c;
            color: #fff;
        }

        .section-title {
            font-size: 36px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 15px;
        }

        .section-text {
            color: #64748b;
            font-size: 17px;
            line-height: 1.8;
        }

        .service-card {
            background: #fff;
            border-radius: 16px;
            padding: 30px 20px;
            text-align: center;
            box-shadow: 0 8px 25px rgba(0,0,0,0.06);
            height: 100%;
            transition: 0.3s;
        }

        .service-card:hover {
            transform: translateY(-5px);
        }

        .service-card h5 {
            margin-top: 18px;
            font-weight: 700;
            color: #0f172a;
        }

        .service-card p {
            color: #64748b;
            margin-top: 12px;
            line-height: 1.7;
        }

        .icon-box img {
            width: 70px;
            height: 70px;
            object-fit: contain;
        }

        .light-bg {
            background: #f8fafc;
        }

        .footer-dark {
            background: #111827;
            color: #cbd5e1;
        }

        .footer-dark h5 {
            color: #fff;
            margin-bottom: 20px;
            font-weight: 700;
        }

        .footer-dark a {
            color: #cbd5e1;
            text-decoration: none;
        }

        .footer-dark a:hover {
            color: #fff;
        }

        .hero-image,
        .section-image {
            max-width: 100%;
            height: auto;
        }

        .stats-section {
            background: #4f46e5;
            color: #fff;
            padding: 90px 0;
        }

        .stats-box h2 {
            font-size: 52px;
            font-weight: 800;
            color: #fff;
        }

        .stats-box p {
            color: #e5e7eb;
            margin: 0;
        }

        .contact-box {
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            padding: 30px;
        }

        .form-control {
            min-height: 48px;
            border-radius: 8px;
        }

        textarea.form-control {
            min-height: 120px;
        }

        .top-space {
            margin-top: 70px;
        }

        @media (max-width: 991px) {
            .hero-title {
                font-size: 36px;
            }
            .hero-section {
                padding: 90px 0 50px;
            }
        }
    </style>
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg bg-white shadow-sm fixed-top">
        <div class="container">
            <a class="navbar-brand" href="/">
                <img src="{{ asset('assets/images/logo-light.png') }}" alt="logo" style="height:60px;">
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav ms-auto align-items-lg-center">
                    <li class="nav-item"><a class="nav-link fw-semibold" href="/">Home</a></li>
                    <li class="nav-item"><a class="nav-link fw-semibold" href="/about">About Us</a></li>
                    <li class="nav-item"><a class="nav-link fw-semibold" href="/industrie">Who we serve?</a></li>
                    <li class="nav-item"><a class="nav-link fw-semibold" href="/service">Services</a></li>
                    <li class="nav-item"><a class="nav-link fw-semiboold" href="{{ route('contact.create') }}">Contact</a></li>
                    <li class="nav-item">
    <a class="nav-link fw-semibold" href="{{ route('prescription.create') }}">Prescription </a></li>
    <li>
    <a href="{{ route('front.doctors') }}">Doctor</a>
</li>
        
  
                </ul>
            </div>
        </div>
    </nav>
    <div style="margin-top:100px;">
      @yield('content')
</div>
    <!-- Hero -->
   

  
    <!-- How it works -->
    <section class="py-5 light-bg" id="howitwork">
        <div class="container py-4">
            <div class="text-center mb-5" data-aos="fade-up">
                <h2 class="section-title">How It Work?</h2>
                <p class="section-text">
                    Discover our simple and efficient process. Seamlessly connect patients, doctors,
                    and insurers for a streamlined telemedicine experience.
                </p>
            </div>

            <div class="row align-items-center g-4">
                <div class="col-lg-5 text-center" data-aos="fade-right">
                    <img src="{{ asset('assets/images/illustrator-1.png') }}" class="section-image" alt="how it works">
                </div>

                <div class="col-lg-7" data-aos="fade-left">
                    <h3 class="section-title" style="font-size:30px;">Virtual Sahha Solutions for Insurers</h3>
                    <p class="section-text">
                        The optimized solution for insurers. Simplify and enhance remote medical care for your
                        policyholders with ease and efficiency.
                    </p>

                    <ul class="list-unstyled mt-4">
                        <li class="mb-2"><i class="uil uil-check-circle text-primary me-2"></i> Elevating Care, Ensuring Security</li>
                        <li class="mb-2"><i class="uil uil-check-circle text-primary me-2"></i> Innovative Health Vision, Stronger Protection</li>
                        <li class="mb-2"><i class="uil uil-check-circle text-primary me-2"></i> Delivering Advanced Care, Securing Tomorrow</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Demo + Form -->
    <section class="py-5">
        <div class="container py-4">
            <div class="row align-items-center g-4">
                <div class="col-lg-7" data-aos="fade-right">
                    <h3 class="section-title">Book Demo with <span style="color:#45a6a8;">Vsahha.</span></h3>
                    <p class="section-text">
                        Provide us with a quarter of an hour, and we will demonstrate how Virtual Sahha Solutions
                        has the capability to link your clientele with actual medical professionals in less than a minute.
                    </p>

                    <ul class="list-unstyled mt-4">
                        <li class="mb-2"><i class="uil uil-check-circle text-primary me-2"></i> Facilitate seamless connectivity for your customers with local health experts</li>
                        <li class="mb-2"><i class="uil uil-check-circle text-primary me-2"></i> Enhance possibilities for interaction and foster customer loyalty</li>
                        <li class="mb-2"><i class="uil uil-check-circle text-primary me-2"></i> Engage with your customers at their existing touchpoints</li>
                    </ul>
                </div>

               
            </div>
        </div>
    </section>

    <!-- Services -->
    <section class="py-5 light-bg">
        <div class="container py-4">
            <div class="text-center mb-5" data-aos="fade-up">
                <h2 class="section-title">Our Services</h2>
                <p class="section-text">
                    Our telehealth platform offers a variety of services and interfaces, simplifying
                    the setup of your virtual care services.
                </p>
            </div>

            <div class="row g-4">
                <div class="col-lg-4 col-md-6" data-aos="fade-up">
                    <div class="service-card">
                        <div class="icon-box">
                           <img src="{{ asset('assets/images/video.consulting.png') }}">
                        </div>
                        <h5>Micro Consultations</h5>
                        <p>Instant micro consultations are accessible directly through popular messaging apps or via your existing customer app.</p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
                    <div class="service-card">
                        <div class="icon-box">
                           <img src="{{ asset('assets/images/video.consulting.png') }}">
                        </div>
                        <h5>Video Consultations</h5>
                        <p>Provide your customers with the additional engagement of a video consultation that is both secure and of high quality.</p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
                    <div class="service-card">
                        <div class="icon-box">
                            <img src="{{ asset('assets/images/Voice Consultations.png') }}">
                        </div>
                        <h5>Voice Consultations</h5>
                        <p>Engage in direct conversation with a certified doctor or another healthcare expert.</p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6" data-aos="fade-up">
                    <div class="service-card">
                        <div class="icon-box">
                               <img src="{{ asset('assets/images/Medication Prescriptions.png') }}">
                        </div>
                        <h5>Medication Prescriptions</h5>
                        <p>Fast, secure, and convenient. Our AI platform rapidly matches each request with the appropriate physician.</p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
                    <div class="service-card">
                        <div class="icon-box">
                           <img src="{{ asset('assets/images/Mental Health Review.png') }}">
                        </div>
                        <h5>Mental Health Review</h5>
                        <p>Eliminate obstacles to providing mental health support for your clients with evidence-based techniques.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Steps -->
    <section class="py-5">
        <div class="container py-4">
            <div class="text-center mb-5" data-aos="fade-up">
                <h2 class="section-title">Simple Steps to Virtual Consultations</h2>
                <p class="section-text">
                    Feel free to use this description to convey the idea of an uncomplicated process for virtual consultations.
                </p>
            </div>

            <div class="row align-items-center g-4">
                <div class="col-lg-6 text-center" data-aos="fade-right">
                    <img src="{{ asset('assets/images/illustrator-1.png') }}" class="section-image" alt="">
                </div>

                <div class="col-lg-6" data-aos="fade-left">
                    <div class="accordion" id="stepsAccordion">
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#step1">
                                    Online Registration
                                </button>
                            </h2>
                            <div id="step1" class="accordion-collapse collapse show" data-bs-parent="#stepsAccordion">
                                <div class="accordion-body">The patient registers on the platform by providing basic information and creating a personal account.</div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#step2">
                                    Appointment Scheduling
                                </button>
                            </h2>
                            <div id="step2" class="accordion-collapse collapse" data-bs-parent="#stepsAccordion">
                                <div class="accordion-body">The patient selects a suitable date and time for the online consultation by checking the doctors' availability.</div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#step3">
                                    Preparation
                                </button>
                            </h2>
                            <div id="step3" class="accordion-collapse collapse" data-bs-parent="#stepsAccordion">
                                <div class="accordion-body">The patient is guided to prepare everything needed for the consultation, such as symptoms and questions.</div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#step4">
                                    Online Consultation
                                </button>
                            </h2>
                            <div id="step4" class="accordion-collapse collapse" data-bs-parent="#stepsAccordion">
                                <div class="accordion-body">During the appointment, the patient logs into the platform and meets the doctor via video.</div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#step5">
                                    Diagnosis and Treatment Plan
                                </button>
                            </h2>
                            <div id="step5" class="accordion-collapse collapse" data-bs-parent="#stepsAccordion">
                                <div class="accordion-body">The doctor provides a diagnosis, discusses the recommended treatment plan, and prescribes medications if necessary.</div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#step6">
                                    Follow-up and Reports
                                </button>
                            </h2>
                            <div id="step6" class="accordion-collapse collapse" data-bs-parent="#stepsAccordion">
                                <div class="accordion-body">If necessary, the doctor can track the patient's progress through the platform.</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats -->
    <section class="stats-section">
        <div class="container">
            <div class="row align-items-center g-4">
                <div class="col-lg-6">
                    <h3 class="fw-bold text-white mb-3">Insurers</h3>
                    <p class="text-light">
                        For virtual healthcare consultations, Vsahha has insurance carriers covered, enhancing
                        positive customer engagement while reducing claims costs.
                    </p>
                </div>

                <div class="col-lg-6">
                    <div class="row text-center">
                        <div class="col-6 stats-box">
                            <h2>101M</h2>
                            <p>Insured Customers</p>
                        </div>
                        <div class="col-6 stats-box">
                            <h2>2%</h2>
                            <p>Clients Satisfaction</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="py-5 light-bg">
        <div class="container py-4 text-center">
            <h2 class="section-title">Deliver the advantages of telemedicine to your customers</h2>
            <p class="section-text mb-4">
                Get in touch with us to explore how Virtual Sahha Solutions is eliminating obstacles to the utilization of telehealth.
            </p>
            <a href="/contact" class="main-btn"><i class="uil uil-phone"></i> Contact us</a>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer-dark pt-5">
        <div class="container">
            <div class="row gy-4">
                <div class="col-lg-4">
                    <img src="{{ asset('assets/images/vss-logo.png') }}" class="rbk_logoFooter mb-3" alt="">
                    <p>
                        VSahha is an Irish/Tunisian company founded to make Telehealth accessible for all.
                        A solution that connects health professionals and patients no matter where they are.
                    </p>
                </div>

                <div class="col-lg-2 col-md-4">
                    <h5>Company</h5>
                    <ul class="list-unstyled">
                        <li><a href="/about">About us</a></li>
                        <li><a href="/industrie">Industries</a></li>
                        <li><a href="/service">Solutions</a></li>
                        <li><a href="/contact">Contact</a></li>
                    </ul>
                </div>

                <div class="col-lg-3 col-md-4">
                    <h5>Useful Links</h5>
                    <ul class="list-unstyled">
                        <li><a href="#">Documentation</a></li>
                        <li><a href="#">FAQ</a></li>
                        <li><a href="#">Terms and Conditions</a></li>
                    </ul>
                </div>

                <div class="col-lg-3 col-md-4">
                    <h5>Newsletter</h5>
                    <p>Sign up and receive the latest tips via email.</p>
                    <form>
                        <div class="mb-3">
                            <input type="email" class="form-control" placeholder="Email">
                        </div>
                        <button type="submit" class="main-btn w-100 text-center">Subscribe</button>
                    </form>
                </div>
            </div>

            <hr class="border-secondary my-4">

            <div class="d-md-flex justify-content-between align-items-center pb-4">
                <p class="mb-2 mb-md-0">© <script>document.write(new Date().getFullYear())</script> VSahha.</p>
                <div>
                    <img src="{{ asset('assets/images/payments/american-ex.png') }}" class="me-2" style="height:24px;" alt="">
                    <img src="{{ asset('assets/images/payments/discover.png') }}" class="me-2" style="height:24px;" alt="">
                    <img src="{{ asset('assets/images/payments/master-card.png') }}" class="me-2" style="height:24px;" alt="">
                    <img src="{{ asset('assets/images/payments/paypal.png') }}" class="me-2" style="height:24px;" alt="">
                    <img src="{{ asset('assets/images/payments/visa.png') }}" style="height:24px;" alt="">
                </div>
            </div>
        </div>
    </footer>

    <!-- JS -->
    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script>
        AOS.init();
    </script>

    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/libs/tiny-slider/min/tiny-slider.js') }}"></script>
    <script src="{{ asset('assets/libs/feather-icons/feather.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugins.init.js') }}"></script>
    <script src="{{ asset('assets/js/app.js') }}"></script>
</body>
</html>