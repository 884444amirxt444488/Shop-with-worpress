<?php 
/*
Template Name: Edit Store
*/

if (!defined("ABSPATH")) {
    exit;
}

$message = "";

$username = "";
$email = "";


if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["edit_store"])) {
    if (!isset($_POST["store_edit_nonce"]) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST["store_edit_nonce"])), "store_edit_action")) {
        $message = "Invalid req";
    }
    else {
        $username = isset($_POST["username"]) ? sanitize_user(wp_unslash($_POST["username"])) : "";
        $email = isset($_POST["email"]) ? sanitize_email(wp_unslash($_POST["email"])) : "";

        if ($username === "" && $email === "") {
            $message = "Username or email is required at least";
        }
        else {
            $EditUser = store_edit_user($username, $email);

            if (is_wp_error($EditUser)) {
                $message = $EditUser->get_error_message();
            }
            else {
                $message = "Your information updated successfully";
                wp_safe_redirect(esc_url(home_url("/index.php/profile")));
                exit;
            }
        }
    }
}


get_header();

?>


<div class="total_auth">
    <h3 class="auth_title">Edit</h3>
    <form method="post">
        <?php wp_nonce_field("store_edit_action", "store_edit_nonce"); ?>
        <label class="Auth_lable">
            Username: 
            <input type="text" placeholder="enter your username: " name="username" class="ins" />
        </label>
        <label class="Auth_lable">
            Email: 
            <input type="email" placeholder="enter your email: " name="email" class="ins" />
        </label>
        <div class="total_btn_link">
            <button name="edit_store" class="final_auth_btn">
                Edit 
            </button>
            <a href="<?php echo esc_url(home_url("/index.php/edit-pass")); ?>" class="change_auth_link">Edit password</a>
        </div>
        <p class="go_to_profile">Go to profile <a href="<?php echo esc_url(home_url("/index.php/profile")); ?>" class="change_auth_link2">Profile</a></p>
    </form>
    <?php if (!empty($message)): ?>
        <?php echo esc_html($message); ?>
    <?php endif; ?>
</div>



<?php get_footer(); ?>







