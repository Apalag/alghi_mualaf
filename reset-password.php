<?php
require_once "config.php";

$token = $_GET["token"] ?? '';
$error = "";
$success = "";

// Validasi token
if (empty($token)) {
    $error = "Token reset tidak valid.";
} else {
    // Cek token di database
    $sql = "SELECT id, email, reset_expires FROM user WHERE reset_token = ?";
    
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("s", $token);
        
        if ($stmt->execute()) {
            $stmt->store_result();
            
            if ($stmt->num_rows == 1) {
                $stmt->bind_result($id, $email, $expires);
                $stmt->fetch();
                
                // Cek apakah token sudah kadaluarsa
                if (strtotime($expires) < time()) {
                    $error = "Link reset password sudah kadaluarsa. Silakan request link baru.";
                }
            } else {
                $error = "Token reset tidak valid.";
            }
        } else {
            $error = "Terjadi kesalahan. Silakan coba lagi nanti.";
        }
        $stmt->close();
    }
}

// Proses reset password
if ($_SERVER["REQUEST_METHOD"] == "POST" && empty($error)) {
    $new_password = $_POST["password"];
    $confirm_password = $_POST["confirm_password"];
    
    if (empty($new_password) || empty($confirm_password)) {
        $error = "Harap isi kedua field password.";
    } elseif (strlen($new_password) < 8) {
        $error = "Password minimal 8 karakter.";
    } elseif ($new_password !== $confirm_password) {
        $error = "Password tidak cocok.";
    } else {
        // Update password
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        $null = NULL;
        
        $sql = "UPDATE user SET password = ?, reset_token = ?, reset_expires = ? WHERE reset_token = ?";
        
        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("ssss", $hashed_password, $null, $null, $token);
            
            if ($stmt->execute()) {
                $success = "Password berhasil direset. Silakan <a href='login.php'>login</a> dengan password baru Anda.";
            } else {
                $error = "Terjadi kesalahan. Silakan coba lagi nanti.";
            }
            $stmt->close();
        }
    }
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - Mualaf Center</title>
    <link href="asset/img/dkm.png" rel="icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f5f5f5;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        
        .reset-container {
            background-color: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 500px;
        }
        
        .reset-title {
            text-align: center;
            margin-bottom: 20px;
            color: #388E3C;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-control {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 16px;
        }
        
        .btn {
            background-color: #4CAF50;
            color: white;
            border: none;
            padding: 12px;
            width: 100%;
            border-radius: 4px;
            font-size: 16px;
            cursor: pointer;
        }
        
        .btn:hover {
            background-color: #388E3C;
        }
        
        .error-message {
            color: #f44336;
            background-color: #ffebee;
            padding: 10px;
            border-radius: 4px;
            margin-bottom: 20px;
        }
        
        .success-message {
            color: #388E3C;
            background-color: #e8f5e9;
            padding: 10px;
            border-radius: 4px;
            margin-bottom: 20px;
        }
        
        .login-link {
            text-align: center;
            margin-top: 20px;
        }
        
        .login-link a {
            color: #4CAF50;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="reset-container">
        <h1 class="reset-title">Reset Password</h1>
        
        <?php if (!empty($error)): ?>
            <div class="error-message"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if (!empty($success)): ?>
            <div class="success-message"><?php echo $success; ?></div>
        <?php elseif (empty($error)): ?>
            <p>Silakan masukkan password baru Anda.</p>
            
            <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"] . "?token=" . $token); ?>">
                <div class="form-group">
                    <label for="password">Password Baru</label>
                    <input type="password" id="password" name="password" class="form-control" required minlength="8">
                </div>
                
                <div class="form-group">
                    <label for="confirm_password">Konfirmasi Password Baru</label>
                    <input type="password" id="confirm_password" name="confirm_password" class="form-control" required minlength="8">
                </div>
                
                <button type="submit" class="btn">Reset Password</button>
            </form>
        <?php endif; ?>
        
        <div class="login-link">
            <p><a href="login.php">Kembali ke halaman login</a></p>
        </div>
    </div>
</body>
</html>