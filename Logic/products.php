<?php 

if (!defined("ABSPATH")) {
    exit;
}

function get_all_products() {
    global $wpdb;

    $AllProducts = $wpdb->get_results(
        "SELECT * FROM products"
    );

    if ($AllProducts === null) {
        return new WP_Error(
            "Nothing_to_share",
            "Nothing to share"
        );
    }

    return $AllProducts;
}

?>












