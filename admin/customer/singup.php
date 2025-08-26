<?php
if (!isset($_SESSION)) {
    session_start();
}
require_once "../dbconnect.php";

// Strong password checker
function isStrongPassword($password) {
    $hasDigit = preg_match('/[0-9]/', $password);
    $hasUpper = preg_match('/[A-Z]/', $password);
    $hasSpecial = preg_match('/[^A-Za-z0-9]/', $password); // special chars
    return $hasDigit && $hasUpper && $hasSpecial;
}

function isLengthOK($password) {
    return strlen($password) >= 8;
}

if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['signUp'])) {
    $email = trim($_POST['email']);
    $fullname = trim($_POST['fullname']);
    $password = $_POST['password'];
    $cpassword = $_POST['cpassword'];
    $bdate = $_POST['bdate'];
    $gender = $_POST['gender'] ?? '';
    $city = $_POST['city'];
    $profile = $_FILES['profile'];

    // Create profiles folder if missing
    $uploadDir = __DIR__ . "/profiles/";
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $profileFileName = time() . "_" . basename($profile['name']); // unique file name
    $profilePath = $uploadDir . $profileFileName; // file system path
    $profileDbPath = "profiles/" . $profileFileName; // DB path

    // Password validation
    if ($password !== $cpassword) {
        echo "<div class='alert alert-danger'>Passwords do not match.</div>";
    } else if (!isLengthOK($password)) {
        echo "<div class='alert alert-danger'>Password must be at least 8 characters.</div>";
    } else if (!isStrongPassword($password)) {
        echo "<div class='alert alert-danger'>Password must contain at least one uppercase letter, one digit, and one special character.</div>";
    } else {
        if ($profile['error'] === 0) {
            if (move_uploaded_file($profile['tmp_name'], $profilePath)) {
                try {
                    // match your table columns (skip userId - auto increment)
                    $sql = "INSERT INTO users (email, password, profilePath, city, fullname, bdate, gender) 
                            VALUES (?, ?, ?, ?, ?, ?, ?)";
                    $stmt = $conn->prepare($sql);
                    $status = $stmt->execute([
                        $email,
                        password_hash($password, PASSWORD_BCRYPT), // secure password
                        $profileDbPath,
                        $city,
                        $fullname,
                        $bdate,
                        $gender
                    ]);

                    if ($status) {
                        echo "<script>alert('Registration successful! Redirecting...'); window.location='signin.php';</script>";
                    }
                } catch (PDOException $e) {
                    echo "<div class='alert alert-danger'>Database error: " . $e->getMessage() . "</div>";
                }
            } else {
                echo "<div class='alert alert-danger'>Failed to upload profile picture.</div>";
            }
        } else {
            echo "<div class='alert alert-danger'>File upload error (code: {$profile['error']}).</div>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Signup</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <?php require_once "navi.php"; ?>
        </div>
        <div class="row">
            <div class="col-md-8 mx-auto py-5">
                <form action="" method="post" enctype="multipart/form-data">
                    <div class="row">   
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" name="email" id="email" required placeholder="abc@gmail.com">
                            </div>
                            <div class="mb-3">
                                <label for="fullname" class="form-label">Full name</label>
                                <input type="text" class="form-control" name="fullname" id="fullname" required placeholder="John Doe">
                            </div>
                            <div class="mb-3">
            <?php



if(isset($errorMessage))
{
  echo"<p class='text-danger'>$errorMessage</p>";

}

?>






                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" class="form-control" name="password" id="password" required placeholder="Apple123!">
                            </div>
                            <div class="mb-3">
                                <label for="cpassword" class="form-label">Confirm Password</label>
                                <input type="password" class="form-control" name="cpassword" id="cpassword" required placeholder="Apple123!">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="bdate" class="form-label">Birth Date</label>
                                <input type="date" class="form-control" name="bdate" id="bdate">
                            </div>
                            <div class="form-check mb-1">
                                <input type="radio" class="form-check-input" name="gender" id="male" value="male">
                                <label for="male" class="form-check-label">Male</label>
                            </div>
                            <div class="form-check mb-3">
                                <input type="radio" class="form-check-input" name="gender" id="female" value="female">
                                <label for="female" class="form-check-label">Female</label>
                            </div>
                            <p>City</p>
                            <div class="mb-3">
                                <select name="city" id="city" class="form-select">
                                    <option value="ygn">Yangon</option>
                                    <option value="mdy">Mandalay</option>
                                    <option value="tgi">Taunggyi</option>
                                    <option value="kll">Kalarlay Yekkwat</option>
                                    <option value="sty">Sittway</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="profile" class="form-label">Choose Profile Picture</label>
                                <input type="file" class="form-control" id="profile" name="profile" required>
                            </div>
                            <button class="btn btn-outline-primary mb-3" type="submit" name="signUp">Sign Up</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
