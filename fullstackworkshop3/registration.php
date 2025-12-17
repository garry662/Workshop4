<?php
// Initialize variables
$name = $email = "";
$errors = [];
$success = "";

// Check if form submitted
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // 1. Get Input Data

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // --------------2. Validation ------------------------


    // Name validation
    if (empty($name)) {
        $errors['name'] = "Name is required.";
    }

    // Email validation
    if (empty($email)) {
        $errors['email'] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Invalid email format.";
    }

    // Password validation
    if (empty($password)) {
        $errors['password'] = "Password is required.";
    } elseif (strlen($password) < 6) {
        $errors['password'] = "Password must be at least 6 characters.";
    } elseif (!preg_match("/[!@#$%^&*]/", $password)) {
        $errors['password'] = "Password must contain at least one special character.";
    }

    // Confirm password
    if ($password !== $confirm_password) {
        $errors['confirm_password'] = "Passwords do not match.";
    }

    // 3. If No Validation Errors → Continue
    if (empty($errors)) {

        // 4. Read JSON File
        $file = "user.json";

        if (!file_exists($file)) {
            file_put_contents($file, "[]"); 
        }

        $json_data = file_get_contents($file);

        if ($json_data === false) {
            $errors['file'] = "Error reading users.json file.";
        } else {
            $users = json_decode($json_data, true);

            if (!is_array($users)) {
                $users = [];
            }

            // 5. Hash Password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // 6. Create User Array
            $new_user = [
                "name" => $name,
                "email" => $email,
                "password" => $hashed_password
            ];

            // Add user to array
            $users[] = $new_user;

            // 7. Save back to JSON
            if (file_put_contents($file, json_encode($users, JSON_PRETTY_PRINT)) === false) {
                $errors['file'] = "Error writing to users.json file.";
            } else {
                $success = "Registration successful!";
                $name = $email = ""; // clear form fields
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Registration</title>
    <style>
        .error { color: red; font-size: 14px; }
        .success { color: green; font-size: 16px; margin-bottom: 10px; }
        form { width: 300px; margin: auto; }
        label { display: block; margin-top: 10px; }
        input { width: 100%; padding: 7px; margin-top: 4px; }
        button { margin-top: 15px; padding: 10px; width: 100%; }

        
    </style>
</head>
<body>

<h2 style="text-align:center;">User Registration</h2>

<?php if (!empty($success)) : ?>
    <div class="success"><?= $success ?></div>
<?php endif; ?>

<form method="POST" action="">
    <!-- Name -->
    <label>Name:</label>
    <input type="text" name="name" value="<?= htmlspecialchars($name) ?>">
    <div class="error"><?= $errors['name'] ?? '' ?></div>

    <!-- Email -->
    <label>Email:</label>
    <input type="text" name="email" value="<?= htmlspecialchars($email) ?>">
    <div class="error"><?= $errors['email'] ?? '' ?></div>

    <!-- Password -->
    <label>Password:</label>
    <input type="password" name="password">
    <div class="error"><?= $errors['password'] ?? '' ?></div>

    <!-- Confirm Password -->
    <label>Confirm Password:</label>
    <input type="password" name="confirm_password">
    <div class="error"><?= $errors['confirm_password'] ?? '' ?></div>

    <button type="submit">Register</button>
</form>

</body>
</html>
