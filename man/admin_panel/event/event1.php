<?php
// Connect to the database
$conn = new mysqli("localhost", "root", "", "website");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Query to fetch events
$sql = "SELECT id, event_name, event_date, event_time, event_image, description, instructor, about, skill1, skill2, skill3, duration, Language, Level, ins_img FROM events";
$result = $conn->query($sql);
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>AI&DEV : Events</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Favicon -->
    <link href="img/icon.png" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600&family=Nunito:wght@600;700;800&display=swap"
        rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" integrity="sha512-iBBXm8fW90+nuLcSKlbmrPcLa0OT92xO1BIsZ+ywDWZCvqsWgccV3gFoRBv0z+8dLJgyAHIhR35VZc2oM/gI1w==" crossorigin="anonymous" />

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="/PLAT/lib/animate/animate.min.css" rel="stylesheet">
    <link href="/PLAT/lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="/PLAT/css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="/PLAT/css/style2.css" rel="stylesheet">

</head>

<body>
    <!-- Spinner Start -->
    <div id="spinner"
        class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
            <span class="sr-only">Loading...</span>
        </div>
    </div>
    <!-- Spinner End -->


    <!-- Navbar Start -->
    <nav class="navbar navbar-expand-lg bg-white navbar-light shadow sticky-top" style="padding: 0.5rem 1rem; height: 50px;">
    <a href="index.html" class="navbar-brand d-flex align-items-center px-4 px-lg-5">
            <img src="/PLAT/img/icon.png" alt="" height="200px"><span
                    style="color: #5a08dd;"></span>
        </a>
        <button type="button" class="navbar-toggler me-4" data-bs-toggle="collapse" data-bs-target="#navbarCollapse"
            style="border: none;">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarCollapse">
            <div class="navbar-nav ms-auto p-4 p-lg-0">
                <a href="/PLAT/index.php" class="nav-item nav-link active">Home</a>
                <a href="/PLAT/about.php" class="nav-item nav-link">About</a>
                <a href="/PLAT/courses.php" class="nav-item nav-link">Courses</a>
                <a href="/PLAT/man/admin_panel/event/events1.php" class="nav-item nav-link">Events</a>
                <div class="nav-item dropdown">
                    <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Pages</a>
                    <div class="dropdown-menu fade-down m-0">
                        <a href="/PLAT/team.php" class="dropdown-item">Our Team</a>
                        <a href="/PLAT/testimonial.php" class="dropdown-item">Testimonial</a>

                    </div>
                </div>
                <a href="/PLAT/contact.php" class="nav-item nav-link">Contact</a>
                <a href="/PLAT/man/login.php" class="nav-item nav-link"><i class="fa fa-user"></i></a>
                <a href="#" class="nav-item nav-link">
                    <div id="google_translate_element"></div>
                </a>
            </div>
        </div>
    </nav>
    <!-- Navbar End -->

    <!-- Header Start -->
    <div class="container-fluid bg-primary py-5 mb-5 page-header">
        <div class="container py-5">
            <div class="row justify-content-center">
                <div class="col-lg-10 text-center">
                    <h1 class="display-3 text-white animated slideInDown">Events</h1>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-center">
                            <li class="breadcrumb-item"><a class="text-white" href="index.php">Home</a></li>
                            <li class="breadcrumb-item text-white active" aria-current="page">Courses</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
    <!-- Header End -->


    <!-- Categories Start -->
    <div class="container-xxl py-5 category">
        <div class="container">
            <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
                <h6 class="section-title bg-white text-center px-3">Categories</h6>
                <h1 class="mb-5" style="color: rgba(0, 0, 255, 0.5);">Popular Topics to Explore</h1>
            </div>
            <div class="row g-2 m-2">
                <div class="col-lg-3 col-md-6  text-center">
                    <div class="content shadow p-3 mb-2 wow fadeInUp" data-wow-delay="0.3s">

                        <img src="/PLAT/img/cat1.png" class="img-fluid" alt="categories"></i>

                        <h5 class="my-2">
                            <a href="#" class="text-center">Microsoft Excel</a>
                        </h5>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6  text-center">
                    <div class="content shadow p-3 mb-2 wow fadeInUp" data-wow-delay="0.3s">

                        <img src="/PLAT/img/cat2.png" class="img-fluid" alt="categories"></i>

                        <h5 class="my-2">
                            <a href="#" class="text-center"> AWS</a>
                        </h5>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6  text-center">
                    <div class="content shadow p-3 mb-2 wow fadeInUp" data-wow-delay="0.3s">

                        <img src="/PLAT/img/cat3.png" class="img-fluid" alt="categories"></i>

                        <h5 class="my-2">
                            <a href="#" class="text-center">Python</a>
                        </h5>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6  text-center">
                    <div class="content shadow p-3 mb-2 wow fadeInUp" data-wow-delay="0.3s">

                        <img src="/PLAT/img/cat4.png" class="img-fluid" alt="categories"></i>

                        <h5 class="my-2">
                            <a href="#" class="text-center">Java</a>
                        </h5>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6  text-center">
                    <div class="content shadow p-3 mb-2 wow fadeInUp" data-wow-delay="0.3s">

                        <img src="/PLAT/img/cat5.png" class="img-fluid" alt="categories"></i>

                        <h5 class="my-2">
                            <a href="#" class="text-center">Web Design</a>
                        </h5>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6  text-center">
                    <div class="content shadow p-3 mb-2 wow fadeInUp" data-wow-delay="0.3s">

                        <img src="/PLAT/img/cat6.png" class="img-fluid" alt="categories"></i>

                        <h5 class="my-2">
                            <a href="#" class="text-center">Web Development</a>
                        </h5>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6  text-center">
                    <div class="content shadow p-3 mb-2 wow fadeInUp" data-wow-delay="0.3s">

                        <img src="/PLAT/img/cat7.png" class="img-fluid" alt="categories"></i>

                        <h5 class="my-2">
                            <a href="#" class="text-center">MySQL</a>
                        </h5>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6  text-center">
                    <div class="content shadow p-3 mb-2 wow fadeInUp" data-wow-delay="0.3s">

                        <img src="/PLAT/img/cat8.png" class="img-fluid" alt="categories"></i>

                        <h5 class="my-2">
                            <a href="#" class="text-center">UI/UX Design</a>
                        </h5>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Categories End -->




    

