<?php
$hostname = "localhost:3307";
$user = "root";
$pass = "";
$DB = "todo";
$conn = mysqli_connect($hostname, $user, $pass, $DB);

if ($conn->connect_error) {
    die("something went wrong" . $conn->connect_error);
}
if (isset($_POST["addtask"])) {
    $task = $_POST['task'];
    $conn->query("INSERT INTO todos(task) VALUES ('$task')");
    header("Location: index.php");
    echo "$task";
}
if (isset($_GET["delete"])) {
    $id = $_GET["delete"];
    $conn->query("DELETE FROM todos WHERE id='$id'");
    header("Location: index.php");
}
if (isset($_GET["complete"])) {
    $id = $_GET["complete"];
    $conn->query("UPDATE todos SET status='completed' WHERE id='$id'");
    header("Location: index.php");
}
$result = $conn->query("SELECT * FROM todos ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Todo List</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container">
        <h1>Todo List</h1>
        <form action="index.php" method="post">
            <input type="text" name="task" placeholder="Enter new task:" id="">
            <button type="submit" name="addtask">Add Task</button>
        </form>
        <ul>
            <?php while ($row = $result->fetch_assoc()): ?>
                <li class="<?php echo $row["status"] ?>">
                    <?php echo $row["task"]; ?>
                    <div class="actions">
                        <a href="index.php?complete=<?php echo $row['id']; ?>">Complete</a>
                        <a href="index.php?delete=<?php echo $row['id']; ?>">Delete</a>
                    </div>
                </li>
            <?php endwhile ?>
        </ul>
    </div>
</body>

</html>