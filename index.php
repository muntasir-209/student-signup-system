<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Student Signup System</title>
<style>
*{box-sizing:border-box}body{font-family:Arial,sans-serif;background:#f2f4f7;margin:0;padding:40px}
.container{max-width:480px;margin:30px auto;background:#fff;padding:32px;border-radius:14px;box-shadow:0 8px 25px rgba(0,0,0,.1)}
h1{text-align:center;margin:0 0 25px;color:#222}label{display:block;margin:14px 0 6px;font-weight:bold}
input{width:100%;padding:12px;border:1px solid #ccc;border-radius:7px;font-size:15px}
button{width:100%;padding:12px;margin-top:20px;border:0;border-radius:7px;background:#2563eb;color:#fff;font-size:16px;cursor:pointer}
button:hover{opacity:.9}.show-btn{background:#16a34a}
</style>
</head>
<body>
<div class="container">
<h1>Student Signup</h1>
<form action="signup.php" method="POST">
<label>Name</label><input type="text" name="name" placeholder="Enter your name" required>
<label>Email</label><input type="email" name="email" placeholder="Enter your email" required>
<label>Phone</label><input type="text" name="phone" placeholder="Enter your phone number">
<label>Password</label><input type="password" name="password" placeholder="Enter password" required>
<button type="submit">Signup</button>
</form>
<form action="show.php" method="GET">
<button type="submit" class="show-btn">Show Data</button>
</form>
</div>
</body>
</html>