<?php include 'config/header.php'; ?>
<?php include 'config/navbar.php'; ?>

<link rel="stylesheet" href="/conference-website/assets/css/index.css">
<script src="assets/js/timeout.js"></script>

<main class="container">

    <section class="home">
        <div class="container home-content">

            <span class="home-label">
                SCIENCE & TECHNOLOGY CONFERENCE
            </span>

            <h1>
                Exploring the future Through
                <span>Science & Technology</span>
            </h1>

            <p>
                Join us with researchers, academics,
                and students to share ideas and
                discover scientific innovations.
            </p>

            <div class="home-info">
                <div id="conference">
                    <i class="fa-regular fa-calendar"></i>
                    Conference dates coming soon
                </div>

                <div id="venue">
                    <i class="fa-solid fa-location-dot"></i>
                    Conference venue coming soon
                </div>
            </div>

            <a href="/conference-website/php/register.php"
               class="register-btn">
                Register Now →
            </a>

        </div>
    </section>

    <section class="countdown-section">
        <div class="container">

            <h2 id="countdown-title">Conference Starts In</h2>

            <div class="countdown" id="countdown">

                <div class="countdown-box">
                    <h3 id="days">00</h3>
                    <span>Days</span>
                </div>

                <div class="countdown-box">
                    <h3 id="hours">00</h3>
                    <span>Hours</span>
                </div>

                <div class="countdown-box">
                    <h3 id="minutes">00</h3>
                    <span>Minutes</span>
                </div>

                <div class="countdown-box">
                    <h3 id="seconds">00</h3>
                    <span>Seconds</span>
                </div>

            </div>

        </div>
    </section>

    <section class="about-preview">
        <div class="container">

            <div class="section-heading">
                <span>ABOUT THE EVENT</span>
                <h2>Discover Our Conference</h2>

                <p>
                    A scientific event dedicated to research,
                    innovation and knowledge sharing.
                </p>
            </div>

            <div class="features">

                <div class="feature-card">

                    <img src="/conference-website/assets/imgs/research.png"
                        alt="Scientific Research">

                    <h3>Scientific Research</h3>

                    <p>
                        Discover recent research and scientific
                        developments.
                    </p>

                </div>

                <div class="feature-card">

                    <img src="/conference-website/assets/imgs/innovation.png"
                        alt="Innovation">

                    <h3>Innovation</h3>

                    <p>
                        Explore innovative ideas and emerging
                        technologies.
                    </p>

                </div>

                <div class="feature-card">

                    <img src="/conference-website/assets/imgs/networking.png"
                        alt="Networking">

                    <h3>Networking</h3>

                    <p>
                        Connect with researchers, students
                        and professionals.
                    </p>

                </div>

            </div>

            <div class="about-link">
                <a href="/conference-website/php/about.php">
                    Learn More About Us →
                </a>
            </div>

        </div>
    </section>

    <section class="cta-section">
        <div class="container">

            <h2>Be Part of Scientific Innovation</h2>

            <p>
                Join the opportunity to participate
                in this scientific conference.
            </p>

            <a href="/conference-website/php/register.php"
               class="register-btn">
                Join the Conference
            </a>

        </div>
    </section>

</main>

<?php include 'config/footer.php'; ?>