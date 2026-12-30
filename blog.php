<?php require_once('blog-data.php'); ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <!-- ========== Meta Tags ========== -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Expert ENT health insights, patient guides, and ear, nose, and throat care articles from Dr. Arun Goel in Meerut.">
    <meta name="Title" content="Health Blog - Dr. Arun Goel | ENT Specialist in Meerut">

    <!-- ========== Page Title ========== -->
    <title>Health Blog | Dr. Arun Goel - ENT Specialist in Meerut</title>

    <?php include('header-link.php'); ?>

    <style>
        /* Hero Section matching reference layout */
        .blog-hero-section {
            position: relative;
            padding: 90px 0 80px;
            background: linear-gradient(135deg, #003350 0%, #004264 55%, #0b5d87 100%);
            overflow: hidden;
            text-align: center;
            color: #ffffff;
        }
        .blog-hero-glow-1 {
            position: absolute;
            top: 20px;
            left: 5%;
            width: 180px;
            height: 180px;
            background: rgba(255, 255, 255, 0.08);
            border-radius: 50%;
            filter: blur(40px);
        }
        .blog-hero-glow-2 {
            position: absolute;
            bottom: 10px;
            right: 8%;
            width: 240px;
            height: 240px;
            background: rgba(234, 102, 28, 0.16);
            border-radius: 50%;
            filter: blur(50px);
        }
        .blog-hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(255, 255, 255, 0.16);
            backdrop-filter: blur(6px);
            color: #ffffff;
            padding: 8px 20px;
            border-radius: 999px;
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 20px;
        }
        .blog-hero-section h1 {
            font-size: 48px;
            font-weight: 700;
            color: #ffffff;
            margin-bottom: 16px;
        }
        .blog-hero-section p {
            color: #dbeafe;
            font-size: 18px;
            max-width: 680px;
            margin: 0 auto;
            line-height: 1.6;
        }

        /* Latest Articles Section */
        .blog-grid-section {
            padding: 70px 0;
            background-color: #f8fafc;
        }
        .blog-section-header {
            text-align: center;
            margin-bottom: 36px;
        }
        .blog-section-header h2 {
            font-size: 34px;
            font-weight: 700;
            color: #004264;
            margin-bottom: 10px;
        }
        .blog-section-header p {
            color: #64748b;
            max-width: 600px;
            margin: 0 auto;
            font-size: 16px;
        }

        /* Category Filter Pills */
        .blog-filter-bar {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 10px;
            margin-bottom: 40px;
        }
        .blog-filter-btn {
            background: #ffffff;
            color: #334155;
            border: 1px solid #cbd5e1;
            padding: 8px 18px;
            border-radius: 999px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.25s ease;
        }
        .blog-filter-btn:hover,
        .blog-filter-btn.active {
            background: #004264;
            color: #ffffff;
            border-color: #004264;
        }

        /* Article Card */
        .blog-card-col {
            margin-bottom: 30px;
            display: flex;
        }
        .blog-card {
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.08);
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            display: flex;
            flex-direction: column;
            width: 100%;
        }
        .blog-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 18px 36px rgba(15, 23, 42, 0.14);
        }
        .blog-card a.blog-card-link {
            display: flex;
            flex-direction: column;
            height: 100%;
            text-decoration: none;
            color: inherit;
        }
        .blog-card-img-wrap {
            position: relative;
            height: 210px;
            background: linear-gradient(135deg, rgba(0, 66, 100, 0.12), rgba(234, 102, 28, 0.12));
            overflow: hidden;
        }
        .blog-card-img-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        .blog-card:hover .blog-card-img-wrap img {
            transform: scale(1.06);
        }
        .blog-card-badge {
            position: absolute;
            top: 14px;
            left: 14px;
            background: rgba(255, 255, 255, 0.94);
            color: #004264;
            padding: 5px 14px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.12);
            z-index: 2;
        }
        .blog-card-hover-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(0, 66, 100, 0.72), transparent 65%);
            opacity: 0;
            transition: opacity 0.3s ease;
            display: flex;
            align-items: flex-end;
            padding: 18px 20px;
            z-index: 1;
        }
        .blog-card:hover .blog-card-hover-overlay {
            opacity: 1;
        }
        .blog-card-hover-overlay span {
            color: #ffffff;
            font-weight: 600;
            font-size: 14px;
        }
        .blog-card-body {
            padding: 22px 24px 20px;
            display: flex;
            flex-direction: column;
            flex-grow: 1;
        }
        .blog-card-date {
            font-size: 12px;
            color: #94a3b8;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .blog-card-title {
            font-size: 19px;
            font-weight: 700;
            color: #004264;
            line-height: 1.4;
            margin-bottom: 12px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            transition: color 0.25s ease;
        }
        .blog-card:hover .blog-card-title {
            color: #ea661c;
        }
        .blog-card-excerpt {
            font-size: 14px;
            color: #475569;
            line-height: 1.65;
            margin-bottom: 18px;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
            flex-grow: 1;
        }
        .blog-card-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-top: 14px;
            border-top: 1px solid #f1f5f9;
            font-size: 13px;
        }
        .blog-card-author {
            color: #004264;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .blog-card-time {
            color: #94a3b8;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        /* Get in Touch Section */
        .blog-contact-section {
            padding: 70px 0;
            background: #ffffff;
        }
        .blog-info-tile {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 20px;
            background: #f8fafc;
            border-radius: 12px;
            margin-bottom: 16px;
            border: 1px solid #e2e8f0;
        }
        .blog-info-icon {
            width: 48px;
            height: 48px;
            border-radius: 10px;
            background: #004264;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            flex-shrink: 0;
        }
        .blog-contact-card {
            background: #f8fafc;
            padding: 32px;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
        }
        @media (max-width: 767px) {
            .blog-hero-section {
                padding: 65px 0 55px;
            }
            .blog-hero-section h1 {
                font-size: 34px;
            }
        }
    </style>
</head>

<body>

    <!-- Preloader Start -->
    <div class="se-pre-con"></div>
    <!-- Preloader Ends -->

    <?php include('header.php'); ?>

    <!-- Hero Section -->
    <section class="blog-hero-section">
        <div class="blog-hero-glow-1"></div>
        <div class="blog-hero-glow-2"></div>
        <div class="container" style="position: relative; z-index: 2;">
            <span class="blog-hero-badge">
                <i class="fas fa-heartbeat"></i> ENT Health &amp; Wellness
            </span>
            <h1>Health Blog</h1>
            <p>
                Expert insights, patient guides, and ear, nose, and throat awareness articles from Dr. Arun Goel
            </p>
        </div>
    </section>

    <!-- Latest Articles Section -->
    <section class="blog-grid-section">
        <div class="container">
            <div class="blog-section-header">
                <h2>Latest Articles</h2>
                <p>Stay informed with our latest ENT health tips, treatment insights, and patient care guides.</p>
            </div>

            <!-- Category Filter -->
            <div class="blog-filter-bar" role="group" aria-label="Filter articles by category">
                <button type="button" class="blog-filter-btn active" data-filter="all">All Articles</button>
                <button type="button" class="blog-filter-btn" data-filter="Ear Care">Ear Care</button>
                <button type="button" class="blog-filter-btn" data-filter="Nose & Sinus">Nose &amp; Sinus</button>
                <button type="button" class="blog-filter-btn" data-filter="Throat & Voice">Throat &amp; Voice</button>
                <button type="button" class="blog-filter-btn" data-filter="Pediatric ENT">Pediatric ENT</button>
            </div>

            <!-- Articles Grid -->
            <div class="row" id="blog-articles-grid">
                <?php foreach ($blog_posts as $post): ?>
                    <div class="col-lg-4 col-md-6 blog-card-col" data-category="<?php echo htmlspecialchars($post['category']); ?>">
                        <article class="blog-card">
                            <a href="blog-post.php?slug=<?php echo urlencode($post['slug']); ?>" class="blog-card-link">
                                <div class="blog-card-img-wrap">
                                    <img src="<?php echo htmlspecialchars($post['image']); ?>" alt="<?php echo htmlspecialchars($post['title']); ?>">
                                    <div class="blog-card-badge">
                                        <i class="fas fa-notes-medical" style="margin-right: 4px; color: #ea661c;"></i>
                                        <?php echo htmlspecialchars($post['category']); ?>
                                    </div>
                                    <div class="blog-card-hover-overlay">
                                        <span>Read Article <i class="fas fa-arrow-right" style="margin-left: 6px;"></i></span>
                                    </div>
                                </div>
                                <div class="blog-card-body">
                                    <div class="blog-card-date">
                                        <i class="far fa-calendar-alt"></i>
                                        <span><?php echo htmlspecialchars($post['date']); ?></span>
                                    </div>
                                    <h3 class="blog-card-title"><?php echo htmlspecialchars($post['title']); ?></h3>
                                    <p class="blog-card-excerpt"><?php echo htmlspecialchars($post['excerpt']); ?></p>
                                    <div class="blog-card-footer">
                                        <div class="blog-card-author">
                                            <i class="far fa-user" style="color: #ea661c;"></i>
                                            <span><?php echo htmlspecialchars($post['author']); ?></span>
                                        </div>
                                        <div class="blog-card-time">
                                            <i class="far fa-clock"></i>
                                            <span><?php echo htmlspecialchars($post['read_time']); ?></span>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Get in Touch Section -->
    <section class="blog-contact-section">
        <div class="container">
            <div class="blog-section-header">
                <h2>Get in Touch</h2>
                <p>Have an ENT question or ready to book a consultation? Contact Dr. Goel's ENT Clinic today.</p>
            </div>
            <div class="row align-items-center">
                <div class="col-lg-5 mb-4 mb-lg-0">
                    <div class="blog-info-tile">
                        <div class="blog-info-icon"><i class="fas fa-phone-alt"></i></div>
                        <div>
                            <h5 style="margin-bottom: 4px; font-weight: 700; color: #004264;">Phone</h5>
                            <a href="tel:+919548508510" style="color: #475569;">+91 9548508510</a>,
                            <a href="tel:+917500035597" style="color: #475569;">+91 7500035597</a>
                        </div>
                    </div>
                    <div class="blog-info-tile">
                        <div class="blog-info-icon"><i class="fas fa-envelope"></i></div>
                        <div>
                            <h5 style="margin-bottom: 4px; font-weight: 700; color: #004264;">Email</h5>
                            <a href="mailto:drarunclinic20@gmail.com" style="color: #475569;">drarunclinic20@gmail.com</a>
                        </div>
                    </div>
                    <div class="blog-info-tile">
                        <div class="blog-info-icon"><i class="fas fa-map-marker-alt"></i></div>
                        <div>
                            <h5 style="margin-bottom: 4px; font-weight: 700; color: #004264;">Location</h5>
                            <span style="color: #475569;">B7, opposite Tulsi Nursing Home, Samrat Palace, Ramgarhi, Meerut, Uttar Pradesh 250003, India</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="blog-contact-card">
                        <h3 style="color: #004264; font-weight: 700; margin-bottom: 20px;">Book an Appointment</h3>
                        <form accept-charset="UTF-8" action="https://app.formester.com/forms/930a6fb1-5552-4bc5-96f3-cbd3702df31a/submissions" method="POST">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <input class="form-control" name="name" placeholder="Name*" type="text" onkeypress="return (event.charCode > 64 && event.charCode < 91) || (event.charCode > 96 && event.charCode < 123) || (event.charCode == 32)" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <input class="form-control" name="phone" placeholder="Phone*" type="text" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..?)\../g, '$1');" required>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <input class="form-control" name="email" placeholder="Email" type="email">
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <textarea class="form-control" name="comments" rows="3" placeholder="Tell us about your symptoms or enquiry"></textarea>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group" style="display: flex; align-items: flex-start; gap: 8px; margin-bottom: 15px;">
                                        <input type="checkbox" id="dpdp-consent-blog" name="dpdp_consent" required style="width: auto; height: auto; margin-top: 4px; flex-shrink: 0;">
                                        <label for="dpdp-consent-blog" style="font-size: 13px; line-height: 1.4; color: #333; font-weight: 400; margin: 0;">
                                            I consent to the collection and processing of my personal data for appointment &amp; enquiry purposes in accordance with the <a href="privacy-policy.php" target="_blank" style="color: #ea661c; text-decoration: underline;">Privacy Policy</a> (DPDP Act, 2023).
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <button type="submit" class="btn text-light" style="background: #ea661c; padding: 12px 28px; font-weight: 600; border-radius: 6px;">
                                        Send Message
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include('footer.php'); ?>

    <!-- jQuery Frameworks -->
    <script src="assets/js/jquery-1.12.4.min.js"></script>
    <script src="assets/js/popper.min.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>
    <script src="assets/js/jquery.appear.js"></script>
    <script src="assets/js/jquery.easing.min.js"></script>
    <script src="assets/js/jquery.magnific-popup.min.js"></script>
    <script src="assets/js/modernizr.custom.13711.js"></script>
    <script src="assets/js/owl.carousel.min.js"></script>
    <script src="assets/js/wow.min.js"></script>
    <script src="assets/js/progress-bar.min.js"></script>
    <script src="assets/js/isotope.pkgd.min.js"></script>
    <script src="assets/js/imagesloaded.pkgd.min.js"></script>
    <script src="assets/js/count-to.js"></script>
    <script src="assets/js/YTPlayer.min.js"></script>
    <script src="assets/js/circle-progress.js"></script>
    <script src="assets/js/jquery.nice-select.min.js"></script>
    <script src="assets/js/bootsnav.js"></script>
    <script src="assets/js/main.js"></script>
    <script>
        (function () {
            var buttons = document.querySelectorAll('.blog-filter-btn');
            var cards = document.querySelectorAll('.blog-card-col');
            buttons.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    var filter = btn.getAttribute('data-filter');
                    buttons.forEach(function (b) { b.classList.remove('active'); });
                    btn.classList.add('active');
                    cards.forEach(function (card) {
                        var cat = card.getAttribute('data-category');
                        card.style.display = (filter === 'all' || cat === filter) ? 'flex' : 'none';
                    });
                });
            });
        })();
    </script>

</body>
</html>
