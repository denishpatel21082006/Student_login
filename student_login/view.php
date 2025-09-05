
<?php include 'connection.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Demo - View Students</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <div class="container">
        <div class="card card-enter table-card">
            <div class="brand" style="padding:16px 16px 0 16px;">
                <div class="brand-logo" aria-hidden="true">
                    <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" role="img" focusable="false">
                        <path d="M12 3.25c-.2 0-.41.04-.6.12L2.73 6.98a1.25 1.25 0 0 0 0 2.3l2.55 1v3.22c0 1.66 3.66 3.25 6.72 3.25s6.72-1.59 6.72-3.25V10.3l1.55-.6v4.55a.75.75 0 1 0 1.5 0V9.28l.7-.27a1.25 1.25 0 0 0 0-2.3l-8.67-3.6c-.19-.08-.4-.12-.6-.12Zm0 1.6.02.01L20 8.13 12.02 11.5 4 8.13l8-3.28Zm5.22 6.87-4.94 2.01c-.18.07-.38.11-.58.11s-.4-.04-.58-.11L5.6 11.72v1.78c0 .47 2.17 1.75 6.4 1.75s6.4-1.28 6.4-1.75v-1.78Z"/>
                    </svg>
                </div>
                <h1 class="title">View Records</h1>
            </div>
            <div style="padding:0 16px 16px 16px; display:flex; justify-content: space-between; align-items:center;">
                <p class="subtitle" style="margin:0;">All records</p>
                <a class="btn" href="index.php" style="text-decoration:none;">Add New</a>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>First Name</th>
                        <th>Last Name</th>
                        <th>Age</th>
                        <th colspan="2">Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $query = "SELECT * FROM student";
                $data  = mysqli_query($con,$query);
                $result = mysqli_num_rows($data);
                if($result) {
                    while($row=mysqli_fetch_array($data)){
                        ?>
                        <tr>
                            <td><?php echo $row['firstname']?></td>
                            <td><?php echo $row['lastname']?></td>
                            <td><?php echo $row['age']?></td>
                            <td><a class="link" href="update.php?id=<?php echo $row['id']; ?>">Edit</a></td>
                            <td><a class="link" onclick="return confirm('Are you sure , you want to delete?')" href="delete.php?id=<?php echo $row['id']; ?>">Delete</a></td>
                        </tr>
                        <?php
                    }
                } else { ?>
                    <tr>
                        <td colspan="5">No Record Found</td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>