<!DOCTYPE html>
<html lang="en">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>884444XT444488</title>
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
    <div class="total_header">
        <img src="<?php echo esc_url(get_template_directory_uri() . '/photos/logo.jpg'); ?>" alt="LOGO" class="header_img" />

        <div class="links">
            <a href="<?php echo esc_url(home_url()); ?>" class="link">Home</a>
            <a href="<?php echo esc_url(home_url("/index.php/login")); ?>" class="link">Auth</a>
            <a href="<?php echo esc_url(home_url("/index.php/about-us")); ?>" class="link">About us</a>
            <a href="<?php echo esc_url(home_url("/index.php/profile")); ?>" class="link">Profile</a>
            <a href="<?php echo esc_url(home_url("/index.php/store-shopping-cart")); ?>" class="link">cart</a>
        </div>

        <div class="burgerBtn"><button id="burgerBtn">☰</button></div>

        <div class="butger_box" id="butger_box">
            <button class="header_close" id="burgerBtn2">Close</button>
            <a href="<?php echo esc_url(home_url()); ?>" class="link2">Home</a>
            <a href="<?php echo esc_url(home_url("/index.php/login")); ?>" class="link2">Auth</a>
            <a href="<?php echo esc_url(home_url("/index.php/about-us")); ?>" class="link2">About us</a>
            <a href="<?php echo esc_url(home_url("/index.php/profile")); ?>" class="link2">Profile</a>
            <a href="<?php echo esc_url(home_url("/index.php/store-shopping-cart")); ?>" class="link2">cart</a>
        </div>

    </div>










