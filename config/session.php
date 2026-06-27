<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/*
|--------------------------------------------------------------------------
| Flash Messages
|--------------------------------------------------------------------------
*/

if (!function_exists('set_flash')) {

    function set_flash($type, $message)
    {
        $_SESSION['flash'] = [
            'type' => $type,
            'message' => $message
        ];
    }
}

if (!function_exists('get_flash')) {

    function get_flash()
    {
        if (isset($_SESSION['flash'])) {

            $flash = $_SESSION['flash'];

            unset($_SESSION['flash']);

            return $flash;
        }

        return null;
    }
}

if (!function_exists('display_flash')) {

    function display_flash()
    {
        $flash = get_flash();

        if (!$flash) {
            return;
        }

        echo "
        <div class='flash-message {$flash['type']}'>
            {$flash['message']}
        </div>";
    }
}

/*
|--------------------------------------------------------------------------
| Authentication Helpers
|--------------------------------------------------------------------------
*/

if (!function_exists('is_logged_in')) {

    function is_logged_in()
    {
        return isset($_SESSION['user_id']);
    }
}

if (!function_exists('redirect_if_not_logged_in')) {

    function redirect_if_not_logged_in()
    {
        if (!is_logged_in()) {

            header("Location: /zira_store/pages/login.php");
            exit();
        }
    }
}

if (!function_exists('is_admin')) {

    function is_admin()
    {
        return (
            isset($_SESSION['role']) &&
            $_SESSION['role'] === 'admin'
        );
    }
}

if (!function_exists('redirect_if_not_admin')) {

    function redirect_if_not_admin()
    {
        if (!is_admin()) {

            header("Location: /zira_store/pages/login.php");
            exit();
        }
    }
}

?>