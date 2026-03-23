<?php
require_once __DIR__ . '/db.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $department = trim($_POST['department'] ?? '');

    if ($name !== '' && $department !== '') {
        $stmt = $conn->prepare("INSERT INTO employees (name, department) VALUES (?, ?)");
        $stmt->bind_param("ss", $name, $department);

        if ($stmt->execute()) {
            $message = "Employee added successfully.";
        } else {
            $message = "Insert failed: " . $stmt->error;
        }

        $stmt->close();
    } else {
        $message = "Please enter both name and department.";
    }
}

$result = $conn->query("SELECT id, name, department FROM employees ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Employee Manager</title>
  <style>
    body { font-family: Arial, sans-serif; margin: 30px; }
    form { margin-bottom: 20px; }
    input { padding: 8px; margin-right: 10px; }
    button { padding: 8px 14px; }
    table { border-collapse: collapse; width: 60%; }
    th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
    .msg { margin: 12px 0; font-weight: bold; }
  </style>
</head>
<body>
  <h1>Employee Manager</h1>

  <?php if ($message): ?>
    <div class="msg"><?php echo htmlspecialchars($message); ?></div>
  <?php endif; ?>

  <form method="post">
    <input type="text" name="name" placeholder="Name" required>
    <input type="text" name="department" placeholder="Department" required>
    <button type="submit">Add Employee</button>
  </form>

  <h2>Employees</h2>
  <table>
    <tr>
      <th>ID</th>
      <th>Name</th>
      <th>Department</th>
    </tr>
    <?php while ($row = $result->fetch_assoc()): ?>
      <tr>
        <td><?php echo htmlspecialchars($row['id']); ?></td>
        <td><?php echo htmlspecialchars($row['name']); ?></td>
        <td><?php echo htmlspecialchars($row['department']); ?></td>
      </tr>
    <?php endwhile; ?>
  </table>
</body>
</html>