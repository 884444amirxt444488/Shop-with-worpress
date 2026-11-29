<?php 

if (!defined("ABSPATH")) {
    exit;
}

function add_product_to_user_cart($productid) {
    $User = wp_get_current_user();

    if (!$User->exists()) {
        return new WP_Error(
            "Not_login",
            "Not login. login first"
        );
    }

    $productid = filter_var($productid, FILTER_VALIDATE_INT);

    if ($productid === false || $productid <= 0) {
        return new WP_Error(
            "Invalid_req",
            "Invalid req"
        );
    }

    global $wpdb;

    $IsProductFound = $wpdb->get_row(
        $wpdb->prepare(
            "SELECT * FROM products WHERE id = %d",
            $productid
        )
    );

    if ($IsProductFound === null) {
        return new WP_Error(
            "Not_found",
            "Product not found for add to your cart"
        );
    }

    $IsUserHaveCart = $wpdb->get_row(
        $wpdb->prepare(
            "SELECT * FROM user_shopping_cart WHERE userid = %d AND productid = %d",
            $User->ID, $productid
        )
    );

    if ($IsUserHaveCart === null) {
        $AddProductToCart = $wpdb->insert(
            "user_shopping_cart",
            [
                "userid"=>$User->ID,
                "productid"=>$productid
            ],
            [
                "%d",
                "%d"
            ]
        );
        if ($AddProductToCart === false) {
            return new WP_Error(
                "Not_added",
                "Somthing went wrong. please try again"
            );
        }
    }

    return true;
}

function delete_one_product_from_user_cart($productid) {
    $User = wp_get_current_user();

    if (!$User->exists()) {
        return new WP_Error(
            "Not_login",
            "Not login. login first"
        );
    }

    $productid = filter_var($productid,  FILTER_VALIDATE_INT);

    if ($productid === false || $productid <= 0) {
        return new WP_Error(
            "Invalid_req",
            "Invalid req"
        );
    }

    global $wpdb;

    $DeleteProductFromUserCart = $wpdb->delete(
        "user_shopping_cart",
        [
            "userid"=>$User->ID,
            "productid"=>$productid
        ],
        [
            "%d",
            "%d"
        ]
    );

    if ($DeleteProductFromUserCart === false) {
        return new WP_Error(
            "Server_error",
            "Somthing went wrong. please try again"
        );
    }
    
    return true;
}

function delete_all_from_user_cart() {
    $User = wp_get_current_user();

    if (!$User->exists()) {
        return new WP_Error(
            "Not_login",
            "Not login. login first"
        );
    }

    global $wpdb;

    $DeleteAllProductsFromUserCart = $wpdb->delete(
        "user_shopping_cart",
        [
            "userid"=>$User->ID 
        ],
        [
            "%d"
        ]
    );

    if ($DeleteAllProductsFromUserCart === false) {
        return new WP_Error(
            "Server_error",
            "Somthing went wrong. please try again"
        );
    }
    if ($DeleteAllProductsFromUserCart === 0) {
        return new WP_Error(
            "Nothing_to_delete",
            "Nothing to delete product from your cart"
        );
    }

    return true;
}

function get_user_shopping_cart() {
    $User = wp_get_current_user();

    if (!$User->exists()) {
        return new WP_Error(
            "Not_login",
            "Not login. login first"
        );
    }

    global $wpdb;

    $GetUserCart = $wpdb->get_results(
        $wpdb->prepare(
            "SELECT * FROM user_shopping_cart AS UPC INNER JOIN products AS PR ON UPC.productid = PR.id WHERE userid = %d",
            $User->ID 
        )
    );

    if ($wpdb->last_error !== "") {
        return new WP_Error(
            "Server_error",
            "Somthing went wrong. please try again"
        );
    }

    return $GetUserCart;
}

function update_user_shopping_cart($productid, $quantity) {
    $User = wp_get_current_user();

    if (!$User->exists()) {
        return new WP_Error(
            "Not_login",
            "Not login. login first"
        );
    }

    $productid = filter_var($productid, FILTER_VALIDATE_INT);
    $quantity = filter_var($quantity, FILTER_VALIDATE_INT);

    if ($productid === false || $productid <= 0 || $quantity === false || $quantity <= 0) {
        return new WP_Error(
            "Invalid_req",
            "Invalid req"
        );
    }

    global $wpdb;

    $Products = $wpdb->get_row(
        $wpdb->prepare(
            "SELECT * FROM products WHERE id = %d",
            $productid
        )
    );

    if ($Products === null) {
        return new WP_Error(
            "Not_found",
            "This product is not found"
        );
    }

    if ($Products->productstock < $quantity) {
        return new WP_Error(
            "Not_enouth_stock",
            "Not enouth stock. avalible: $Products->productstock"
        );
    }

    $IsProductFoundInUserCart = $wpdb->get_row(
        $wpdb->prepare(
            "SELECT 1 FROM user_shopping_cart WHERE userid = %d AND productid = %d",
            $User->ID, $productid
        )
    );

    if ($IsProductFoundInUserCart === null) {
        return new WP_Error(
            "Not_found",
            "This product not exists in your cart"
        );
    }

    $UpdateUserCart = $wpdb->update(
        "user_shopping_cart",
        [
            "quantity"=>$quantity
        ],
        [
            "userid"=>$User->ID,
            "productid"=>$productid
        ],
        [
            "%d"
        ],
        [
            "%d",
            "%d"
        ]
    );

    if ($UpdateUserCart === false) {
        return new WP_Error(
            "Server_error",
            "Somthing went wrong. please try again"
        );
    }


    return true;
}


