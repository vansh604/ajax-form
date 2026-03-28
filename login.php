<?php
session_start();
$conn = mysqli_connect("localhost","root","","vansh");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $login    = $_POST['login'] ?? '';
    $password = $_POST['password'] ?? '';

    if ($login != "" && $password != "") {

        $sql = "SELECT * FROM record 
                WHERE (username='$login' OR gmail='$login')
                AND password='$password'";

        $res = mysqli_query($conn, $sql);

        if (mysqli_num_rows($res) == 1) {

            $user = mysqli_fetch_assoc($res);

            $_SESSION['user_id'] = $user['id'];

            header("Location: login-form.php");
            exit();

        } else {
            echo "❌ Invalid login details";
        }
    } else {
        echo "❌ Fields empty";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Login</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:"Segoe UI", sans-serif;
}

body{
    height:100vh;
    background: linear-gradient(135deg,#667eea,#764ba2);
    display:flex;
    align-items:center;
    justify-content:center;
}

.login-card{
    width:380px;
    background:#fff;
    padding:35px 40px;
    border-radius:16px;
    box-shadow:0 20px 40px rgba(0,0,0,0.25);
    animation: fadeIn 0.6s ease;
}

.login-card h2{
    text-align:center;
    margin-bottom:25px;
    color:#333;
    font-size:24px;
}

.login-card input{
    width:100%;
    padding:12px 14px;
    margin-bottom:15px;
    border-radius:8px;
    border:1px solid #ccc;
    font-size:15px;
}

.login-card input:focus{
    border-color:#667eea;
    outline:none;
    box-shadow:0 0 6px rgba(102,126,234,0.5);
}

.login-card button{
    width:100%;
    padding:12px;
    border:none;
    border-radius:30px;
    background: linear-gradient(135deg,#667eea,#764ba2);
    color:white;
    font-size:16px;
    font-weight:bold;
    cursor:pointer;
    transition:0.3s;
}

.login-card button:hover{
    transform:translateY(-2px);
    box-shadow:0 8px 15px rgba(0,0,0,0.25);
}

@keyframes fadeIn{
    from{
        opacity:0;
        transform:translateY(20px);
    }
    to{
        opacity:1;
        transform:translateY(0);
    }
}
</style>

</head>
<body>

<div class="login-card">
    <h2>Login</h2>

    <form method="POST">
        <input type="text" name="login" placeholder="Username or Gmail" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
    </form>
</div>

</body>
</html>
