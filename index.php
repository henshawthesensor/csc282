<!DOCTYPE html>
<html>
<head>
    <title>Student Registration</title>
    <style>
        body { font-family: Arial, sans-serif; background: #fff; }
        .box { width: 400px; margin: 100px auto; padding: 20px; background: #fff;
               border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); border: 2px solid #c00; }
        h2 { text-align: center; color: #c00; }
        input { width: 100%; padding: 10px; margin: 10px 0; border-radius: 5px; border: 1px solid #c00; }
        button { width: 100%; padding: 10px; background: #c00; color: #fff; border: none; border-radius: 5px; cursor: pointer; }
        button:hover { background: #900; }
        a { display: block; text-align: center; margin-top: 10px; color: #c00; text-decoration: none; }
    </style>
</head>
<body>
<div class="box">
    <h2>Student Registration</h2>
    <form action="process.php" method="post">
        <input type="text" name="full_name" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="text" name="department" placeholder="Department" required>
        <input type="text" name="matric_number" placeholder="Matric Number" required>
        <button type="submit">Register</button>
    </form>
    <a href="view.php">View Students</a>
</div>
</body>
</html>
