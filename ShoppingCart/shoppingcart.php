<?php 
/*
Template Name: Store Shopping Cart
*/

if (!defined("ABSPATH")) {
    exit;
}

if (!is_user_logged_in()) {
    wp_safe_redirect(home_url("/index.php/login"));
    exit;
}

$message = "";
$TotalPrice = 0;

$GetUserCart = get_user_shopping_cart();

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["store_clear_user_cart_nonce"])) {
    if (!isset($_POST["store_clear_user_cart_nonce"]) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST["store_clear_user_cart_nonce"])), "store_clear_user_cart_action")) {
        $message = "Invalid req";
    }
    else {
        $DeleteAll = delete_all_from_user_cart();

        if (is_wp_error($DeleteAll)) {
            $message = $DeleteAll->get_error_message();
        }
        else {
            $message = "Your cart is empty";
            $GetUserCart = get_user_shopping_cart();
        }
    }
}
else if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["store_delete_one"])) {
    if (!isset($_POST["store_delete_one_nonce"]) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST["store_delete_one_nonce"])), "store_delete_one_action")) {
        $message = "Invalid req";
    }
    else {

        $ProductId = isset($_POST["productid"]) ? absint(wp_unslash($_POST["productid"])) : 0;

        if ($ProductId === 0) {
            $message = "Invalid req";
        }
        else {
            $DeleteOne = delete_one_product_from_user_cart($ProductId);

            if (is_wp_error($DeleteOne)) {
                $message = $DeleteOne->get_error_message();
            }
            else {
                $message = "Product deleted successfully";
                $GetUserCart = get_user_shopping_cart();
            }
        }

    }
}
else if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["store_edit_stock"])) {
    if (!isset($_POST["store_edit_stock_nonce"]) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST["store_edit_stock_nonce"])), "store_edit_stock_action")) {
        $message = "invalid req";
    }
    else {
        $productid = isset($_POST["productid"]) ? absint(wp_unslash($_POST["productid"])) : 0;
        $quantity = isset($_POST["quantity"]) ? absint(wp_unslash($_POST["quantity"])) : 0;

        if ($productid === 0 || $quantity === 0) {
            $message = "Invalid req";
        }
        else {
            $EditStock = update_user_shopping_cart($productid, $quantity);

            if (is_wp_error($EditStock)) {
                $message = $EditStock->get_error_message();
            }
            else {
                $message = "Updated successfully";
                $GetUserCart = get_user_shopping_cart();
            }
        }
    }
}
else if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["store_final_pay"])) {
    if (!isset($_POST["store_final_pay_nonce"]) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST["store_final_pay_nonce"])), "store_final_pay_action")) {
        $message = "Invalid req";
    }
    else {
        $Pay = final_payment();



        if ($Pay === "DONT_HAVE_ADDRESS") {
            wp_safe_redirect(home_url("/index.php/store-set-address"));
            exit;
        }
        else if (is_wp_error($Pay)) {
            $message = $Pay->get_error_message();
        }
        else {
            $message = "Your transaction is done. we gonna deliver products to you. thanks for buy fron us";
            $GetUserCart = get_user_shopping_cart();
        }
    }
}



get_header();

?>

<div class="total_shopping_cart_first">
    <div class="header_shopping_cart">
        <form method="post">
            <?php wp_nonce_field("store_clear_user_cart_action", "store_clear_user_cart_nonce"); ?>
            <button class="delete_all" name="store_clear_user_cart" onclick="window.location.reload()">
                Delete all
            </button>
        </form>
        <a href="<?php echo esc_url(home_url("/index.php/products")); ?>" class="products_link">Products</a>
    </div>
    <hr />
    <div class="total_shopping_cart">
        <?php if (!empty($GetUserCart)): ?>
            <?php foreach($GetUserCart as $UPR): ?>
                <div class="shopping_cart">
                    <?php $TotalPrice += $UPR->productprice * $UPR->quantity; ?>
                    <h3>Product: <?php echo esc_html($UPR->productname); ?> </h3>
                    <h3 class="stock">Stock: <?php echo esc_html($UPR->quantity); ?> </h3>
                    <h4>price: <?php echo esc_html($UPR->productprice); ?> </h4>
                    <div class="shopping_cart_btn">
                        <form method="post" class="left_form">
                            <?php wp_nonce_field("store_delete_one_action", "store_delete_one_nonce"); ?>
                            <input type="hidden" name="productid" value="<?php echo esc_attr($UPR->id); ?>" /> 
                            <button class="delete_shopping_cart_btn total_shopping_cart_btns"       name="store_delete_one">
                                Delete
                            </button>
                        </form>
                        <form method="post" id="<?php echo esc_attr($UPR->id); ?>">
                            <?php wp_nonce_field("store_edit_stock_action", "store_edit_stock_nonce"); ?>
                            <input type="hidden" name="productid" value="<?php echo esc_attr($UPR->productid); ?>" />
                            <button name="store_edit_stock" type="submit" class="edit_shopping_cart_btn total_shopping_cart_btns">
                                Edit
                            </button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
    <hr />
    <div class="total_payment">
        <form method="post">
            <?php wp_nonce_field("store_final_pay_action", "store_final_pay_nonce"); ?>
            <h3>Total price: <?php echo esc_html($TotalPrice); ?>$</h3>
            <button class="payment_btn" name="store_final_pay">
                pay
            </button>
        </form>
    </div>
</div>
<?php if (!empty($message)): ?>
    <?php echo esc_html($message); ?>
<?php endif; ?>


<?php get_footer(); ?>