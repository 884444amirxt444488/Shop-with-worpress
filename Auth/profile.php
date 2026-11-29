
<?php
/*
Template Name: Profile Store
*/


if (!defined("ABSPATH")) {
    exit;
}

if (!is_user_logged_in()) {
    wp_safe_redirect(esc_url(home_url("/index.php/login")));
    exit;
}

$message = "";

$username = "";
$email = "";


$GetUser = store_profile();

if (is_wp_error($GetUser)) {
    $message = $GetUser->get_error_message();
}
else {
    $username = $GetUser["username"];
    $email = $GetUser["email"]; 
}


if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["store_logout"])) {
    if (!isset($_POST["store_logout_nonce"]) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST["store_logout_nonce"])), "store_logout_action")) {
        $message = "Invalid req";
    }
    else {
        wp_logout();
        wp_safe_redirect(home_url("/Logic/Auth/login"));
        exit;
    }
}
else if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["store_delete"])) {
    if (!isset($_POST["store_delete_nonce"]) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST["store_delete_nonce"])), "store_delete_action")) {
        $message = "Invalid req";
    } 
    else {
        $DeleteUser = store_delete_user();

        if (is_wp_error($DeleteUser)) {
            $message = $DeleteUser->get_error_message();
        }
        else {
            wp_logout();
            wp_safe_redirect(home_url("/Logic/Auth/signup"));
            exit;
        }
    }
}


get_header(); 

?>

<div class="total_profile">
    <div class="total_profile_title">
        <h3 class="profile_title">Profile</h3>
        <form method="post">
            <?php wp_nonce_field("store_logout_action", "store_logout_nonce"); ?>
            <button name="store_logout" class="logout-btn">
                Logout
            </button>
        </form>
    </div>
    <div>
        <h3>Username: <?php echo esc_html($username); ?></h3>
        <h3>Email: <?php echo esc_html($email); ?></h3>
        <div class="total_profile_footer">
            <form method="post">
                <?php wp_nonce_field("store_delete_action", "store_delete_nonce"); ?>
                <button name="store_delete" class="delete_profile_btn">
                    Delete 
                </button>
            </form>
            <a href="<?php echo esc_url(home_url("/index.php/edit-profile")); ?>" class="footer_edit_profile_link">
                Edit
            </a>
        </div>
    </div>
</div>



<?php get_footer(); ?>











