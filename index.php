<?php
// ...existing code...
include 'db.php';

$errors = [];
$success = '';

// If redirected after add
if (isset($_GET['added'])) {
    $success = 'Student added successfully.';
}

// IF the form was submitted with the "add" button:
if (isset($_POST['add'])) {
    // Get and sanitize form values
    $name   = trim($_POST['name'] ?? '');
    $email  = trim($_POST['email'] ?? '');
    $course = trim($_POST['course'] ?? '');
    $age    = trim($_POST['age'] ?? '');
    $phone  = trim($_POST['phone'] ?? '');

    // Simple validation
    if ($name === '') {
        $errors[] = 'Name is required.';
    }
    if ($email === '') {
        $errors[] = 'Email is required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Email is not valid.';
    }
    if ($age !== '' && !ctype_digit($age)) {
        $errors[] = 'Age must be an integer.';
    }
    if ($phone !== '' && !preg_match('/^[0-9+\-\s()]{6,20}$/', $phone)) {
        $errors[] = 'Phone number looks invalid.';
    }

    // If no validation errors, insert using prepared statement
    if (empty($errors)) {
        $stmt = $conn->prepare("INSERT INTO students (name, email, course, age, phone) VALUES (?, ?, ?, ?, ?)");
        if ($stmt) {
            // ensure age is integer (use 0 if empty)
            $age_int = $age === '' ? 0 : (int)$age;
            $stmt->bind_param("sssiss", $name, $email, $course, $age_int, $phone);
            if ($stmt->execute()) {
                // Redirect to avoid form resubmission and show success
                $stmt->close();
                header("Location: index.php?added=1");
                exit;
            } else {
                $errors[] = 'Database error: ' . $stmt->error;
                $stmt->close();
            }
        } else {
            $errors[] = 'Database error: ' . $conn->error;
        }
    }
}

// Get all students from the database to display in the table
$sql = "SELECT * FROM students";
$result = mysqli_query($conn, $sql);
// ...existing code...
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Simple CRUD - Students</title>
<style>
/* Simple CSS to improve appearance */
body { font-family: Arial, Helvetica, sans-serif; max-width: 900px; margin: 30px auto; padding: 0 20px; }
h1 { color: #333; }
form { background: #f7f7f7; padding: 15px; border-radius: 6px; margin-bottom: 20px; }
label { display: inline-block; width: 100px; font-weight: bold; }
input[type="text"], input[type="email"], input[type="number"] { width: 260px; padding: 6px; border: 1px solid #ccc; border-radius: 4px; }
button { padding: 8px 14px; background: #007bff; color: #fff; border: none; border-radius: 4px; cursor: pointer; }
button:hover { background: #0056b3; }
table { width: 100%; border-collapse: collapse; margin-top: 10px; }
th, td { padding: 10px; border: 1px solid #ddd; text-align: left; }
th { background: #f0f0f0; }
.message { padding: 10px; border-radius: 4px; margin-bottom: 12px; }
.error { background: #ffe6e6; color: #990000; border: 1px solid #ffcccc; }
.success { background: #e6ffea; color: #006600; border: 1px solid #ccffdd; }
.actions a { color: #007bff; text-decoration: none; }
.actions a:hover { text-decoration: underline; }
</style>
</head>
<body>
<h1>Student List (Simple CRUD)</h1>

<!-- Show errors / success -->
<?php if (!empty($errors)) { ?>
    <div class="message error">
        <ul style="margin:0; padding-left:20px;">
        <?php foreach ($errors as $e) { echo '<li>' . htmlspecialchars($e) . '</li>'; } ?>
        </ul>
    </div>
<?php } elseif ($success) { ?>
    <div class="message success"><?php echo htmlspecialchars($success); ?></div>
<?php } ?>

<!-- Form to add a new student -->
<h2>Add Student</h2>
<form method="post" action="index.php">
    <div style="margin-bottom:8px;">
        <label>Name:</label>
        <input type="text" name="name" value="<?php echo isset($name) ? htmlspecialchars($name) : ''; ?>" required>
    </div>
    <div style="margin-bottom:8px;">
        <label>Email:</label>
        <input type="email" name="email" value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>" required>
    </div>
    <div style="margin-bottom:8px;">
        <label>Course:</label>
        <input type="text" name="course" value="<?php echo isset($course) ? htmlspecialchars($course) : ''; ?>">
    </div>
    <div style="margin-bottom:8px;">
        <label>Age:</label>
        <input type="number" name="age" min="0" value="<?php echo isset($age) ? htmlspecialchars($age) : ''; ?>">
    </div>
    <div style="margin-bottom:12px;">
        <label>Phone:</label>
        <input type="text" name="phone" value="<?php echo isset($phone) ? htmlspecialchars($phone) : ''; ?>">
    </div>
    <!-- The name "add" on this button is used in PHP (isset($_POST['add'])) -->
    <button type="submit" name="add">Add Student</button>
</form>
<hr>

<!-- Table showing all students pulled from the database -->
<h2>All Students</h2>
<table>
<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Course</th>
<th>Age</th>
<th>Phone</th>
<th>Actions</th>
</tr>
<?php
// Loop through all rows returned from the database
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) { ?>
<tr>
<td><?php echo (int)$row['id']; ?></td>
<td><?php echo htmlspecialchars($row['name']); ?></td>
<td><?php echo htmlspecialchars($row['email']); ?></td>
<td><?php echo htmlspecialchars($row['course']); ?></td>
<td><?php echo htmlspecialchars($row['age']); ?></td>
<td><?php echo htmlspecialchars($row['phone']); ?></td>
<td class="actions">
    <a href="edit.php?id=<?php echo (int)$row['id']; ?>">Edit</a> |
    <a href="delete.php?id=<?php echo (int)$row['id']; ?>">Delete</a>
</td>
</tr>
<?php }
} else {
    echo '<tr><td colspan="7">No students found.</td></tr>';
}
?>
</table>
</body>
</html>