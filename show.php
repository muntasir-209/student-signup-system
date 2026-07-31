<?php
include "db.php";
$result = $conn->query("SELECT id, name, email, phone, created_at FROM users ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Student Data</title>
<style>
*{box-sizing:border-box}body{font-family:Arial,sans-serif;background:#f2f4f7;margin:0;padding:35px}
.container{max-width:1050px;margin:auto;background:#fff;padding:30px;border-radius:14px;box-shadow:0 8px 25px rgba(0,0,0,.1)}
h1{text-align:center;margin-top:0}.table-wrap{overflow-x:auto}
table{width:100%;border-collapse:collapse;margin-top:20px}th,td{padding:12px;border:1px solid #ddd;text-align:center}
th{background:#2563eb;color:#fff}tr:nth-child(even){background:#f7f7f7}
.back{display:inline-block;margin-top:20px;padding:10px 20px;background:#333;color:#fff;text-decoration:none;border-radius:7px}
.empty{padding:20px;text-align:center}
</style>
</head>
<body>
<div class="container">
<h1>Registered Students</h1>
<div class="table-wrap">
<table>
<tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Created At</th></tr>
<?php if ($result && $result->num_rows > 0): ?>
<?php while ($row = $result->fetch_assoc()): ?>
<tr>
<td><?= (int)$row["id"] ?></td>
<td><?= htmlspecialchars($row["name"]) ?></td>
<td><?= htmlspecialchars($row["email"]) ?></td>
<td><?= htmlspecialchars($row["phone"]) ?></td>
<td><?= htmlspecialchars($row["created_at"]) ?></td>
</tr>
<?php endwhile; ?>
<?php else: ?>
<tr><td colspan="5" class="empty">No data found</td></tr>
<?php endif; ?>
</table>
</div>
<a href="index.php" class="back">← Back to Signup</a>
</div>
</body>
</html>
<?php $conn->close(); ?>