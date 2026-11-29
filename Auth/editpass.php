<?php
/*
Template Name: Store Edit Pass
*/

if (!defined("ABSPATH")) {
    exit;
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["store_edit_password"])) {
    if (!isset($_POST["store_edit_password_nonce"]) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST["store_edit_password_nonce"])), "store_edit_password_action")) {
        $message = "Invalid req";
    }
    else {
        $OldPassword = isset($_POST["OldPassword"]) ? (string) wp_unslash($_POST["OldPassword"]) : "";
        $NewPassword = isset($_POST["NewPassword"]) ? (string) wp_unslash($_POST["NewPassword"]) : "";
        $ConfirmPassword = isset($_POST["ConfirmPassword"]) ? (string) wp_unslash($_POST["ConfirmPassword"]) : "";

        if ($OldPassword === "" || $NewPassword === "" || $ConfirmPassword === "") {
            $message = "Old password, new password and confirm password are required";
        }
        else {
            $UpdatePassword = store_edit_password($OldPassword, $NewPassword, $ConfirmPassword);
            if (is_wp_error($UpdatePassword)) {
                $message = $UpdatePassword->get_error_message();
            }
            else {
                $message = "Your pass updated successfully";
                wp_logout();
                wp_safe_redirect(home_url("/index.php/login"));
                exit;
            }
        }
    }
}


get_header();

?>


<div class="total_auth">
    <h3 class="auth_title">Edit Password</h3>
    <form method="post">
        <?php wp_nonce_field("store_edit_password_action", "store_edit_password_nonce"); ?>
        <label class="Auth_lable">
            Old password: 
            <input type="text" placeholder="enter your old password: " name="OldPassword" class="ins" />
        </label>
        <label class="Auth_lable">
            New password: 
            <input type="password" placeholder="enter your new pass: " name="NewPassword" class="ins" />
        </label>
        <label class="Auth_lable">
            Confirm password: 
            <input type="password" placeholder="enter your confirm pass: " name="ConfirmPassword" class="ins" />
        </label>
        <div class="total_btn_link">
            <button name="store_edit_password" class="final_auth_btn">
                Edit pass
            </button>
            <a href="<?php echo esc_url(home_url("/index.php/edit-profile")); ?>" class="change_auth_link">Edit</a>
        </div>
    </form>
    <?php if (!empty($message)): ?>
        <?php echo esc_html($message); ?>
    <?php endif; ?>
</div>


<?php get_footer(); ?>




