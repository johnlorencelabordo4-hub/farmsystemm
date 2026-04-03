<?php
if(isset($_POST['submit'])){
    $fname = $_POST['fname'];
    $lname = $_POST['lname'];
    $address = $_POST['address'];
    $bday = $_POST['bday'];
    $contact = $_POST['contact'];

    // Save data
    $data = "$fname,$lname,$address,$bday,$contact\n";
    file_put_contents("Admin.txt", $data, FILE_APPEND);

    // Redirect to dashboard
    header("Location: dashboard.php?name=$fname");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Signup</title>
</head>
<body style="text-align:center; font-family:Arial;">

<h2>Admin Signup</h2>

<form method="POST">
    <input type="text" name="fname" placeholder="First Name" required><br><br>
    <input type="text" name="lname" placeholder="Last Name" required><br><br>
    <input type="text" name="address" placeholder="Address" required><br><br>
    <input type="date" name="bday" required><br><br>
    <input type="text" name="contact" placeholder="Contact Number" required><br><br>

    <button type="submit" name="submit">LOG IN</button>

</form>

</body>
</html>