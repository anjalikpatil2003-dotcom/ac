<?php
$conn = mysqli_connect("localhost", "root", "", "student");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// insert data
if(isset($_POST['submit'])) {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $course = $_POST['course'];
    $gender = $_POST['gender'];

    $sql = "INSERT INTO students (name, email, phone, course, gender)
            VALUES ('$name', '$email', '$phone', '$course', '$gender')";

    if(mysqli_query($conn, $sql)) {
        echo "<script>alert('Data Added Successfully');</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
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

/* Body*/
body {
    height: 100vh;
    background-image: url('https://i.pinimg.com/736x/bd/40/86/bd4086b073a75c535b043662fe40030f.jpg');
    background-size: cover;
    background-position: center;
}


/*Form Box Design */
.form-box {
    background: #ebe9e1;
    padding: 25px;
    border-radius: 10px;
}


/*Heading Center */
h3 {
    text-align: center;
}


/* Radio Button Spacing */
input[type="radio"] {
    margin-left: 10px;
}


/* Button Full Width */
button {
    width: 100%;
}

</style>

</head>

<body class="d-flex justify-content-center align-items-center">

<div class="container">

    <div class="row justify-content-center">
        
        <div class="col-md-5 col-sm-10">

            <form method="POST" class="form-box shadow">

                <h3>Student Admission</h3>

                <!-- Name -->
                <div class="mb-3">
                    <label>Name</label>
                    <input type="text" name="name" class="form-control" required>
                </div>

                <!-- Email -->
                <div class="mb-3">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>

                <!-- Phone -->
                <div class="mb-3">
                    <label>Phone</label>
                    <input type="text" name="phone" class="form-control" required>
                </div>

                <!-- Course -->
                <div class="mb-3">
                    <label>Course</label>
                    <select name="course" class="form-select">
                        <option>BCA</option>
                        <option>BBA</option>
                        <option>BSc</option>
                    </select>
                </div>

                <!-- Gender -->
                <div class="mb-3">
                    <label>Gender</label><br>
                    <input type="radio" name="gender" value="Male" required> Male
                    <input type="radio" name="gender" value="Female" required> Female
                </div>

                <!-- Button -->
                <button type="submit" name="submit" class="btn btn-success">
                    Submit
                </button>

                <!-- View Button -->
                <div class="text-center mt-3">
                    <a href="view.php" class="btn btn-primary">View Data</a>
                </div>

            </form>

        </div>

    </div>

</div>

</body>
</html>