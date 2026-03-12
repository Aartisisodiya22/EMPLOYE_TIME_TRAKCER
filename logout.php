<?php 

session_start();
require_once "database.php";

// Check if user is logged in
if (isset($_SESSION['id']) && isset($_SESSION['name'])) {
    // Get user ID and current time
    $userid = $_SESSION['id'];
    $logout_time = date('Y-m-d H:i:s');

    // Update the logout time in the database
    $sql = "UPDATE `login_record` SET `logout_time`='$logout_time' WHERE user_id = '$userid'";
    $result = mysqli_query($conn, $sql);

    // Check if the update was successful
    if ($result) {
        // Unset all of the session variables
        session_unset();

        // destroy the session
        session_destroy();

        // Redirect to the login page
        header("Location: index.php");
        exit();
    } else {
        echo "Error updating logout time: " . mysqli_error($conn);
    }
} else {
    // If user is not logged in, simply redirect to the login page
    header("Location: index.php");
    exit();
}
?>