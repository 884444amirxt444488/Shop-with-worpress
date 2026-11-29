<?php 

if (!defined("ABSPATH")) {
    exit;
}

require_once get_theme_file_path("/Logic/auth.php");
require_once get_theme_file_path("/Logic/products.php");
require_once get_theme_file_path("/Logic/shopping_cart.php");



function store_theme_style() {
    wp_enqueue_style(
        "store_theme_styles",
        get_theme_file_uri("/assets/css/main.css"),
        [],
        filemtime(get_theme_file_path("/assets/css/main.css"))
    );
}

function store_theme_js() {
    wp_enqueue_script(
        "store_theme_js",
        get_theme_file_uri("/assets/js/main.js"),
        [],
        "1.0.2",
        true
    );
}


add_action("wp_enqueue_scripts", "store_theme_style");
add_action("wp_enqueue_scripts", "store_theme_js");
?>





