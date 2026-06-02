<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - To-Do List</title>
    <link rel="stylesheet" href="asset/style.css">
    <style>
        .login-box {
            max-width: 400px;
            margin: 100px auto;
            background: white;
            padding: 40px 30px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        .password-container {
            position: relative;
            margin-top: 8px;
            margin-bottom: 20px;
        }
        .password-container input {
            width: 100%;
            padding: 12px;
            padding-right: 45px;
            margin: 0; 
            border-radius: 6px;
            border: 1px solid #cbd5e1;
            font-size: 14px;
        }
        .toggle-password {
        position: absolute;
        right: 15px;
        top: 50%;
        transform: translateY(-50%);
        cursor: pointer;
        font-size: 16px; 
        user-select: none;
        color: #94a3b8; 
        }

         .toggle-password:hover {
         color: #334155; 
        }
    </style>
</head>
<body style="background: #eef2f6;">
    <div class="login-box">
    <h1 style="text-align: center; color: #2563eb; font-weight: 800; margin-bottom: 5px; font-size: 28px;">
        To-Do List
    </h1>
    <p style="text-align: center; color: #64748b; margin-bottom: 25px; font-size: 14px;">
        Organisir tugasmu dengan mudah
    </p>

    <h2 style="margin-bottom: 20px; text-align: center; border: none; padding: 0;">Login</h2>
        
        <?php 
        session_start();
        if(isset($_SESSION['error'])) {
            echo "<p style='color: #ef4444; text-align: center; font-weight: bold; margin-bottom: 15px; font-size: 14px;'>".$_SESSION['error']."</p>";
            unset($_SESSION['error']);
        }
        if(isset($_SESSION['success'])) {
            echo "<p style='color: #10b981; text-align: center; font-weight: bold; margin-bottom: 15px; font-size: 14px;'>".$_SESSION['success']."</p>";
            unset($_SESSION['success']);
        }
        ?>

        <form method="post" action="action/login_aksi.php" autocomplete="off" style="padding: 0; background: transparent; border: none;">
            <label style="font-weight: 600; font-size: 14px;">Username:</label>
            <input type="text" name="username" required autocomplete="off" value="" style="width: 100%; padding: 12px; margin-top: 8px; margin-bottom: 15px; border-radius: 6px; border: 1px solid #cbd5e1;"><br>
            
            <label style="font-weight: 600; font-size: 14px;">Password:</label>
            <div class="password-container">
                <input type="password" id="login-password" name="password" required autocomplete="new-password" value="">
                <span class="toggle-password" onclick="togglePassword('login-password', this)">&#128065;</span>
            </div>
            
            <button type="submit" style="width: 100%; background: #2563eb; color: white; padding: 12px; border: none; border-radius: 6px; font-weight: 600; cursor: pointer; margin-top: 10px;">Login</button>
        </form>

        <p style="text-align: center; margin-top: 20px; font-size: 14px;">
            Belum punya akun? <a href="views/register.php" style="color: #2563eb; text-decoration: none; font-weight: 600; padding: 0;">Daftar di sini</a>
        </p>
    </div>

    <script>
    function togglePassword(inputId, icon) {
        const input = document.getElementById(inputId);
        if (input.type === "password") {
            input.type = "text";
            icon.innerHTML = "&#128065;&#65039;&#8205;&#128488;&#65039;"; 
        } else {
            input.type = "password";
            icon.innerHTML = "&#128065;"; 
        }
    }
</script>
</body>
</html>