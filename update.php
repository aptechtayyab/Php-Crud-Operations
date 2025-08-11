<?php
include "db.php";
$idToBeUpdated = $_GET["id"];
$studentDataQuery = "SELECT * FROM `students` WHERE student_id = $idToBeUpdated;";
$studentData = mysqli_query($connection, $studentDataQuery);


$student = mysqli_fetch_assoc($studentData);


if (isset($_POST["btnsubmit"])) {
    $stdname = $_POST["stdname"];
    $stdage = $_POST["stdage"];
    $stdemail = $_POST["stdemail"];
    $stdphone = $_POST["stdphone"];

    $updateQuery = "UPDATE students SET student_name = '$stdname',student_age= $stdage,student_email='$stdemail',student_phone=$stdphone WHERE student_id = $idToBeUpdated;";

    $response = mysqli_query($connection, $updateQuery);
    if ($response) {
        echo "<script>alert('Updated Successfully')</script>";
        header("Location: read.php");
    } else {
        echo "<script>alert('Error')</script>";
        header("Location: read.php");
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="Description" content="Enter your description here" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.1.0/css/bootstrap.min.css">

    <title>Create Student</title>
</head>

<body>
    <div class="container p-5">
        <h1>Update Student</h1>
        <form method="post" class="needs-validation" novalidate>
            <div class="form-group mt-3">
                <label for="" class="form-label">Student Name:</label>
                <input type="text" class="form-control" name="stdname" required value="<?php echo $student["student_name"]; ?>">
                <div class="valid-feedback">
                    Looks good!
                </div>
                <div class="invalid-feedback">
                    Please provide required information
                </div>
            </div>
            <div class="form-group mt-3">
                <label for="" class="form-label">Student Age:</label>
                <input type="number" class="form-control" name="stdage" required value="<?php echo $student["student_age"] ?>">
                <div class="valid-feedback">
                    Looks good!
                </div>
                <div class="invalid-feedback">
                    Please provide required information
                </div>
            </div>
            <div class="form-group mt-3">
                <label for="" class="form-label">Student Email:</label>
                <input type="email" class="form-control" name="stdemail" required value="<?php echo $student["student_email"] ?>">
                <div class="valid-feedback">
                    Looks good!
                </div>
                <div class="invalid-feedback">
                    Please provide required information
                </div>
            </div>
            <div class="form-group mt-3">
                <label for="" class="form-label">Student Phone Number:</label>
                <input type="number" class="form-control" name="stdphone" required value="<?php echo $student["student_phone"] ?>">
                <div class="valid-feedback">
                    Looks good!
                </div>
                <div class="invalid-feedback">
                    Please provide required information
                </div>
            </div>
            <div class="form-group">
                <input type="submit" class="btn btn-primary mt-2" value="Update Student" name="btnsubmit">
            </div>
        </form>
    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script>
        (() => {
            'use strict'

            // Fetch all the forms we want to apply custom Bootstrap validation styles to
            const forms = document.querySelectorAll('.needs-validation')

            // Loop over them and prevent submission
            Array.from(forms).forEach(form => {
                form.addEventListener('submit', event => {
                    if (!form.checkValidity()) {
                        event.preventDefault()
                        event.stopPropagation()
                    }

                    form.classList.add('was-validated')
                }, false)
            })
        })()
    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.1.0/js/bootstrap.min.js"></script>
</body>

</html>