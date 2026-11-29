<?php 
/*
Template Name: Store Signup
*/

if (!defined("ABSPATH")) {
    exit;
}

$message = "";
$username = "";
$email = "";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["store_signup"])) {
    if (!isset($_POST["store_signup_nonce"]) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST["store_signup_nonce"])) , "store_signup_action")) {
        $message = "Invalid req";
    }
    else {
        $username = isset($_POST["username"]) ? wp_unslash($_POST["username"]) : "";
        $email = isset($_POST["email"]) ? wp_unslash($_POST["email"]) : "";
        $password = isset($_POST["password"]) ? (string) wp_unslash($_POST["password"]) : "";
        
        if ($username === "" || $email === "" || $password === "") {
            $message = "Username, email and password are required";
        }
        else {
            $Signup = store_signup($username, $email, $password);

            if (is_wp_error($Signup)) {
                $message = $Signup->get_error_message();
            }
            else {
                wp_set_current_user($Signup);
                wp_set_auth_cookie($Signup, false, is_ssl());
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
        <h4 class="auth_title">****Signup****</h4>
        <form method="post">
            <?php wp_nonce_field("store_signup_action", "store_signup_nonce"); ?>
            <label for="username" class="Auth_lable">
                Username: 
                <input type="text" placeholder="enter your username: " name="username" value="<?php echo esc_attr($username); ?>" minlength="4" maxlength="8" required class="ins" />
            </label>
            <label for="email" class="Auth_lable">
                Email: 
                <input type="email" placeholder="enter your email: " name="email" value="<?php echo esc_attr($email); ?>" minlength="4" maxlength="32" required class="ins" />
            </label>
            <label for="password" class="Auth_lable">
                Password: 
                <input type="password" placeholder="enter your password: " name="password" value="" minlength="8" maxlength="16" required class="ins" />
            </label>
            <div class="total_btn_link">
                <button type="submit" name="store_signup" class="final_auth_btn">
                    Signup
                </button>
                <a href="<?php echo esc_url(home_url("/index.php/login")); ?>" class="change_auth_link">Login</a>
            </div>
        </form>
        <?php if (!empty($message)): ?>
            <?php echo esc_html($message); ?>
        <?php endif; ?>
    </div>
</main>

<?php get_footer(); ?>










