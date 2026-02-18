<?php
// 1. Simulan ang session at database connection.
session_start();
$conn = new mysqli("localhost", "root", "", "youschool");

// 2. FETCH DATA: Kinukuha ang kasalukuyang detalye ng user base sa napiling username mula sa Admin Panel.
if (isset($_GET['user'])) {
    $user_to_edit = $_GET['user'];
    
    // SQL: Hinahanap ang row na may kaparehong username.
    $stmt = $conn->prepare("SELECT * FROM accounts WHERE USERNAME = ?");
    $stmt->bind_param("s", $user_to_edit);
    $stmt->execute();
    $user_data = $stmt->get_result()->fetch_assoc();
}

// 3. UPDATE LOGIC: Tatakbo ito kapag pinindot ang 'SAVE CHANGES' button.
if (isset($_POST['update'])) {
    $old_name = $_POST['old_user']; // Ang original username na ginamit bilang ID/Key.
    $new_name = $_POST['username'];
    $new_pass = $_POST['password'];
    $new_pin  = $_POST['pin'];

    // --- DEFAULT PASSWORD LOGIC ---
    // Kapag binura (empty) ang password field, "BCNSHS" ang magiging default.
    // Gagamit tayo ng trim() para siguradong kahit spaces lang ang nilagay, default pa rin.
    if (empty(trim($new_pass))) {
        $new_pass = "BCNSHS";
    }

    // SQL UPDATE: Papalitan ang values sa database.
    $sql = "UPDATE accounts SET USERNAME = ?, PASSWORD = ?, PIN = ? WHERE USERNAME = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssis", $new_name, $new_pass, $new_pin, $old_name);

    if ($stmt->execute()) {
        // Kapag tagumpay, babalik sa Admin Panel at magpapakita kung ano ang password.
        echo "<script>alert('User updated! Default password applied if empty.'); window.location.href='admin_panel.php';</script>";
    } else {
        echo "<script>alert('Failed to update user.');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit User Info</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        /* Form Styling: Malinis at madaling basahin */
        body { font-family: 'Poppins', sans-serif; background: #f4f7f6; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .edit-box { background: white; padding: 40px; border-radius: 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); width: 400px; }
        .input-group { margin-bottom: 15px; }
        label { display: block; font-size: 14px; font-weight: 600; color: #555; }
        input { width: 100%; padding: 12px; margin-top: 5px; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box; font-size: 16px; }
        .btn-save { width: 100%; padding: 15px; background: #2e3192; color: white; border: none; border-radius: 8px; font-weight: bold; cursor: pointer; margin-top: 10px; }
        .btn-save:hover { background: #1b1464; }
    </style>
</head>
<body>
    <div class="edit-box">
        <h2>Update User Info</h2>
        <p style="font-size: 13px; color: #888; margin-bottom: 20px;">Editing: <b><?php echo htmlspecialchars($user_to_edit); ?></b></p>

        <form method="POST">
            <input type="hidden" name="old_user" value="<?php echo htmlspecialchars($user_data['USERNAME']); ?>">

            <div class="input-group">
                <label>New Username</label>
                <input type="text" name="username" value="<?php echo htmlspecialchars($user_data['USERNAME']); ?>" required>
            </div>

            <div class="input-group">
    <label>New Password</label>
    <input type="text" name="password" value="<?php echo htmlspecialchars($user_data['PASSWORD']); ?>" placeholder="Leave blank for default (BCNSHS)">
    <small style="color: #888; font-size: 11px;">*Leave blank to reset password to <b>BCNSHS</b></small>
</div>

            <div class="input-group">
                <label>New Security PIN</label>
                <input type="number" name="pin" value="<?php echo $user_data['PIN']; ?>" required>
            </div>

            <button type="submit" name="update" class="btn-save">SAVE CHANGES</button>
            <a href="admin_panel.php" style="display: block; text-align: center; margin-top: 15px; color: #999; text-decoration: none; font-size: 14px;">Cancel & Go Back</a>
        </form>
    </div>
</body>
</html>