<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
?>
<!DOCTYPE html>
<html>
<head>
    <title>Registration Success</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="success-container">
    <div class="success-header">
        <div class="success-icon">✅</div>
        <h2>Registration Successful</h2>
    </div>
    <table class="info-table">
        <tr><td>Full Name</td><td><?php echo $_POST['fullName']; ?></td></tr>
        <tr><td>Email</td><td><?php echo $_POST['email']; ?></td></tr>
        <tr><td>Phone</td><td><?php echo $_POST['phone']; ?></td></tr>
        <tr><td>DOB</td><td><?php echo $_POST['dob']; ?></td></tr>
        <tr><td>Gender</td><td><?php echo $_POST['gender']; ?></td></tr>
        <tr><td>Course</td><td><?php echo $_POST['course']; ?></td></tr>
        <tr><td>Address</td><td><?php echo $_POST['address']; ?></td></tr>
    </table>
    <a href="index.html" class="back-btn">Go Back</a>
</div>
</body>
</html>
<?php } ?>
