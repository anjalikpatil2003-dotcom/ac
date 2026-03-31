<?php
session_start();

// LOGIN CHECK
if (!isset($_SESSION['user']) || $_SESSION['user'] == "") {
    header("Location: login.php");
    exit();
}

// DB CONNECTION
$conn = mysqli_connect("localhost", "root", "", "student");

// SEARCH
$search = "";
if (isset($_POST['search'])) {
    $search = $_POST['search_txt'];
}

// PAGINATION
$limit = 3;
$page = isset($_GET['page']) ? $_GET['page'] : 1;
$start = ($page - 1) * $limit;

// DELETE
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM students WHERE id=$id");
    header("Location: view.php");
    exit();
}

// QUERY
if ($search != "") {
    $query = "SELECT * FROM students WHERE name LIKE '%$search%' LIMIT $start,$limit";
    $total_query = "SELECT * FROM students WHERE name LIKE '%$search%'";
} else {
    $query = "SELECT * FROM students LIMIT $start,$limit";
    $total_query = "SELECT * FROM students";
}

$result = mysqli_query($conn, $query);
$total_result = mysqli_query($conn, $total_query);
$total_records = mysqli_num_rows($total_result);
$total_pages = ceil($total_records / $limit);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student List</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- ✅ Custom CSS (simple & samajhne layak) -->
    <style>

    /* Page background */
    body {
        background-color: #f8f9fa;
    }

    /* Heading style */
    h2 {
        font-weight: bold;
        color: #333;
    }

    /* Table header color change */
    .custom-head th {
        background-color: #0a84fd; /* dark color */
        color: white;
        text-transform: uppercase;
    }

    /* Table row hover effect */
    .table tbody tr:hover {
        background-color: #f1f1f1;
    }

    /* Search button color */
    .btn-warning {
        background-color: #ff8800;
        border: none;
    }

    /* Edit button */
    .btn-success {
        background-color: #198754;
        border: none;
    }

    /* Delete button */
    .btn-danger {
        background-color: #dc3545;
        border: none;
    }

    /* Logout button */
    .btn-primary {
        background-color: #007bff;
        border: none;
    }

    /* Pagination active page */
    .page-item.active .page-link {
        background-color: #007bff;
        border-color: #007bff;
        color: white;
    }

    </style>
</head>

<body>

<div class="container mt-5">

    <h2 class="text-center mb-4">Student List</h2>

    <!-- SEARCH -->
    <form method="post" class="d-flex justify-content-center mb-4">
        <input type="text" name="search_txt" class="form-control w-50 me-2" placeholder="type..." value="<?php echo $search; ?>">
        <button type="submit" name="search" class="btn btn-warning">Search</button>
    </form>

    <!-- TABLE -->
    <div class="table-responsive">
        <table class="table table-bordered table-striped text-center">
            <thead class="custom-head"> <!-- 👈 yaha color change -->
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Course</th>
                    <th>Gender</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $row['name']; ?></td>
                    <td><?php echo $row['email']; ?></td>
                    <td><?php echo $row['phone']; ?></td>
                    <td><?php echo $row['course']; ?></td>
                    <td><?php echo $row['gender']; ?></td>
                    <td>
                        <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-success btn-sm">Edit</a>
                        <a href="view.php?delete=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete?')">Delete</a>
                    </td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
    </div>

    <!-- PAGINATION -->
    <nav class="d-flex justify-content-center">
        <ul class="pagination">
            <?php for ($i = 1; $i <= $total_pages; $i++) { ?>
                <li class="page-item <?php echo ($i == $page) ? 'active' : ''; ?>">
                    <a class="page-link" href="view.php?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                </li>
            <?php } ?>
        </ul>
    </nav>

    <!-- LOGOUT -->
    <div class="text-center mt-4">
        <form action="logout.php" method="post">
            <button type="submit" class="btn btn-primary px-4">Logout</button>
        </form>
    </div>

</div>

</body>
</html>