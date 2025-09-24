<?php
require_once "config.php";

$username = "";
$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    
    if (empty($username)) {
        $error = "Harap masukkan username Anda.";
    } else {
        // Cek apakah username terdaftar
        $sql = "SELECT id FROM user WHERE username = ?";
        
        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("s", $username);
            
            if ($stmt->execute()) {
                $stmt->store_result();
                
                if ($stmt->num_rows == 1) {
                    // Generate token reset
                    $token = bin2hex(random_bytes(32));
                    $expires = date("Y-m-d H:i:s", time() + 3600); // 1 jam kedepan
                    
                    // Simpan token ke database
                    $sql = "UPDATE user SET reset_token = ?, reset_expires = ? WHERE username = ?";
                    
                    if ($update_stmt = $conn->prepare($sql)) {
                        $update_stmt->bind_param("sss", $token, $expires, $username);
                        
                        if ($update_stmt->execute()) {
                            // Redirect langsung ke halaman reset password dengan token
                            header("Location: reset-password.php?token=" . $token);
                            exit();
                        } else {
                            $error = "Terjadi kesalahan. Silakan coba lagi nanti.";
                        }
                        $update_stmt->close();
                    }
                } else {
                    $error = "Username tidak terdaftar di sistem kami.";
                }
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
    <title>Lupa Password - Mualaf Center</title>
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
        
        .forgot-container {
            background-color: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 500px;
        }
        
        .forgot-title {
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
    <div class="forgot-container">
        <h1 class="forgot-title">Lupa Password</h1>
        
        <?php if (!empty($error)): ?>
            <div class="error-message"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if (!empty($success)): ?>
            <div class="success-message"><?php echo $success; ?></div>
        <?php else: ?>
            <p>Masukkan username yang terdaftar untuk reset password.</p>
            
            <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" class="form-control" value="<?php echo $username; ?>" required>
                </div>
                
                <button type="submit" class="btn">Reset Password</button>
            </form>
        <?php endif; ?>
        
        <div class="login-link">
            <p>Ingat password Anda? <a href="login.php">Login disini</a></p>
        </div>
    </div>
</body>
</html>