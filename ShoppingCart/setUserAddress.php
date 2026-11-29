<?php
/*
Template Name: Store Set Address
*/

if (!defined("ABSPATH")) {
    exit;
}

$message = "";
$address = "";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["store_add_address"])) {
    if (!isset($_POST["store_add_address_nonce"]) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST["store_add_address_nonce"])), "store_add_address_action")) {
        $message = "Invalid req";
    }
    else {
        $address = isset($_POST["address"]) ? sanitize_text_field(wp_unslash($_POST["address"])) : "";
        if (empty($address)) {
            $message = "Address is required";
        }
        else {
            $AddAddress = save_user_addres($address);

            if (is_wp_error($AddAddress)) {
                $message = $AddAddress->get_error_message();
            }
            else {
                $message = "Address added successfully";
                wp_safe_redirect(home_url("/index.php/store-shopping-cart"));
            }
        }
    }
}

get_header();

?>


<div class="address_box">
    <form method="post">
        <?php wp_nonce_field("store_add_address_action", "store_add_address_nonce"); ?>
        <textarea placeholder="Enter your address: " class="textarea_address" maxlength="150" name="address"></textarea>
        <ul>
            <li>Enter your address currectly</li>
            <li>An incorrect address may cause delays in delivery</li>
            <li>Avoid using abbreviations that may cause confusion</li>
            <li>Please double-check your address before submitting</li>
            <li>Include your apartment or unit number, if applicable</li>
        </ul>
        <button class="save_address_btn" name="store_add_address">
            Save
        </button>
    </form>
</div>
<?php if (!empty($message)) : ?>
    <?php echo esc_html($message); ?>
<?php endif; ?>

<?php get_footer(); ?>











