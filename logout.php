<?php
include 'connection.php';
session_start();

// 1. Remove remember_token from the database (via active session OR cookie fallback)
if (isset($_SESSION['email'])) {
    mysqli_execute_query($conn, "UPDATE signup SET remember_token = NULL WHERE email = ?", [$_SESSION['email']]);
} elseif (isset($_COOKIE['remember_token'])) {
    mysqli_execute_query($conn, "UPDATE signup SET remember_token = NULL WHERE remember_token = ?", [$_COOKIE['remember_token']]);
}

// 2. Delete the remember_token browser cookie
if (isset($_COOKIE['remember_token'])) {
    setcookie("remember_token", "", [
        'expires'  => time() - 3600,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
}

// 3. Clear session variables
$_SESSION = [];

// 4. Destroy the server-side session
session_destroy();

// 5. Prevent back-button caching and redirect to login
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
//• no-store: The strongest directive; tells the browser never to save any copy of the response to disk or memory.
//• no-cache: Forces the browser to revalidate with the server before using a cached copy (included as a fallback for older HTTP/1.0 caches).
//• must-revalidate: Prohibits caches from serving stale content under any circumstances if validation fails.
//• max-age=0: Marks the response as immediately expired (0 seconds old).

header("Pragma: no-cache"); 
//Pragma is an old HTTP/1.0 header field used to pass special instructions to browsers and intermediate proxy servers

header("Location: login.php");
exit();
