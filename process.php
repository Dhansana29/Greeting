<?php
// Check if the form was submitted using the POST method
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Get the name from the POST request and store it in a variable
    $name = $_POST['user_name'];

    // Redirect to welcome.php using a GET request 
    header("Location: welcome.php?name=" . urlencode($name));
    exit(); 
}
?>