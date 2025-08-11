<?php
include "db.php";
$query = "SELECT * FROM students";
$students = mysqli_query($connection, $query);

// foreach($students as $std){
//     echo $std["student_name"],"<br>";
//     echo $std["student_age"],"<br>";
// }
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="Description" content="Enter your description here" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.1.0/css/bootstrap.min.css">

    <title>Title</title>
</head>

<body>
    <div class="container-fluid">
        <h1 class="display-3 text-primary">Student Records</h1>
        <a href="index.php" class="btn btn-primary my-3">Add New Student</a>
    </div>
    <table class="table">
        <thead>
            <tr>
                <th>Id</th>
                <th>Name</th>
                <th>Image</th>
                <th>Age</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($students as $std) { ?>
                <tr>
                    <td><?php echo $std["student_id"] ?></td>
                    <td><?php echo $std["student_name"] ?></td>
                    <td>
                        <img src="images/<?php echo $std["student_image"] ?>" alt="" width="100">
                    </td>
                    <td><?php echo $std["student_age"] ?></td>
                    <td><?php echo $std["student_email"] ?></td>
                    <td><?php echo $std["student_phone"] ?></td>
                    <td>
                        <a href="update.php?id=<?php echo $std["student_id"] ?>" class="btn btn-warning btn-sm">Update</a>
                        <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#exampleModal">
                            Delete
                        </button>

                    </td>
                    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h1 class="modal-title fs-5" id="exampleModalLabel">Are you sure you want delete this record?</h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-warning" data-bs-dismiss="modal">Close</button>
                                    <a href="delete.php?id=<?php echo $std["student_id"] ?>" class="btn btn-danger">Confirm Delete</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </tr>
            <?php } ?>
        </tbody>
    </table>


    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/2.9.2/umd/popper.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.1.0/js/bootstrap.min.js"></script>
</body>

</html>