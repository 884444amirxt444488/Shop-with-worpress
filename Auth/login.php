<?php 
/*
Template Name: Login Store
*/


if (!defined("ABSPATH")) {
    exit;
}


$message = "";
$username = "";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["store_login"])) {
    if (!isset($_POST["store_login_nonce"]) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST["store_login_nonce"])), "store_login_action")) {
        $message = "Invalid req";
    }
    else {
        $username = isset($_POST["username"]) ? wp_unslash($_POST["username"]) : "";
        $password = isset($_POST["password"]) ? wp_unslash($_POST["password"]) : "";

        if ($username === "" || $password === "") {
            $message = "Username and password are required";
        }
        else {
            $Login = store_login($username, $password);

            if (is_wp_error($Login)) {
                $message = $Login->get_error_message();
            }
            else {
                wp_set_current_user($Login);
                wp_set_auth_cookie($Login);
                wp_safe_redirect(home_url("/index.php/profile"));
                exit;
            }
        }
    }
}

get_header(); 
?>

<main>
    <div class="total_auth">
        <h4 class="auth_title">****Login****</h4>
        <form method="post">
            <?php wp_nonce_field("store_login_action", "store_login_nonce"); ?>
            <label for="username" class="Auth_lable">
                Username: 
                <input type="text" placeholder="enter your username: " name="username" value="<?php echo esc_attr($username); ?>" minlength="4" maxlength="8" required class="ins" />
            </label>
            <label for="password" class="Auth_lable">
                Password: 
                <input type="password" placeholder="enter your password: " name="password" value="" minlength="8" maxlength="16" required class="ins" />
            </label>
            <div class="total_btn_link">
                <button type="submit" name="store_login" class="final_auth_btn">
                    Login
                </button>
                <a href="<?php echo esc_url(home_url("/index.php/signup")); ?>" class="change_auth_link">Signup</a>
            </div>
        </form>
        <?php if (!empty($message)): ?>
            <?php echo esc_html($message); ?>
        <?php endif; ?>
    </div>
</main>


<?php get_footer(); ?>






