<?php include 'connection.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Demo - Add Student</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/style.css">
</head>
  <body>
    <div class="container">
        <div class="card card-enter">
            <div class="brand">
                <div class="brand-logo" aria-hidden="true">
                    <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" role="img" focusable="false">
                        <path d="M12 3.25c-.2 0-.41.04-.6.12L2.73 6.98a1.25 1.25 0 0 0 0 2.3l2.55 1v3.22c0 1.66 3.66 3.25 6.72 3.25s6.72-1.59 6.72-3.25V10.3l1.55-.6v4.55a.75.75 0 1 0 1.5 0V9.28l.7-.27a1.25 1.25 0 0 0 0-2.3l-8.67-3.6c-.19-.08-.4-.12-.6-.12Zm0 1.6.02.01L20 8.13 12.02 11.5 4 8.13l8-3.28Zm5.22 6.87-4.94 2.01c-.18.07-.38.11-.58.11s-.4-.04-.58-.11L5.6 11.72v1.78c0 .47 2.17 1.75 6.4 1.75s6.4-1.28 6.4-1.75v-1.78Z"/>
                    </svg>
                </div>
                <h1 class="title">Add Student</h1>
            </div>
            <p class="subtitle">Create a new student record.</p>

            <form action="" method="POST" class="stack">
                <div class="row">
                    <div>
                        <label for="firstname">First Name</label>
                        <input id="firstname" class="input" type="text" name ="firstname" placeholder= "John" required>
                    </div>
                    <div>
                        <label for="lastname">Last Name</label>
                        <input id="lastname" class="input" type= "text" name = "lastname" placeholder= "Doe" required>
                    </div>
                </div>
                <div>
                    <label for="age">Age</label>
                    <input id="age" class="input" type= "number" name = "age"  placeholder = "30" required>
                </div>
                <div class="actions">
                    <a class="link" href="view.php">View Records</a>
                    <button class="btn" type="submit" name ="save_btn">Save</button>
                </div>
            </form>
        </div>
    </div>

<?php
if(isset($_POST['save_btn'])){
    $fname = $_POST['firstname'];
    $lname = $_POST['lastname'];
    $age   = $_POST['age'];

    $query ="INSERT INTO  student(firstname,lastname,age)
    VALUES ('$fname','$lname','$age')";

    $data = mysqli_query($con,$query);
    
    if($data){
        ?>
        <script>
            alert("Data Saved Successfully");
        </script>
        <?php
    }else{
        ?>

        <script>
            alert("Please Try Again")
        </script>
        <?php
    }
}

?>
</body>
</html>