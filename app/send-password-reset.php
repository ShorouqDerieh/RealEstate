
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="icon" type="image/x-icon" href="images/logo.png">
    <meta charset="UTF-8">
    <title>Reset Password</title>
    <link rel="stylesheet" href="styles/passwordstyle.css">
</head>
<body>
<div class="container">
    <div class="form-section">
        <h1>Reset Your Password</h1>
        <form method="post" action="forget.php">
            <label for="new_password">New Password</label>
            <input type="password" id="new_password" name="newpassword" required>
            <label for="new_passwordr">Repeat Password</label>
            <input type="password" id="new_passwordr" name="Repeat" required>
            <div class="buttons">
                <button type="submit" class="reset-btn" >Update Password</button>
            </div>
        </form>
    </div>
</div>
</body>
</html>


