<?php
include "db_connection.php";

if (isset($_POST['submit'])) {
    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $dob = $_POST['dob'];
    $email = trim($_POST['email']);
    $mobile = trim($_POST['mobile']);

    $errors = [];

    if (empty($first_name)) {
        $errors[] = "First name is required.";
    } else if (!preg_match("/^[a-zA-Z-' ]*$/", $first_name)) {
        $errors[] = "First name contains invalid characters.";
    } else if (strlen($first_name) > 50) {
        $errors[] = "First name must not exceed 50 characters.";
    }

    if (empty($last_name)) {
        $errors[] = "Last name is required.";
    } else if (!preg_match("/^[a-zA-Z-' ]*$/", $last_name)) {
        $errors[] = "Last name contains invalid characters.";
    } else if (strlen($last_name) > 50) {
        $errors[] = "Last name must not exceed 50 characters.";
    }

    if (empty($dob)) {
        $errors[] = "Date of birth is required.";
    } else {
        $birth_date = new DateTime($dob);
        $current_date = new DateTime();
        $age = $current_date->diff($birth_date)->y;

        if ($age < 1 || $age > 120) {
            $errors[] = "Invalid date of birth. Age must be between 1 and 120 years.";
        }
    }

    if (empty($email)) {
        $errors[] = "Email is required.";
    } else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    } else if (strlen($email) > 100) {
        $errors[] = "Email must not exceed 100 characters.";
    }

    if (empty($mobile)) {
        $errors[] = "Mobile number is required.";
    } else if (!preg_match('/^[\+]?[1-9][\d]{0,15}$/', $mobile)) {
        $errors[] = "Invalid mobile number format.";
    } else if (strlen($mobile) > 15) {
        $errors[] = "Mobile number must not exceed 15 digits.";
    }

    if (empty($errors)) {
        $first_name = mysqli_real_escape_string($conn, $first_name);
        $last_name = mysqli_real_escape_string($conn, $last_name);
        $email = mysqli_real_escape_string($conn, $email);
        $mobile = mysqli_real_escape_string($conn, $mobile);

        $check_email = "SELECT * FROM registration WHERE email=?";
        $stmt_check = mysqli_prepare($conn, $check_email);
        mysqli_stmt_bind_param($stmt_check, "s", $email);
        mysqli_stmt_execute($stmt_check);
        $res = mysqli_stmt_get_result($stmt_check);

        if (mysqli_num_rows($res) > 0) {
            echo "<script>alert('This Email ID is already registered. Please use a different one.');</script>";
        } else {
            $sql = "INSERT INTO registration (first_name, last_name, dob, email, mobile_number)
                    VALUES (?, ?, ?, ?, ?)";
            $stmt_insert = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt_insert, "sssss", $first_name, $last_name, $dob, $email, $mobile);

            if (mysqli_stmt_execute($stmt_insert)) {
                header("Location: data.php?success=1");
                exit;
            } else {
                echo "Error: " . mysqli_error($conn);
            }

            mysqli_stmt_close($stmt_insert);
        }

        mysqli_stmt_close($stmt_check);
    } else {
        $error_message = implode("\\n", $errors);
        echo "<script>alert('$error_message');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Assignment</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f9;
            display: flex;
            justify-content: center;
            padding: 20px;
            flex-wrap: wrap;
            gap: 20px;
        }

        .container {
            display: flex;
            gap: 50px;
            width: 100%;
            max-width: 1200px;
            flex-wrap: wrap;
        }

        .form-box {
            flex: 1;
            background-color: #e9eff5;
            padding: 20px;
            border-radius: 5px;
            min-width: 300px;
        }

        h2 { margin-top: 0; }

        .form-group {
            display: flex;
            margin-bottom: 15px;
            align-items: center;
        }

        .form-group label {
            width: 120px;
            font-weight: bold;
            color: #333;
        }

        .form-group input {
            flex: 1;
            padding: 8px;
            border: 1px solid #ccc;
            background-color: #999;
            color: white;
            border-radius: 4px;
        }
        
        ::placeholder { color: #ddd; }

        .btn-group {
            margin-top: 20px;
        }

        button {
            padding: 10px 20px;
            border: none;
            cursor: pointer;
            font-weight: bold;
            color: white;
            border-radius: 4px;
        }

        .btn-submit { background-color: #666; }
        .btn-reset { background-color: #999; margin-left: 10px; }

        
        .table-box {
            flex: 1;
            background-color: #f9f9f9;
            padding: 20px;
            min-width: 300px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            background-color: white;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
            font-size: 14px;
        }

        th { background-color: #f2f2f2; }

        @media (max-width: 768px) {
            .container { flex-direction: column; }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="form-box">
        <h2>REGISTRATION FORM</h2>
        <form id="regForm" method="POST" action="" onsubmit="return validateForm()">
            <div class="form-group">
                <label>First Name :</label>
                <input type="text" name="first_name" id="fname" required>
            </div>
            <div class="form-group">
                <label>Last Name :</label>
                <input type="text" name="last_name" id="lname" required>
            </div>
            <div class="form-group">
                <label>Date of Birth :</label>
                <input type="date" name="dob" id="dob" required>
            </div>
            <div class="form-group">
                <label>Email id :</label>
                <input type="email" name="email" id="email" required>
            </div>
            <div class="form-group">
                <label>Mobile Number :</label>
                <input type="text" name="mobile" id="mobile" required>
            </div>

            <div class="btn-group">
                <button type="submit" name="submit" class="btn-submit">SUBMIT</button>
                
                <button type="button" class="btn-reset" onclick="resetForm()">RESET</button>
            </div>
        </form>
    </div>

</div>

<script>
    function resetForm() {
        document.getElementById("regForm").reset();
    }

    function validateForm() {
        var fn = document.getElementById("fname").value.trim();
        var ln = document.getElementById("lname").value.trim();
        var dob = document.getElementById("dob").value;
        var em = document.getElementById("email").value.trim();
        var mb = document.getElementById("mobile").value.trim();
        var errors = [];

        if (fn == "") {
            errors.push("First name is required.");
        } else if (!/^[a-zA-Z-' ]*$/.test(fn)) {
            errors.push("First name contains invalid characters.");
        } else if (fn.length > 50) {
            errors.push("First name must not exceed 50 characters.");
        }

        if (ln == "") {
            errors.push("Last name is required.");
        } else if (!/^[a-zA-Z-' ]*$/.test(ln)) {
            errors.push("Last name contains invalid characters.");
        } else if (ln.length > 50) {
            errors.push("Last name must not exceed 50 characters.");
        }

        if (dob == "") {
            errors.push("Date of birth is required.");
        } else {
            var birthDate = new Date(dob);
            var today = new Date();
            var age = today.getFullYear() - birthDate.getFullYear();
            var monthDiff = today.getMonth() - birthDate.getMonth();

            if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthDate.getDate())) {
                age--;
            }

            if (age < 1 || age > 120) {
                errors.push("Invalid date of birth. Age must be between 1 and 120 years.");
            }
        }

        if (em == "") {
            errors.push("Email is required.");
        } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(em)) {
            errors.push("Invalid email format.");
        } else if (em.length > 100) {
            errors.push("Email must not exceed 100 characters.");
        }

        if (mb == "") {
            errors.push("Mobile number is required.");
        } else if (!/^[\+]?[1-9][\d]{0,15}$/.test(mb)) {
            errors.push("Invalid mobile number format.");
        } else if (mb.length > 15) {
            errors.push("Mobile number must not exceed 15 digits.");
        }

        if (errors.length > 0) {
            alert(errors.join("\n"));
            return false;
        }

        return true;
    }
</script>

<div style="text-align: center; margin-top: 20px;">
    <a href="data.php" style="color: #666; text-decoration: none; margin-right: 15px; padding: 8px 15px; border: 1px solid #666; border-radius: 4px;">View All Users</a>
    <a href="index.php" style="color: white; background-color: #666; text-decoration: none; padding: 8px 15px; border: none; border-radius: 4px;">Add New User</a>
</div>

</body>
</html>