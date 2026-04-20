<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Report Item</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container mt-5">
    <h2>Report Lost or Found Item</h2>
    <form action="" method="POST" class="card p-4">
        <input type="text" name="title" class="form-control mb-2" placeholder="Item Name (e.g. iPhone 13)" required>
        <select name="status" class="form-control mb-2">
            <option value="Lost">Lost</option>
            <option value="Found">Found</option>
        </select>
        <textarea name="description" class="form-control mb-2" placeholder="Description"></textarea>
        <input type="text" name="contact" class="form-control mb-2" placeholder="Your Phone/Email" required>
        <button type="submit" name="submit" class="btn btn-primary">Post Item</button>
    </form>

    <?php
    if(isset($_POST['submit'])){
        $title = $_POST['title'];
        $status = $_POST['status'];
        $desc = $_POST['description'];
        $contact = $_POST['contact'];

        $sql = "INSERT INTO items (title, status, description, contact_info) VALUES ('$title', '$status', '$desc', '$contact')";
        if(mysqli_query($conn, $sql)) {
            echo "<div class='alert alert-success mt-3'>Reported Successfully!</div>";
        }
    }
    ?>
    <br><a href="index.php">View All Items</a>
</body>
</html>