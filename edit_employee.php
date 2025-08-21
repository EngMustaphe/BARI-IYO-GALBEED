<?php


include 'db.php';
$id = $_GET['id'];
$emp = $conn->query("SELECT * FROM employees WHERE employee_id = $id")->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $position = $_POST['position'];
    $hire_date = $_POST['hire_date'];
    $salary = $_POST['salary'];

    $stmt = $conn->prepare("UPDATE employees SET name=?, position=?, hire_date=?, salary=? WHERE employee_id=?");
    $stmt->bind_param("sssdi", $name, $position, $hire_date, $salary, $id);
    $stmt->execute();
    header("Location: view_employees.php");
}
?>

<!DOCTYPE html>
<html>
<head><title>Edit Employee</title></head>
<body>
    <h2>Edit Employee</h2>
    <form method="post">
        Name: <input type="text" name="name" value="<?= $emp['name'] ?>" required><br><br>
        Position: <input type="text" name="position" value="<?= $emp['position'] ?>" required><br><br>
        Hire Date: <input type="date" name="hire_date" value="<?= $emp['hire_date'] ?>" required><br><br>
        Salary: <input type="number" name="salary" step="0.01" value="<?= $emp['salary'] ?>" required><br><br>
        <button type="submit">Update</button>
    </form>
</body>
</html>
