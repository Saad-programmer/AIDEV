<footer class="bg-dark text-light pt-5 mt-5">
    <div class="container">
        <div class="row text-center text-md-start align-items-start">
            <div class="col-md-4 mb-4">
                <img src="icon000.png" alt="Website Logo" style="width: 150px;">
                <p>CLUB MANAGEMENT SYSTEM</p>
            </div>
            <div class="col-md-4 mb-4">
                <p>Time Zone:</p>
                <p>
                    <?php
                        date_default_timezone_set('Africa/Casablanca');
                        $current_time = date('D M d Y H:i:s \G\M\TO (T)');
                        echo $current_time;
                    ?>
                </p>
            </div>
            <div class="col-md-4 mb-4">
                <h4>Contact</h4>
                <p>
                    <i class="fa fa-map-marker-alt me-3"></i>
                    <a href="https://www.google.com/maps/search/?api=1&query=Faculty+of+Science+Ben+M'Sick,+FSBM" target="_blank">
                        Faculty Of Science BenMSICK, FSBM
                    </a>
                </p>
                <p>
                    <i class="fa fa-envelope me-3"></i>
                    <a href="mailto:communityaidev@gmail.com">communityaidev@gmail.com</a>
                </p>
                <div class="d-flex justify-content-center justify-content-md-start">
                    <a class="btn btn-outline-light btn-social me-2" href="https://www.instagram.com/aidev_communityfsbm"><i class="fab fa-instagram"></i></a>
                    <a class="btn btn-outline-light btn-social me-2" href="https://www.facebook.com/profile.php?id=61552792641869&mibextid=qi2Omg&rdid=gLS6MVUjcetn1w3k&share_url=https%3A%2F%2Fwww.facebook.com%2Fshare%2FG6KF7b56dSLF2SYh%2F%3Fmibextid%3Dqi2Omg"><i class="fab fa-facebook-f"></i></a>
                    <a class="btn btn-outline-light btn-social me-2" href="https://api.whatsapp.com/send?phone=362"><i class="fab fa-whatsapp"></i></a>
                    <a class="btn btn-outline-light btn-social me-2" href="https://www.tiktok.com/@ai.dev.community"><i class="fab fa-tiktok"></i></a>
                    <a class="btn btn-outline-light btn-social" href="https://www.linkedin.com/company/ai-dev-community/"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>
        </div>
        
        <div class="row mt-4">
            <div class="col-md-6 text-center text-md-start mb-3">
                &copy; <a class="border-bottom text-light" href="index.php">AI&DEV Community</a>, All Rights Reserved.
            </div>
            <div class="col-md-6 text-center text-md-end">
                <!-- Optionally add more footer elements here if needed -->
            </div>
        </div>
    </div>
</footer>

<script src="https://kit.fontawesome.com/a81368914c.js"></script>
<script src="js/bootstrap.bundle.js"></script>
<script src="./shared/app.js"></script>
