<?php 
include('../config/db.php'); 

// Delete inquiry
if(isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM contact_inquiries WHERE id = $id");
    header("Location: manage_contacts.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Inquiries | Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; font-family: 'Segoe UI', sans-serif; }
        .table-card { background: #fff; border-radius: 20px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); overflow: hidden; }
        .thead-dark { background: #121212; color: #fff; }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold">Contact Form <span class="text-danger">Inquiries</span></h2>
            <a href="dashboard.php" class="btn btn-dark rounded-pill px-4">Dashboard</a>
        </div>

        <div class="table-card">
            <table class="table table-hover mb-0">
                <thead class="thead-dark">
                    <tr>
                        <th class="ps-4">Date</th>
                        <th>Sender</th>
                        <th>Contact</th>
                        <th>Subject</th>
                        <th>Message</th>
                        <th class="pe-4 text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $res = mysqli_query($conn, "SELECT * FROM contact_inquiries ORDER BY id DESC");
                    while($row = mysqli_fetch_assoc($res)) {
                        echo "<tr>
                            <td class='ps-4'>".date('d M, Y', strtotime($row['submitted_at']))."</td>
                            <td><strong class='d-block'>{$row['name']}</strong><small class='text-muted'>{$row['email']}</small></td>
                            <td>{$row['phone']}</td>
                            <td>{$row['subject']}</td>
                            <td><small class='text-muted'>".substr($row['message'], 0, 50)."...</small></td>
                            <td class='pe-4 text-end'>
                                <a href='?delete={$row['id']}' class='btn btn-sm btn-outline-danger border-0' onclick='return confirm(\"Delete this inquiry?\")'><i class='fas fa-trash'></i></a>
                            </td>
                        </tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>