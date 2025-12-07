<?php
function sanitize($v)
{
    return htmlspecialchars(trim($v), ENT_QUOTES);
}
function is_logged()
{
    session_start();
    return isset($_SESSION['user_id']);
}
function require_login()
{
    session_start();
    if (!isset($_SESSION['user_id'])) {
        header('Location: index.php');
        exit;
    }
}
?>