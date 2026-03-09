<?php
include 'config.php';

$username = 'admin';
$email = 'admin@example.com';
$password = 'adminPassword123';
$hashed_password = password_hash($password, PASSWORD_BCRYPT);
$role = 'admin';

// Check if user exists
$check_query = "SELECT id FROM users WHERE username = ? OR email = ?";
$stmt = mysqli_prepare($conn, $check_query);
mysqli_stmt_bind_param($stmt, "ss", $username, $email);
mysqli_stmt_execute($stmt);
mysqli_stmt_store_result($stmt);

if (mysqli_stmt_num_rows($stmt) > 0) {
    // Update existing user to be admin and reset password
    $update_query = "UPDATE users SET password = ?, role = ? WHERE username = ? OR email = ?";
    $update_stmt = mysqli_prepare($conn, $update_query);
    mysqli_stmt_bind_param($update_stmt, "ssss", $hashed_password, $role, $username, $email);
    if (mysqli_stmt_execute($update_stmt)) {
        echo "Successfully updated existing user to Admin!";
    } else {
        echo "Error updating user: " . mysqli_error($conn);
    }
} else {
    // Insert new admin user
    $insert_query = "INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)";
    $insert_stmt = mysqli_prepare($conn, $insert_query);
    mysqli_stmt_bind_param($insert_stmt, "ssss", $username, $email, $hashed_password, $role);
    if (mysqli_stmt_execute($insert_stmt)) {
        echo "Successfully created Admin user!";
    } else {
        echo "Error creating user: " . mysqli_error($conn);
    }
}

echo "<br><br><a href='login.php'>Go to Login</a>";
?>
