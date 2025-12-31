<?php
include "db.php";
$stmt = $conn->query("SELECT * FROM students");
?>

<h3>Student List</h3>
<a href="add.php">Add New Student</a>
<table border="1" cellpadding="10">
<tr>
    <th>ID</th><th>Name</th><th>Email</th><th>Course</th><th>Action</th>
</tr>

<?php while ($row = $stmt->fetch()) { ?>
<tr>
    <td><?= $row['id'] ?></td>
    <td><?= $row['name'] ?></td>
    <td><?= $row['email'] ?></td>
    <td><?= $row['course'] ?></td>
    <td>
        <a href="edit.php?id=<?= $row['id'] ?>">Edit</a> |
        <a href="delete.php?id=<?= $row['id'] ?>" 
           onclick="return confirm('Delete this student?')">Delete</a>
    </td>
</tr>
<?php } ?>
</table>
