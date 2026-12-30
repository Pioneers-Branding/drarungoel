<?php
require_once('blog-data.php');

$slug = isset($_GET['slug']) ? trim($_GET['slug']) : '';
if ($slug === '' && !empty($_SERVER['REQUEST_URI'])) {
    $req_path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    if (preg_match('#/blog-post/([^/]+)/?$#', $req_path, $m)) {
        $slug = urldecode($m[1]);
    }
}
$current_post = null;
foreach ($blog_posts as $post) {
    if ($post['slug'] === $slug) {
        $current_post = $post;
        break;
    }
}
if (!$current_post) {
    $current_post = $blog_posts[0];
}

$page_title = isset($current_post['meta_title']) ? $current_post['meta_title'] : $current_post['title'];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <base href="/">
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="<?php echo htmlspecialchars($current_post['excerpt']); ?>">
    <meta name="Title" content="<?php echo htmlspecialchars($page_title); ?>">

    <title><?php echo htmlspecialchars($page_title); ?></title>

    <?php include('header-link.php'); ?>

    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "BlogPosting",
      "headline": <?php echo json_encode($current_post['title']); ?>,
      "description": <?php echo json_encode($current_post['excerpt']); ?>,
      "image": <?php echo json_encode('https://drarungoel.com/' . str_replace(' ', '%20', $current_post['image'])); ?>,
      "datePublished": "2026-12-29",
      "dateModified": "2026-12-29",
      "author": {
        "@type": "Person",
        "name": "Dr. Arun Goel",
        "url": "https://drarungoel.com/about"
      },
      "publisher": {
        "@type": "Organization",
        "name": "Dr. Goel's ENT Clinic",
        "url": "https://drarungoel.com/"
      },
      "mainEntityOfPage": {
        "@type": "WebPage",
        "@id": <?php echo json_encode('https://drarungoel.com/blog-post/' . $current_post['slug']); ?>
      }
    }
    </script>
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "FAQPage",
      "mainEntity": [
        {
          "@type": "Question",
          "name": "How do I know if my baby has an ear infection?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Look for frequent ear tugging, crying more than usual (especially when lying down), fever, poor feeding, waking up often at night, or fluid draining from the ear."
          }
        },
        {
          "@type": "Question",
          "name": "Can a child's ear infection heal on its own without antibiotics?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Yes, many mild viral ear infections improve within 48 to 72 hours with pain relief and rest. However, infants under 6 months, children with high fever, or severe symptoms often need a doctor's evaluation."
          }
        },
        {
          "@type": "Question",
          "name": "Are ear infections contagious between children?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "The ear infection itself is not contagious, though the cold or viral upper respiratory infection that triggered the ear fluid can spread between children."
          }
        },
        {
          "@type": "Question",
          "name": "Can an ear infection cause permanent hearing loss in children?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Most ear infections cause only temporary hearing loss while fluid sits behind the eardrum. Once the fluid clears, hearing returns to normal."
          }
        },
        {
          "@type": "Question",
          "name": "Should I put warm oil or over-the-counter ear drops in my child's ear?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "No, avoid putting home oils or unprescribed drops into your child's ear before a doctor checks the eardrum, as a tiny tear or drainage may be present."
          }
        },
        {
          "@type": "Question",
          "name": "Why does my child's ear hurt more at night?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "When your child lies flat to sleep, blood flow and fluid pressure around the middle ear increase, pressing against the sensitive eardrum."
          }
        },
        {
          "@type": "Question",
          "name": "When does a child need ear tubes (grommets)?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "An ENT specialist may recommend tiny ear tubes if a child has recurrent ear infections (3 or more in 6 months) or persistent fluid behind the eardrum for over 3 months affecting hearing or speech."
          }
        },
        {
          "@type": "Question",
          "name": "When should I take my child to an ENT specialist instead of waiting?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Visit an ENT specialist right away if your baby is under 6 months old, has fluid or pus draining from the ear, has a fever above 102.2°F, experiences pain lasting beyond 48 hours, or has repeated ear infections."
          }
        }
      ]
    }
    </script>

    <style>
        html {
            scroll-behavior: smooth;
        }
        .post-hero {
            background: linear-gradient(135deg, #003350 0%, #004264 60%, #0b5d87 100%);
            padding: 65px 0 55px;
            color: #ffffff;
        }
        .post-breadcrumb {
            font-size: 14px;
            color: #cbd5e1;
            margin-bottom: 16px;
        }
        .post-breadcrumb a {
            color: #ff9f68;
            text-decoration: none;
        }
        .post-hero h1 {
            color: #ffffff;
            font-size: 36px;
            font-weight: 700;
            line-height: 1.3;
            margin-bottom: 18px;
        }
        .post-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            font-size: 14px;
            color: #dbeafe;
        }
        .post-body-section {
            padding: 55px 0;
            background: #f8fafc;
        }
        .post-article-card {
            background: #ffffff;
            border-radius: 16px;
            padding: 36px;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.06);
        }
        .post-featured-img {
            width: 100%;
            max-height: 420px;
            object-fit: cover;
            border-radius: 12px;
            margin-bottom: 28px;
        }
        .post-toc-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 20px 24px;
            margin-bottom: 28px;
        }
        .post-toc-box h3 {
            font-size: 18px;
            font-weight: 700;
            color: #004264;
            margin-top: 0;
            margin-bottom: 12px;
        }
        .post-toc-box ul {
            margin: 0;
            padding-left: 20px;
        }
        .post-toc-box li {
            margin-bottom: 6px;
        }
        .post-toc-box a {
            color: #0b5d87;
            font-weight: 500;
            text-decoration: none;
        }
        .post-toc-box a:hover {
            color: #ea661c;
            text-decoration: underline;
        }
        .post-article-card p,
        .post-article-card li {
            font-size: 16px;
            line-height: 1.8;
            color: #334155;
        }
        .post-article-card p {
            margin-bottom: 16px;
        }
        .post-article-card ul {
            padding-left: 22px;
            margin-bottom: 18px;
        }
        .post-article-card li {
            margin-bottom: 8px;
        }
        .post-cta-box {
            margin-top: 32px;
            padding: 24px;
            background: #f1f5f9;
            border-left: 4px solid #ea661c;
            border-radius: 8px;
        }
        .sidebar-service-link {
            display: block;
            padding: 10px 12px;
            margin-bottom: 8px;
            background: #f8fafc;
            border-radius: 8px;
            color: #004264;
            font-weight: 600;
            font-size: 14px;
            text-decoration: none;
            border: 1px solid #e2e8f0;
            transition: all 0.2s ease;
        }
        .sidebar-service-link:hover {
            background: #004264;
            color: #ffffff;
            border-color: #004264;
        }
        @media (max-width: 767px) {
            .post-hero h1 {
                font-size: 26px;
            }
            .post-article-card {
                padding: 22px 18px;
            }
        }
    </style>
