<?php
if (!defined("ABSPATH")) {
    exit;
}

$message = "";


if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["store_add_product"])) {
    if (!isset($_POST["store_add_product_nonce"]) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST["store_add_product_nonce"])), "store_add_product_action")) {
        $message = "Invalid req";
    }
    else {
        $productid = isset($_POST["productid"]) ? absint(wp_unslash($_POST["productid"])) : 0;

        if ($productid <= 0) {
            $message = "Invalid req";
        }
        else {
            $AddPorductToCart = add_product_to_user_cart($productid);

            if (is_wp_error($AddPorductToCart)) {
                $message = $AddPorductToCart->get_error_message();
            }
            else {
                $message = "Added successfully";
                wp_safe_redirect(home_url("/"));
                exit;
            }
        }
    }
}

$AllProducts = get_all_products();


if (is_wp_error($AllProducts)) {
    $message = $AllProducts->get_error_message();
}



get_header();
?>

<div class="all-products">

    <?php if (!empty($AllProducts)): ?>
        <?php foreach($AllProducts as $PR): ?>
            <div class="product-cart">
                <form method="post">
                    <img src="<?php echo esc_url(content_url('uploads/2026/11/frouits.jpg')); ?>" class="products_images" alt="Apple" />
                    <h3>Product: <?php echo esc_html($PR->productname); ?></h3>
                    <h3>Stock: <?php echo esc_html($PR->productstock); ?></h3>
                    <h4>price: <?php echo esc_html($PR->productprice); ?>$</h4>
                    <?php wp_nonce_field("store_add_product_action", "store_add_product_nonce"); ?>
                    <input type="hidden" name="productid" value=<?php echo esc_attr($PR->id); ?> />
                        <button class="add_product_btn" name="store_add_product">
                            Add
                        </button>
                </form>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
    <?php if (!empty($message)) : ?>
        <?php echo esc_html($message); ?>
    <?php endif; ?>
</div>


<?php get_footer(); ?>
