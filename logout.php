<?php
session_start();
session_destroy();
?>

<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

/* Body Center */

body {
    height: 100vh;
    display: flex;
    justify-content: center;  
    align-items: center;      
}

 /* Logout Box */
.logout-box {
    background: white;
    padding: 30px;
    border-radius: 10px;
    text-align: center;
}


/* Heading*/
.logout-box h2 {
    margin-bottom: 15px;
}

</style>
</head>

<body>

<div class="logout-box">
    <h2>You have been logged out</h2>
    <a href="login.php" class="btn btn-primary">Login Again</a>
</div>

</body>
</html>