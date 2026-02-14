<?php 
include('../config/db.php'); 

// Handle Status Update
if(isset($_GET['action']) && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $status = mysqli_real_escape_string($conn, $_GET['action']);
    mysqli_query($conn, "UPDATE reviews SET status = '$status' WHERE id = $id");
    header("Location: manage_reviews.php");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Manage Reviews | Admin Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { --admin-dark: #121212; }
        body { background: #f8f9fa; font-family: 'Segoe UI', sans-serif; }
        .status-badge { padding: 5px 15px; border-radius: 50px; font-size: 12px; font-weight: 700; }
        .bg-pending { background: #fff3cd; color: #856404; }
        .bg-approved { background: #d1e7dd; color: #0f5132; }
        .bg-rejected { background: #f8d7da; color: #842029; }
    </style>
</head>
<body>
    <div class="container py-5">
        <h2 class="fw-black mb-4">Review <span class="text-danger">Moderation</span></h2>
        
        <div class="table-responsive bg-white rounded-4 shadow-sm p-4">
            <table class="table align-middle">
                <thead>
                    <tr class="text-muted small text-uppercase">
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Rating</th>
                        <th>Message</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $res = mysqli_query($conn, "SELECT * FROM reviews ORDER BY id DESC");
                    while($row = mysqli_fetch_assoc($res)) {
                        $statusClass = "bg-" . $row['status'];
                    ?>
                    <tr>
                        <td class="fw-bold"><?php echo $row['order_id']; ?></td>
                        <td><?php echo $row['customer_name']; ?></td>
                        <td class="text-warning"><?php echo str_repeat('★', $row['rating']); ?></td>
                        <td><small class="text-muted"><?php echo substr($row['message'], 0, 50); ?>...</small></td>
                        <td><span class="status-badge <?php echo $statusClass; ?>"><?php echo strtoupper($row['status']); ?></span></td>
                        <td class="text-end">
                            <a href="?action=approved&id=<?php echo $row['id']; ?>" class="btn btn-sm btn-success rounded-3 me-1">Approve</a>
                            <a href="?action=rejected&id=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger rounded-3">Reject</a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>