function save_user_addres($address) {
    $User = wp_get_current_user();

    if (!$User->exists()) {
        return new WP_Error(
            "Not_login",
            "Not login. login first"
        );
    }

    $address = sanitize_textarea_field($address);

    if (empty($address)) {
        return new WP_Error(
            "Invalid_address",
            "Invalid address."
        );
    }

    $AddAddress = update_user_meta(
        $User->ID,
        "address",
        $address
    );

    if ($AddAddress === false) {
        $GetSavedAddress = get_user_meta(
            $User->ID,
            "address",
            true 
        );

        if ($GetSavedAddress === $address) {
            return new WP_Error(
                "Same_address",
                "This address already for you"
            );
        }

        return new WP_Error(
            "Server_error_to_add_address",
            "Somthing went wrong. please try again"
        );
    }

    return true;
}



function final_payment() {
    $User = wp_get_current_user();

    if (!$User->exists()) {
        return new WP_Error(
            "Not_login",
            "Not login. login first"
        );
    }

    $IsUserHaveAddress = get_user_meta(
        $User->ID,
        "address",
        true 
    );

    if (empty($IsUserHaveAddress)) {
        return "DONT_HAVE_ADDRESS";
    }


    global $wpdb;

    if ($wpdb->query("START TRANSACTION") === false) {
        return new WP_Error(
            "Server_error_to_start_transaction",
            "Somthing went wrong. please try again"
        );
    }

    try {
        $GetUserCart = $wpdb->get_results(
            $wpdb->prepare(
                "SELECT * FROM user_shopping_cart AS USC INNER JOIN products AS PR ON USC.productid = PR.id WHERE userid = %d",
                $User->ID 
            )
        );

        if (empty($GetUserCart)) {
            throw new Exception("Your cart is empty");
        }

        $TotalPrice = 0;

        foreach($GetUserCart as $UC) {
            
            $TotalPrice += $UC->quantity * $UC->productprice;

            $UpdateProducts = $wpdb->query(
                $wpdb->prepare(
                    "UPDATE products SET productstock = productstock - %d WHERE id = %d AND productstock >= %d",
                    $UC->quantity, $UC->productid, $UC->quantity
                )
            );

            if ($UpdateProducts === false || $UpdateProducts === 0) {
                throw new Exception("Somthing went wrong. please try again");
            }

            $AddToProductsDecrease = $wpdb->insert(
                "products_decrease",
                [
                    "userid"=>$User->ID,
                    "productid"=>$UC->productid,
                    "productname"=>$UC->productname,
                    "quantity"=>$UC->quantity,
                    "price"=>$UC->productprice,
                    "status"=>false
                ],
                [
                    "%d",
                    "%d",
                    "%s",
                    "%d",
                    "%f",
                    "%d",
                ]
            );

            if ($AddToProductsDecrease === false || $AddToProductsDecrease === 0) {
                throw new Exception("Somthing went wrong. please try again");
            }
        }

        $AddPayment = $wpdb->insert(
            "payment",
            [
                "userid"=>$User->ID,
                "total_price"=>$TotalPrice
            ],
            [
                "%d",
                "%f"
            ]
        );

        if ($AddPayment === false || $AddPayment === 0) {
            throw new Exception("Somthing went wrong. please try again");
        }

        $AddToTransPort = $wpdb->insert(
            "transform",
            [
                "userid"=>$User->ID,
                "username"=>$User->user_login,
                "status"=>false,
                "total_price"=>$TotalPrice
            ],
            [
                "%d",
                "%s",
                "%d"
            ]
        );

        if ($AddToTransPort === false || $AddToTransPort === 0) {
            throw new Exception("Somthing went wrong. please try again");
        }

        $ClearShoppingCart = $wpdb->delete(
            "user_shopping_cart",
            [
                "userid"=>$User->ID 
            ],
            [
                "%d"
            ]
        );

        if ($ClearShoppingCart === false || $ClearShoppingCart === 0) {
            throw new Exception("Somthing went wrong. please try again");
        }

        if ($wpdb->query("COMMIT") === false) {
            throw new Exception("Somthing went wrong. please try again");
        }
    }
    catch (Throwable $Error) {
        $wpdb->query("ROLLBACK");
        error_log($Error->getMessage());
        return new WP_Error(
            "Server_error",
            $Error->getMessage()
        );
    }

    return true;
}



?>







