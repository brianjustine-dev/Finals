<?php 
session_start();

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "user";

$conn = new mysqli($servername, $username, $password, $dbname);
$error = "";

if ($conn->connect_error) {
    $error = "Connection Failed: " . $conn->connect_error;
} else {
    if (isset($_POST['submit'])) {
        $fullName = $_POST['fullName'];
        $email = $_POST['email'];
        $contactNumber = $_POST['contactNumber'];
        $password = $_POST['password'];
        $confirmPassword = $_POST['confirmPassword'];

        if ($password !== $confirmPassword) {
            $error = "Passwords do not match.";
        } else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $sql = $conn->prepare("SELECT * FROM registration WHERE u_email = ?");
            $sql->bind_param("s", $email);
            $sql->execute();
            $result = $sql->get_result();

            if ($result->num_rows > 0) {
                $error = "This email is already registered. Please log in.";
            } else {
                $sql = $conn->prepare("INSERT INTO registration(u_fullname, u_email, u_contact, u_password, u_confirmpassword) VALUES (?, ?, ?, ?, ?)");
                $sql->bind_param("sssss", $fullName, $email, $contactNumber, $hashedPassword, $hashedPassword);

                if ($sql->execute()) {
                    header("Location: login.php?registered=true");
                    exit();
                } else {
                    $error = "Registration failed. Please try again.";
                }
                $sql->close();
            }
        }
    }

    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: url(registration.jpg) no-repeat center center fixed;
            background-size: cover;
            color: white;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .registration-container {
            background-color: rgba(0, 0, 0, 0.75); /* Transparent black */
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.5);
            width: 100%;
            max-width: 450px;
            backdrop-filter: blur(10px);
        }
        h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #ff4c4c;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }
        input {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 6px;
            background-color: #333;
            color: white;
            font-size: 16px;
        }
        input:focus {
            outline: none;
            background-color: #444;
            box-shadow: 0 0 5px #ff4c4c;
        }
        .submit-btn {
            width: 100%;
            padding: 12px;
            background-color: #ff4c4c;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 18px;
            font-weight: bold;
            margin-top: 10px;
            cursor: pointer;
        }
        .submit-btn:hover {
            background-color: white;
            color: #ff4c4c;
            border: 2px solid #ff4c4c;
        }
        .message.error {
            color: #ff4c4c;
            text-align: center;
            margin-bottom: 10px;
        }
        .link {
            text-align: center;
            margin-top: 20px;
        }
        .link a {
            color: #ff4c4c;
            text-decoration: none;
        }
        .link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="registration-container">
        <h2>Create an Account</h2>

        <?php if (!empty($error)): ?>
            <div class="message error"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label for="fullName">Full Name</label>
                <input type="text" id="fullName" name="fullName" required>
            </div>
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" required>
            </div>
            <div class="form-group">
                <label for="contactNumber">Contact Number</label>
                <input type="text" id="contactNumber" name="contactNumber" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            <div class="form-group">
                <label for="confirmPassword">Confirm Password</label>
                <input type="password" id="confirmPassword" name="confirmPassword" required>
            </div>
            <button type="submit" name="submit" class="submit-btn">Register</button>
        </form>

        <div class="link">
            <p>Already have an account? <a href="login.php">Login here</a></p>
        </div>
    </div>
</body>
</html>
