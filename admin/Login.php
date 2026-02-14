<?php
session_start();

$error = ''; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    include '../config/db.php'; 

    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    $sql = "SELECT password FROM admin WHERE username = ?";
    $stmt = $conn->prepare($sql);

    if ($stmt) {
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $row = $result->fetch_assoc();
            if ($password === $row['password']) {
                $_SESSION['admin'] = $username;
                header("Location: index");
                exit();
            } else {
                $error = "Invalid username or password.";
            }
        } else {
            $error = "Invalid username or password.";
        }
        $stmt->close();
    } else {
        $error = "An error occurred. Please try again.";
    }
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secure Access | India Packer and Mover</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #FB0E0C; 
            --secondary: #FFB118;
            --dark: #0f172a;
            --glass: rgba(255, 255, 255, 0.95);
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #f1f5f9;
            height: 100vh;
            display: flex;
            overflow: hidden;
        }

        /* Split Screen Layout */
        .login-container {
            display: flex;
            width: 100%;
            height: 100%;
        }

        /* Left Side: Dynamic Visual */
        .visual-side {
            flex: 1.2;
            position: relative;
            background: var(--dark);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            overflow: hidden;
        }

        .visual-side img {
            position: absolute;
            width: 100%;
            height: 100%;
            object-fit: cover;
            opacity: 0.4;
            filter: grayscale(30%);
        }

        .visual-overlay {
            position: relative;
            z-index: 2;
            padding: 60px;
            max-width: 600px;
        }

        .visual-overlay h2 {
            font-size: 48px;
            font-weight: 800;
            line-height: 1.1;
            margin-bottom: 20px;
        }

        .visual-overlay p {
            font-size: 18px;
            opacity: 0.8;
            border-left: 4px solid var(--primary);
            padding-left: 20px;
        }

        /* Right Side: Glass Login Form */
        .form-side {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #ffffff;
            position: relative;
        }

        .login-box {
            width: 100%;
            max-width: 420px;
            padding: 40px;
        }

        .brand-logo {
            margin-bottom: 40px;
        }

        .brand-logo img { height: 60px; }

        .welcome-text { margin-bottom: 30px; }
        .welcome-text h3 { font-size: 28px; font-weight: 800; color: var(--dark); }
        .welcome-text p { color: #64748b; font-size: 14px; margin-top: 5px; }

        /* Floating Input Style */
        .input-group {
            margin-bottom: 20px;
            position: relative;
        }

        .input-group i {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            transition: 0.3s;
        }

        .input-group input {
            width: 100%;
            padding: 16px 16px 16px 48px;
            border: 2px solid #f1f5f9;
            border-radius: 16px;
            font-size: 15px;
            font-weight: 600;
            background: #f8fafc;
            transition: all 0.3s ease;
        }

        .input-group input:focus {
            outline: none;
            border-color: var(--secondary);
            background: #fff;
            box-shadow: 0 10px 15px -3px rgba(0,0,0,0.05);
        }

        .input-group input:focus + i {
            color: var(--primary);
        }

        .login-btn {
            width: 100%;
            padding: 16px;
            background: var(--dark);
            color: white;
            border: none;
            border-radius: 16px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .login-btn:hover {
            background: var(--primary);
            transform: translateY(-3px);
            box-shadow: 0 20px 25px -5px rgba(251, 14, 12, 0.2);
        }

        .error-toast {
            margin-top: 20px;
            background: #fff1f2;
            color: #e11d48;
            padding: 12px;
            border-radius: 12px;
            font-size: 13px;
            font-weight: 600;
            border: 1px solid #ffe4e6;
            animation: shake 0.4s ease-in-out;
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }

        .footer-links {
            margin-top: 30px;
            text-align: center;
            font-size: 14px;
        }

        .footer-links a {
            color: #64748b;
            text-decoration: none;
            font-weight: 600;
        }

        .footer-links a:hover { color: var(--primary); }

        @media (max-width: 968px) {
            .visual-side { display: none; }
            .form-side { background: var(--dark); padding: 20px; }
            .login-box { 
                background: white; 
                border-radius: 30px; 
                padding: 40px 30px;
                box-shadow: 0 25px 50px -12px rgba(0,0,0,0.5);
            }
        }
    </style>
</head>
<body>

    <div class="login-container">
        <div class="visual-side">
            <img src="https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80" alt="Logistics">
            <div class="visual-overlay">
                <h2>Precision in <br><span style="color: var(--secondary)">Every Move.</span></h2>
                <p>Welcome to the India Packer and Mover command center. Manage your operations with speed and security.</p>
            </div>
        </div>

        <div class="form-side">
            <div class="login-box">
                <div class="brand-logo">
                    <img src="../Assets/logo.png" alt="Logo">
                </div>

                <div class="welcome-text">
                    <h3>Secure Login</h3>
                    <p>Enter your credentials to access the admin panel.</p>
                </div>

                <form method="post" action="">
                    <div class="input-group">
                        <input type="text" name="username" placeholder="Username" required autocomplete="off">
                        <i class="fas fa-user-shield"></i>
                    </div>

                    <div class="input-group">
                        <input type="password" name="password" placeholder="Password" required>
                        <i class="fas fa-lock"></i>
                    </div>

                    <button type="submit" class="login-btn">
                        <span>Authorize Access</span>
                        <i class="fas fa-arrow-right"></i>
                    </button>

                    <?php if (!empty($error)): ?>
                        <div class="error-toast">
                            <i class="fas fa-circle-exclamation"></i> <?php echo $error; ?>
                        </div>
                    <?php endif; ?>
                </form>

                <div class="footer-links">
                    <a href="../index.php"><i class="fas fa-house"></i> Return to Homepage</a>
                </div>
            </div>
        </div>
    </div>

</body>
</html>