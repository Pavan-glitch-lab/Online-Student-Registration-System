
<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit();
}

function cleanInput($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

$name = cleanInput($_POST["name"] ?? "");
$email = cleanInput($_POST["email"] ?? "");
$phone = cleanInput($_POST["phone"] ?? "");
$dob = cleanInput($_POST["dob"] ?? "");
$gender = cleanInput($_POST["gender"] ?? "");
$course = cleanInput($_POST["course"] ?? "");
$address = cleanInput($_POST["address"] ?? "");

if (
    $name === "" || $email === "" || $phone === "" ||
    $dob === "" || $gender === "" || $course === "" ||
    $address === "" || !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    !preg_match("/^[0-9]{10}$/", $phone)
) {
    die("Invalid registration details. Please go back and complete the form correctly.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Successful</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="container receipt-container">

        <div class="success-icon">✓</div>

        <div class="form-header">
            <h1>Registration Successful!</h1>
            <p>Your application has been submitted successfully.</p>
        </div>

        <div class="receipt">
            <h2>Student Registration Receipt</h2>

            <div class="receipt-row">
                <strong>Full Name</strong>
                <span><?php echo $name; ?></span>
            </div>

            <div class="receipt-row">
                <strong>Email Address</strong>
                <span><?php echo $email; ?></span>
            </div>

            <div class="receipt-row">
                <strong>Mobile Number</strong>
                <span><?php echo $phone; ?></span>
            </div>

            <div class="receipt-row">
                <strong>Date of Birth</strong>
                <span><?php echo $dob; ?></span>
            </div>

            <div class="receipt-row">
                <strong>Gender</strong>
                <span><?php echo $gender; ?></span>
            </div>

            <div class="receipt-row">
                <strong>Selected Course</strong>
                <span><?php echo $course; ?></span>
            </div>

            <div class="receipt-row">
                <strong>Address</strong>
                <span><?php echo nl2br($address); ?></span>
            </div>
        </div>

        <a href="index.php" class="back-button">Back to Registration</a>

    </div>

</body>
</html>
