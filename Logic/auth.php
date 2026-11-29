<?php 

if (!defined("ABSPATH")) {
    exit;
}

function store_signup($username, $email, $password) {
    $username = sanitize_user(trim($username));
    $email = sanitize_email(trim(strtolower($email)));

    if (strlen($username) < 4 || strlen($username) > 8) {
        return new WP_Error(
            "Invalid_username",
            "Username must be between 4, 8 character"
        );
    }
    if (strlen($email) < 4 || strlen($email) > 32) {
        return new WP_Error(
            "Invalid_email",
            "Email must be between 4, 32 character"
        );
    }
    if (!is_email($email)) {
        return new WP_Error(
            "Invalid_email_format",
            "Invalid email format"
        );
    }
    if (strlen($password) < 8 || strlen($password) > 16) {
        return new WP_Error(
            "Invalid_password",
            "Password must be between 8, 16 character"
        );
    }

    if (username_exists($username) || email_exists($email)) {
        return new WP_Error(
            "Conflict_error",
            "This username or email already exists"
        );
    }

    return wp_create_user($username, $password, $email);
}

function store_login($username, $password) {
    $username = sanitize_user(trim($username));
    
    if (strlen($username) < 4 || strlen($username) > 8) {
        return new WP_Error(
            "Invalid_username",
            "Username must be between 4, 8 character"
        );
    }
    if (strlen($password) < 8 || strlen($password) > 16) {
        return new WP_Error(
            "Invalid_password",
            "Password must be between 8, 16 character"
        );
    }

    $User = wp_signon([
        "user_login"=>$username,
        "user_password"=>$password,
        "remember"=>true,
    ], is_ssl());

    if (is_wp_error($User)) {
        return new WP_Error(
            "Login_failed",
            "Incorrect username or password"
        );
    }

    return $User->ID;
}

function store_profile() {
    $User = wp_get_current_user();

    if (!$User->exists()) {
        return new WP_Error(
            "Not_login",
            "Not login. login first"
        );
    }

    return [
        "id"=>$User->ID,
        "username"=>$User->user_login,
        "email"=>$User->user_email
    ];
}

function store_delete_user() {
    $User = wp_get_current_user();

    if (!$User->exists()) {
        return new WP_Error(
            "Not_login",
            "Not login. login first"
        );
    }

    require_once ABSPATH . "wp-admin/includes/user.php";

    if (user_can($User, "manage_options")) {
        return new WP_Error("Admin_forbiden", "Admins can not delete their accs");
    }

    $DeleteUser = wp_delete_user($User->ID);

    if (!$DeleteUser) {
        return new WP_Error(
            "Not found",
            "User not found for delete"
        );
    }

    return true;
}

function store_edit_user($username, $email) {
    $User = wp_get_current_user();

    if (!$User->exists()) {
        return new WP_Error(
            "Not_login",
            "Not login. login first"
        );
    }

    if ($username === "" && $email === "") {
        return new WP_Error(
            "Nothing_to_edit",
            "Username or email is required"
        );
    }


    if (!empty($username)) {
        $username = sanitize_user(trim($username));

        if (strlen($username) < 4 || strlen($username) > 8) {
            return new WP_Error(
                "Invalid_username",
                "Username must be between 4, 8 character"
            );
        }

        $usernameExists = username_exists($username);

        if ($usernameExists && (int) $usernameExists !== (int) $User->ID) {
            return new WP_Error(
                "Conflict_error",
                "This username or email already exists"
            );
        }
    }
    if (!empty($email)) {
        $email = sanitize_email(trim(strtolower($email)));

        if (strlen($email) < 4 || strlen($email) > 32) {
            return new WP_Error(
                "Invalid_email",
                "Email must be between 4, 32 charcter"
            );
        }
        if (!is_email($email)) {
            return new WP_Error(
                "Invalid_email_format",
                "Email must be between 4, 32 character"
            );
        }

        $emailExists = email_exists($email);

        if ($emailExists && (int) $emailExists !== (int) $User->ID) {
            return new WP_Error(
                "Conflict_error",
                "This username or email already exists"
            );
        }
    }

    global $wpdb;

    if ($wpdb->query("START TRANSACTION") === false) {
        return new WP_Error(
            "Server error",
            "Somthing went wrong. please try again"
        );
    }

    try {
        if (!empty($username)) {
            $UpdateUsername = $wpdb->update(
                $wpdb->users,
                ["user_login"=>$username],
                ["ID"=>$User->ID] 
            );

            if ($UpdateUsername === false) {
                throw new Exception("Somthing went wrong. please try again");
            }
        }
        if (!empty($email)) {
            $UpdateEmail = $wpdb->update(
                $wpdb->users,
                ["user_email"=>$email],
                ["ID"=>$User->ID] 
            );

            if ($UpdateEmail === false) {
                throw new Exception("Somthing went wrong. please try again");
            }
        }
        if ($wpdb->query("COMMIT") === false) {
            throw new Exception("Somthing went wrong. please try again");
        }
    }
    catch (Throwable $Err) {
        $wpdb->query("ROLLBACK");
        error_log($Err->getMessage());
        return new WP_Error(
            "Server_error_to_update_user",
            "Error from server. please try later"
        );
    }

    clean_user_cache($User->ID);
    wp_set_current_user($User->ID);
    wp_set_auth_cookie($User->ID, false, is_ssl());

    return true;
}

function store_edit_password($OldPassword, $NewPassword, $ConfirmPassword) {
    $User = wp_get_current_user();

    if (!$User->exists()) {
        return new WP_Error(
            "Not_login",
            "Not login. login first"
        );
    }

    if ($NewPassword !== $ConfirmPassword) {
        return new WP_Error(
            "Not_match",
            "New password is not match with confirm password"
        );
    }

    if (strlen($OldPassword) < 8 || strlen($OldPassword) > 16) {
        return new WP_Error(
            "Invalid_oldpassword",
            "Old password must be between 8, 16 character"
        );
    }
    if (strlen($NewPassword) < 8 || strlen($NewPassword) > 16) {
        return new WP_Error(
            "Invalid_newpassword",
            "New password must be between 8, 16 character"
        );
    }

    if (!wp_check_password($OldPassword, $User->user_pass, $User->ID)) {
        return new WP_Error(
            "Incorrect_password",
            "Incorrect password"
        );
    }

    if ($User->user_pass === $NewPassword) {
        return new WP_Error(
            "Same_pass",
            "This new password already for you"
        );
    }

    $UpdateUserPass = wp_update_user([
        "user_pass"=>$NewPassword,
        "ID"=>$User->ID 
    ]);

    if (is_wp_error($UpdateUserPass)) {
        return new WP_Error(
            "Server_error_to_update_user_pass",
            "Error from server. please try later"
        );
    }

    return true;
}


?>








