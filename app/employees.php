<?php
$host = "localhost";
$user = "webuser";
$pass = "StrongPassword!";
$dbname = "companydb";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT id, name, department FROM employees";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>Employees</title>
<style>
body { font-family: Arial, sans-serif; margin: 30px; }
table { border-collapse: collapse; width: 70%; }
th, td { border: 1px solid #999; padding: 10px; text-align: left; }
th { background-color: #f2f2f2; }
</style>
</head>
<body>
<h2>Employee List</h2>
<table>
<tr>
<th>ID</th>
<th>Name</th>
<th>Department</th>
</tr>

<?php
if ($result->num_rows > 0) {
while($row = $result->fetch_assoc()) {
echo "<tr>
<td>{$row['id']}</td>
<td>{$row['name']}</td>
<td>{$row['department']}</td>
</tr>";
}
} else {
echo "<tr><td colspan='3'>No records found</td></tr>";
}
$conn->close();
?>
</table>
</body>
</html>