</head>

<body>
    <div class="se-pre-con"></div>
    <?php include('header.php'); ?>

    <section class="post-hero">
        <div class="container">
            <div class="post-breadcrumb">
                <a href="index.php">Home</a> &rsaquo; <a href="blog.php">Health Blog</a> &rsaquo; <span><?php echo htmlspecialchars($current_post['category']); ?></span>
            </div>
            <h1><?php echo htmlspecialchars($current_post['title']); ?></h1>
            <div class="post-meta">
                <span><i class="far fa-user" style="margin-right: 6px;"></i><?php echo htmlspecialchars($current_post['author']); ?></span>
                <span><i class="far fa-calendar-alt" style="margin-right: 6px;"></i><?php echo htmlspecialchars($current_post['date']); ?></span>
                <span><i class="far fa-clock" style="margin-right: 6px;"></i><?php echo htmlspecialchars($current_post['read_time']); ?> read</span>
            </div>
        </div>
    </section>

    <section class="post-body-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mb-4">
                    <article class="post-article-card">
                        <div class="post-medical-disclaimer" style="margin-bottom: 22px; padding: 18px 22px; background-color: #fef2f2; border-left: 4px solid #dc2626; border-radius: 8px; display: flex; align-items: flex-start; gap: 14px;">
                            <i class="fas fa-exclamation-triangle" style="color: #dc2626; font-size: 20px; margin-top: 3px; flex-shrink: 0;"></i>
                            <p style="margin: 0; color: #7f1d1d; font-size: 15px; line-height: 1.65;">
                                <strong>Medical Disclaimer:</strong> This article is AI-assisted and intended for general informational purposes only. It does not replace professional medical advice, diagnosis, or treatment. Please consult a qualified healthcare specialist for advice specific to your condition.
                            </p>
                        </div>

                        <img src="<?php echo htmlspecialchars($current_post['image']); ?>" alt="<?php echo htmlspecialchars($current_post['title']); ?>" class="post-featured-img">

                        <?php if (!empty($current_post['toc'])): ?>
                            <nav class="post-toc-box" aria-label="Table of Contents">
                                <h3><i class="fas fa-list-ul" style="margin-right: 8px; color: #ea661c;"></i>Table of Contents</h3>
                                <ul>
                                    <?php foreach ($current_post['toc'] as $item): ?>
                                        <li><a href="#<?php echo htmlspecialchars($item['id']); ?>"><?php echo htmlspecialchars($item['label']); ?></a></li>
                                    <?php endforeach; ?>
                                </ul>
                            </nav>
                        <?php endif; ?>

                        <?php echo $current_post['content_html']; ?>

                        <div class="post-cta-box">
                            <h4 style="color: #004264; font-weight: 700; margin-bottom: 8px;">Need ENT Consultation in Meerut?</h4>
                            <p style="margin-bottom: 14px;">Book an appointment with Dr. Arun Goel at Dr. Goel's ENT Clinic for personalized evaluation and treatment.</p>
                            <a href="contact-us.php" class="btn text-light" style="background: #ea661c; padding: 10px 22px; font-weight: 600; border-radius: 6px;">Book Appointment</a>
                            <a href="blog.php" class="btn btn-outline-secondary ml-2" style="padding: 10px 20px; border-radius: 6px;">&larr; Back to Blog</a>
                        </div>
                    </article>
                </div>

                <div class="col-lg-4">
                    <div class="post-article-card" style="padding: 24px;">
                        <h4 style="color: #004264; font-weight: 700; margin-bottom: 16px; border-bottom: 2px solid #e2e8f0; padding-bottom: 8px;">ENT Care Services</h4>
                        <a href="ear-infections.php" class="sidebar-service-link">Child Ear Infections Treatment</a>
                        <a href="pediatric-ent.php" class="sidebar-service-link">Pediatric ENT Care</a>
                        <a href="pediatric-sinusitis.php" class="sidebar-service-link">Pediatric Sinusitis</a>
                        <a href="hearing.php" class="sidebar-service-link">Hearing &amp; Audiometry Clinic</a>
                        <a href="tonsillitis.php" class="sidebar-service-link">Tonsillitis Treatment</a>
                        <a href="contact-us.php" class="sidebar-service-link" style="background: #ea661c; color: #ffffff; border-color: #ea661c; text-align: center; margin-top: 14px;">Book an Appointment</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include('footer.php'); ?>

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
</body>
</html>
