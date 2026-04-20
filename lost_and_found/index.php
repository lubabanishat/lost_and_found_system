<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Lost and Found System</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container mt-5">
    <div class="d-flex justify-content-between">
        <h2>Recent Reports</h2>
        <a href="report.php" class="btn btn-success">Report New Item</a>
    </div>
    
    <table class="table mt-3">
        <thead>
            <tr>
                <th>Title</th>
                <th>Status</th>
                <th>Description</th>
                <th>Contact Info</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $result = mysqli_query($conn, "SELECT * FROM items ORDER BY id DESC");
            while($row = mysqli_fetch_assoc($result)) {
                $color = ($row['status'] == 'Lost') ? 'text-danger' : 'text-success';
                echo "<tr>
                        <td>{$row['title']}</td>
                        <td class='$color'><strong>{$row['status']}</strong></td>
                        <td>{$row['description']}</td>
                        <td>{$row['contact_info']}</td>
                        <td>{$row['created_at']}</td>
                      </tr>";
            }
            ?>
        </tbody>
    </table>
</body>
</html>