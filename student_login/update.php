
<?php include 'connection.php';
$id = $_GET['id'];
$select="SELECT * FROM student WHERE id ='$id'";
$data = mysqli_query($con,$select);
$row  = mysqli_fetch_array($data);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Demo - Update Student</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <div class="container">
        <div class="card card-enter">
            <div class="brand">
                <div class="brand-logo"></div>
                <h1 class="title">Update Student</h1>
            </div>
            <p class="subtitle">Edit the selected record.</p>
            <form action="" method="POST" class="stack">
                <div class="row">
                    <div>
                        <label for="firstname">First Name</label>
                        <input id="firstname" class="input" value="<?php echo $row['firstname'] ?>" type= "text" name ="firstname" placeholder= "John" required>
                    </div>
                    <div>
                        <label for="lastname">Last Name</label>
                        <input id="lastname" class="input" type= "text" name = "lastname" placeholder= "Doe" value="<?php echo $row['lastname'] ?>" required>
                    </div>
                </div>
                <div>
                    <label for="age">Age</label>
                    <input id="age" class="input" type="number" name="age" placeholder="30" value="<?php echo $row['age']; ?>" required>
                </div>
                <div class="actions">
                    <a class="link" href="view.php">Back to list</a>
                    <button class="btn" type="submit" name ="update_btn">Update</button>
                </div>
            </form>
            <?php
            if (isset($_POST['update_btn'])) {
                $firstname = $_POST['firstname'];
                $lastname = $_POST['lastname'];
                $age = $_POST['age'];

                $update = "UPDATE student SET firstname='$firstname', lastname='$lastname', age='$age' WHERE id='$id'";
                $result = mysqli_query($con, $update);

                if ($result) {
                    echo "<script>alert('Record updated successfully'); window.location.href='view.php';</script>";
                } else {
                    echo "<script>alert('Update failed');</script>";
                }
            }
            ?>
        </div>
    </div>
</body>
</html>