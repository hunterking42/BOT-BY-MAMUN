<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    
    <?php
    $meta = generateMetaTags(
        getPageTitle($page ?? 'home'),
        SITE_TAGLINE
    );
    ?>
    
    <title><?php echo $meta['title']; ?></title>
    <meta name="description" content="<?php echo $meta['description']; ?>">
    <meta property="og:title" content="<?php echo $meta['title']; ?>">
    <meta property="og:description" content="<?php echo $meta['description']; ?>">
    <meta property="og:image" content="<?php echo $meta['image']; ?>">
    <meta property="og:type" content="website">
    
    <!-- Schema.org Structured Data -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "LocalBusiness",
        "name": "<?php echo SITE_NAME; ?>",
        "description": "<?php echo SITE_TAGLINE; ?>",
        "telephone": "<?php echo SITE_PHONE; ?>",
        "email": "<?php echo SITE_EMAIL; ?>",
        "address": {
            "@type": "PostalAddress",
            "addressLocality": "Dhaka",
            "addressCountry": "BD"
        },
        "sameAs": [
            "<?php echo FB_PAGES['official']; ?>",
            "<?php echo FB_PAGES['training']; ?>",
            "<?php echo FB_PAGES['unlock']; ?>"
        ]
    }
    </script>
    
    <!-- Styles -->
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Hind+Siliguri:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="top-bar">
            <div class="container">
                <div class="top-bar-content">
                    <div class="contact-info">
                        <a href="tel:<?php echo SITE_PHONE; ?>"><i class="fas fa-phone"></i> <?php echo SITE_PHONE; ?></a>
                        <a href="mailto:<?php echo SITE_EMAIL; ?>"><i class="fas fa-envelope"></i> <?php echo SITE_EMAIL; ?></a>
                    </div>
                    <div class="social-links">
                        <a href="<?php echo FB_PAGES['official']; ?>" target="_blank" rel="noopener"><i class="fab fa-facebook"></i></a>
                        <a href="<?php echo FB_PAGES['training']; ?>" target="_blank" rel="noopener"><i class="fas fa-graduation-cap"></i></a>
                        <a href="<?php echo FB_PAGES['unlock']; ?>" target="_blank" rel="noopener"><i class="fas fa-unlock"></i></a>
                    </div>
                </div>
            </div>
        </div>
        
        <nav class="navbar">
            <div class="container">
                <div class="navbar-content">
                    <div class="logo">
                        <a href="<?php echo BASE_URL; ?>">
                            <h1><?php echo SITE_NAME; ?></h1>
                            <p><?php echo SITE_TAGLINE; ?></p>
                        </a>
                    </div>
                    
                    <button class="mobile-menu-toggle" id="mobileMenuToggle">
                        <i class="fas fa-bars"></i>
                    </button>
                    
                    <ul class="nav-menu" id="navMenu">
                        <li><a href="<?php echo BASE_URL; ?>" class="<?php echo ($page == 'home') ? 'active' : ''; ?>">Home</a></li>
                        <li><a href="<?php echo BASE_URL; ?>?page=services" class="<?php echo ($page == 'services') ? 'active' : ''; ?>">Services</a></li>
                        <li><a href="<?php echo BASE_URL; ?>?page=training" class="<?php echo ($page == 'training') ? 'active' : ''; ?>">Training</a></li>
                        <li><a href="<?php echo BASE_URL; ?>?page=unlock" class="<?php echo ($page == 'unlock') ? 'active' : ''; ?>">Unlock</a></li>
                        <li><a href="<?php echo BASE_URL; ?>?page=gallery" class="<?php echo ($page == 'gallery') ? 'active' : ''; ?>">Gallery</a></li>
                        <li><a href="<?php echo BASE_URL; ?>?page=blog" class="<?php echo ($page == 'blog') ? 'active' : ''; ?>">Blog</a></li>
                        <li><a href="<?php echo BASE_URL; ?>?page=about" class="<?php echo ($page == 'about') ? 'active' : ''; ?>">About</a></li>
                        <li><a href="<?php echo BASE_URL; ?>?page=contact" class="<?php echo ($page == 'contact') ? 'active' : ''; ?>">Contact</a></li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>
    
    <main class="main-content">
