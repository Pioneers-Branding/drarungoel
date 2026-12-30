    <meta name="google-site-verification" content="U4YrqER9G2n-bcwkgtKRQiDOAAUA-qO2KWw6iXLqFi4" />
<?php
    $__script_slug = basename($_SERVER['PHP_SELF'], '.php');
    $__noindex_pages = ['thankyou', 'ear-old'];
    $__robots_content = in_array($__script_slug, $__noindex_pages, true) ? 'noindex, follow' : 'index, follow';
    if ($__script_slug === 'index') {
        $__canonical_url = 'https://drarungoel.com/';
    } elseif ($__script_slug === 'blog-post' && !empty($_GET['slug'])) {
        $__canonical_url = 'https://drarungoel.com/blog-post?slug=' . rawurlencode(trim($_GET['slug']));
    } else {
        $__canonical_url = 'https://drarungoel.com/' . $__script_slug;
    }
?>
    <meta name="robots" content="<?php echo $__robots_content; ?>" />
    <link rel="canonical" href="<?php echo htmlspecialchars($__canonical_url, ENT_QUOTES, 'UTF-8'); ?>" />
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "MedicalClinic",
      "name": "Dr. Goel's ENT Clinic",
      "url": "https://drarungoel.com/",
      "image": "https://drarungoel.com/assets/img/logo%20web%20(1).png",
      "telephone": "+91-9548508510",
      "email": "drarunclinic20@gmail.com",
      "medicalSpecialty": "Otolaryngology",
      "address": {
        "@type": "PostalAddress",
        "streetAddress": "B7, opposite Tulsi Nursing Home, Samrat Palace, Ramgarhi",
        "addressLocality": "Meerut",
        "addressRegion": "Uttar Pradesh",
        "postalCode": "250003",
        "addressCountry": "IN"
      },
      "physician": {
        "@type": "Physician",
        "name": "Dr. Arun Goel",
        "medicalSpecialty": "ENT Specialist",
        "url": "https://drarungoel.com/about"
      }
    }
    </script>
     <link rel="shortcut icon" href="assets/img/fab icon.png" type="image/x-icon">

 
    <link href="assets/css/bootstrap.min.css" rel="stylesheet" />
    <link href="assets/css/font-awesome.min.css" rel="stylesheet" />
    <link href="assets/css/themify-icons.css" rel="stylesheet" />
    <link href="assets/css/flaticon-set.css" rel="stylesheet" />
    <link href="assets/css/magnific-popup.css" rel="stylesheet" />
    <link href="assets/css/owl.carousel.min.css" rel="stylesheet" />
    <link href="assets/css/owl.theme.default.min.css" rel="stylesheet" />
    <link href="assets/css/animate.css" rel="stylesheet" />
    <link href="assets/css/bootsnav3.css" rel="stylesheet" />
    <link href="style5.css" rel="stylesheet">
    <link href="assets/css/responsive8.css" rel="stylesheet" />
    
    <!-- ========== End Stylesheet ========== -->

    <!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
      <script src="assets/js/html5/html5shiv.min.js"></script>
      <script src="assets/js/html5/respond.min.js"></script>
    <![endif]-->

    <!-- ========== Google Fonts ========== -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@200;300;400;600;700;800&display=swap" rel="stylesheet">