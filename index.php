<?php
$connection = mysqli_connect("localhost", "root", "", "university");


if (isset($_POST["btnsubmit"])) {
    //$_post se data nikala
    $studentImageName = $_FILES["stdimage"]["name"];
    $studentImageTempPath = $_FILES["stdimage"]["tmp_name"];

    $extension = pathinfo($studentImageName, PATHINFO_EXTENSION);
    $allowedExtensions = ["jpg", "jpeg", "webp", "png", "avif", "gif"];

    $isValidExtension = in_array($extension, $allowedExtensions);

    if ($isValidExtension) {
        $isMoved = move_uploaded_file($studentImageTempPath, "images/" . $studentImageName);

        if ($isMoved) {
            $studentName = $_POST["stdname"];
            $studentAge = $_POST["stdage"];
            $studentEmail = $_POST["stdemail"];
            $studentPhone = $_POST["stdphone"];
            // insert query banai
            $query = "INSERT INTO `students`(`student_name`, `student_image`, `student_age`, `student_email`, `student_phone`) VALUES ('$studentName','$studentImageName',$studentAge,'$studentEmail',$studentPhone)";
            //mysqli_query go query ((connection,query))
            $response = mysqli_query($connection, $query);
            if ($response) {
                header("Location: read.php");
            } else {
                echo "<script>alert('Error')</script>";
            }
        }
    }
    else{
        header("Location: index.php?message=Please Upload Valid Image File&color=danger");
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
        <?php if (isset($_GET["message"])) { ?>
            <div class="alert alert-<?php echo $_GET["color"] ?> alert-dismissible fade show" role="alert">
                <strong><?php echo $_GET["message"] ?></strong>.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php } ?>
        <h1>Student Registeration Form</h1>
        <form method="post" enctype="multipart/form-data" class="needs-validation" novalidate>
            <div class="form-group mt-3">
                <label for="" class="form-label">Student Image:</label>
                <input type="file" class="form-control" name="stdimage" required>
                <div class="valid-feedback">
                    Looks good!
                </div>
                <div class="invalid-feedback">
                    Please provide required information
                </div>
            </div>
            <div class="form-group mt-3">
                <label for="" class="form-label">Student Name:</label>
                <input type="text" class="form-control" name="stdname" required>
                <div class="valid-feedback">
                    Looks good!
                </div>
                <div class="invalid-feedback">
                    Please provide required information
                </div>
            </div>
            <div class="form-group mt-3">
                <label for="" class="form-label">Student Age:</label>
                <input type="number" class="form-control" name="stdage" required>
                <div class="valid-feedback">
                    Looks good!
                </div>
                <div class="invalid-feedback">
                    Please provide required information
                </div>
            </div>
            <div class="form-group mt-3">
                <label for="" class="form-label">Student Email:</label>
                <input type="email" class="form-control" name="stdemail" required>
                <div class="valid-feedback">
                    Looks good!
                </div>
                <div class="invalid-feedback">
                    Please provide required information
                </div>
            </div>
            <div class="form-group mt-3">
                <label for="" class="form-label">Student Phone Number:</label>
                <input type="number" class="form-control" name="stdphone" required>
                <div class="valid-feedback">
                    Looks good!
                </div>
                <div class="invalid-feedback">
                    Please provide required information
                </div>
            </div>
            <div class="form-group">
                <input type="submit" class="btn btn-primary mt-2" value="Add Student" name="btnsubmit">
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