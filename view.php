<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "henshaw_dtb";

$conn = new mysqli($servername, $username, $password);
$conn->query("CREATE DATABASE IF NOT EXISTS $dbname");
$conn->select_db($dbname);
$conn->query("CREATE TABLE IF NOT EXISTS student_records (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    department VARCHAR(100) NOT NULL,
    matric_number VARCHAR(50) NOT NULL
)");
?>
<!DOCTYPE html>
<html>
<head>
    <title>View Students</title>
    <style>
        body { font-family: Arial, sans-serif; background: #fff; }
        table { border-collapse: collapse; width: 80%; margin: 50px auto; background: #fff; border: 2px solid #c00; }
        th, td { border: 1px solid #c00; padding: 10px; text-align: center; }
        th { background: #c00; color: #fff; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        a { display: block; width: 100px; margin: 20px auto; text-align: center;
            color: #fff; background: #c00; padding: 10px; border-radius: 5px; text-decoration: none; }
        a:hover { background: #900; }
    </style>
</head>
<body>
    <table>
        <tr>
            <th>ID</th>
            <th>Full Name</th>
            <th>Email</th>
            <th>Department</th>
            <th>Matric Number</th>
        </tr>
        <?php
        $result = $conn->query("SELECT * FROM student_records");
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>{$row['id']}</td>
                        <td>{$row['full_name']}</td>
                        <td>{$row['email']}</td>
                        <td>{$row['department']}</td>
                        <td>{$row['matric_number']}</td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='5'>No records found</td></tr>";
        }
        $conn->close();
        ?>
    </table>
    <a href="index.php">Back</a>
</body>
</html>