<!-- Events Start -->
<div class="container-xxl py-5">
    <div class="container">
        <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
            <h6 class="section-title bg-primary text-center px-3 py-1 text-white d-inline-block rounded">Our Events</h6>
            <h1 class="mb-5" style="color: #1e90ff; font-weight: bold;">Discover Exciting Upcoming Events</h1>
        </div>
        <div class="row g-4 py-2">
            <?php if ($result->num_rows > 0): ?>
                <?php while($event = $result->fetch_assoc()): ?>
                    <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                        <div class="event-item shadow border rounded overflow-hidden position-relative">
                            <div class="position-relative event-image">
                                <img src="<?php echo $event['event_image']; ?>" alt="" style="object-fit: cover; width: 100%; height: 200px;">
                                <div class="badge position-absolute top-0 start-0 m-3 px-2 py-1 bg-warning text-dark fw-bold rounded-pill"></div>
                            </div>
                            <div class="p-4">
                                <h5 class="mb-2">
                                    <a href="" class="text-dark text-decoration-none event-title">
                                        <?php echo $event['event_name']; ?>
                                    </a>
                                </h5>
                                <small class="text-muted">
                                    <i class="fa fa-calendar-alt me-2"></i><?php echo date("F j, Y", strtotime($event['event_date'])); ?> | 
                                    <i class="fa fa-clock me-2"></i><?php echo $event['event_time']; ?>
                                </small>
                                <p class="mt-3 text-secondary event-description"><?php echo substr($event['description'], 0, 100); ?>...</p>
                            </div>
                            <div class="d-flex align-items-center bg-light p-3 border-top">
                                <img src="<?php echo $event['ins_img']; ?>" alt="Instructor" class="rounded-circle me-2" style="width: 40px; height: 40px;">
                                <span class="text-muted small"><?php echo $event['instructor']; ?></span>
                            </div>
                            <div class="d-flex justify-content-between p-3 border-top">
                                <span><i class="fa fa-user-alt me-2"></i><?php echo $event['Level']; ?></span>
                                <span><i class="fa fa-language me-2"></i><?php echo $event['Language']; ?></span>
                                <span><i class="fa fa-clock me-2"></i><?php echo $event['duration']; ?></span>
                            </div>
                            <div class="d-flex justify-content-between p-3 bg-primary text-white border-top">
                                <span class="fw-light"><?php echo $event['skill1']; ?>, <?php echo $event['skill2']; ?>, <?php echo $event['skill3']; ?></span>
                                <a href="" class="text-white text-decoration-none fw-bold">Learn More 
                                    <i class="fa fa-chevron-right ms-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p class="text-center">No events available at the moment.</p>
            <?php endif; ?>
        </div>
    </div>
</div>
<!-- Events End -->



<style>
    /* Section title styling */
.section-title {
    background-color: #1e90ff;
    color: #fff;
    font-weight: bold;
    border-radius: 5px;
}

