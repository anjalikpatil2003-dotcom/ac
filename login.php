<?php
session_start();

$conn = mysqli_connect("localhost", "root", "", "student");

// Login check
if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if ($username == "admin" && $password == "1234") {
        $_SESSION['user'] = $username;
        header("Location: view.php");
        exit();
    } else {
        $error = "Invalid Username or Password!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>

<meta name="viewport" content="width=device-width, initial-scale=1">

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

/* Body */
body {
    height: 100vh;
    background-image: url('https://cdn.wallpapersafari.com/5/60/PnvTkU.jpg');
    background-size: cover;
    background-position: center;
}


/*Login Box */
.login-box {
    background: lightgray;
    padding: 35px;
    border-radius: 10px;
}


/* Heading Center */
h2 {
    text-align: center;
}


/*Button Full Width */
button {
    width: 100%;
}

</style>

</head>

<body class="d-flex justify-content-center align-items-center">

<div class="container">
    <div class="row justify-content-center">

        <div class="col-md-4 col-sm-10">

            <div class="login-box shadow">

                <h2>Login</h2>

                <?php if(isset($error)) echo "<p class='text-danger text-center'>$error</p>"; ?>

                <form method="POST">

                    <!-- Username -->
                    <div class="mb-3">
                        <input type="text" name="username" class="form-control" placeholder="Enter Username" required>
                    </div>

                    <!-- Password -->
                    <div class="mb-3">
                        <input type="password" name="password" class="form-control" placeholder="Enter Password" required>
                    </div>

                    <!-- Button -->
                    <button type="submit" name="login" class="btn btn-primary">
                        Login
                    </button>

                </form>

            </div>

        </div>

    </div>
</div>

</body>
</html>