/* Event item styling */
.event-item {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.event-item:hover {
    transform: scale(1.03);
    box-shadow: 0px 8px 15px rgba(0, 0, 0, 0.15);
}

.event-image img {
    border-top-left-radius: 5px;
    border-top-right-radius: 5px;
}

/* Event title link styling */
.event-title:hover {
    color: #1e90ff;
    text-decoration: underline;
}

/* Event description text */
.event-description {
    font-size: 0.9rem;
    color: #6c757d;
}

/* Instructor badge */
.badge {
    font-size: 0.75rem;
    padding: 0.3rem 0.5rem;
}

/* Hover effect for 'Learn More' link */
.bg-primary a:hover {
    text-decoration: underline;
    color: #f8f9fa !important;
}

/* Responsive styling */
@media (max-width: 768px) {
    .event-item {
        margin-bottom: 20px;
    }

    .event-image img {
        height: 180px;
    }
}

</style>


    <!-- Footer Start -->
    <div class="container-fluid bg-dark text-light footer pt-5 mt-5 wow fadeIn" data-wow-delay="0.1s">
        <div class="container py-5">
            <div class="row g-5">
                <div class="col-lg-4 col-md-6">
                    <h4 class="text-white mb-3">Quick Link</h4>
                    <p><a class="text-light" href="about.php">About Us</a></p>
                    <p><a class="text-light" href="contact.php">Contact Us</a></p>
                    <p><a class="text-light" href="">Privacy Policy</a></p>
                    <p><a class="text-light" href="">Terms & Condition</a></p>
                    <p><a class="text-light" href="">FAQs & Help</a></p>
                </div>
                <div class="col-lg-4 col-md-6">
                    <h4 class="text-white mb-3">Contact</h4>
                    <p class="mb-2">
                        <i class="fa fa-map-marker-alt me-3"></i>
                        <a href="https://www.google.com/maps/search/?api=1&query=Faculty+of+Science+Ben+M'Sick,+FSBM" target="_blank">
                            Faculty Of Science BenMSICK, FSBM</a>
                    </p>
                    <p class="mb-2">
                        <i class="fa fa-envelope me-3"></i>
                        <a href="mailto:communityaidev@gmail.com">communityaidev@gmail.com</a>
                    </p>
                    <div class="d-flex pt-2">
                        <a class="btn btn-outline-light btn-social" href="https://www.instagram.com/aidev_communityfsbm"><i class="fab fa-instagram"></i></a>
                        <a class="btn btn-outline-light btn-social" href="https://www.facebook.com/profile.php?id=61552792641869&mibextid=qi2Omg&rdid=gLS6MVUjcetn1w3k&share_url=https%3A%2F%2Fwww.facebook.com%2Fshare%2FG6KF7b56dSLF2SYh%2F%3Fmibextid%3Dqi2Omg"><i class="fab fa-facebook-f"></i></a>
                        <a class="btn btn-outline-light btn-social" href="https://api.whatsapp.com/send?phone=362"><i class="fab fa-whatsapp"></i></a>
                        <a class="btn btn-outline-light btn-social" href="https://www.tiktok.com/@ai.dev.community"><i class="fab fa-tiktok "></i></a>
                        <a class="btn btn-outline-light btn-social" href="https://www.linkedin.com/company/ai-dev-community/"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
    <h4 class="text-white mb-3">Subscribe to our Newsletter</h4>
    <p>Subscribe now and join our growing community of learners committed to lifelong education!</p>
    <div class="position-relative mx-auto" style="max-width: 400px;">
        <form action="https://YOUR-SUBSCRIPTION-ENDPOINT" method="POST" id="newsletter-form">
            <input class="form-control border-0 w-100 py-3 ps-4 pe-5" type="email"
                   placeholder="Your email" name="EMAIL" required>
            <button type="submit" class="btn btn-primary py-2 position-absolute top-0 end-0 mt-2 me-2">Subscribe</button>
        </form>
    </div>
</div>

            </div>
        </div>
        <div class="container">
            <div class="copyright">
                <div class="row">
                    <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                        &copy; <a class="border-bottom" href="index.php">AI&DEV Community</a>, All Right Reserved.

                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Footer End -->



    <!-- Back to Top -->
    <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>


    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="/PLAT/lib/wow/wow.min.js"></script>
    <script src="/PLAT/lib/easing/easing.min.js"></script>
    <script src="/PLAT/lib/waypoints/waypoints.min.js"></script>
    <script src="/PLAT/lib/owlcarousel/owl.carousel.min.js"></script>

    <!-- Template Javascript -->
    <script src="/PLAT/js/main.js"></script>
</body>

</html>