 <!DOCTYPE html>
<html>
<head>
<title>Login & Signup</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

<div class="form-box">


<!-- LOGIN FORM -->

<form id="loginForm" class="form" action="login.php" method="POST">

<h2>Login</h2>

<input type="text" name="username" placeholder="Username" required>

<input type="password" name="password" placeholder="Password" required>

<button type="submit" class="submit">Login</button>

</form>


<!-- SIGNUP FORM -->

<form id="signupForm" class="form" action="signup.php" method="POST">

<h2>Signup</h2>

<input type="text" name="username" placeholder="Username" required>

<input type="email" name="email" placeholder="Email" required>

<input type="password" name="password" placeholder="Password" required>

<button type="submit" class="submit">Signup</button>

</form>
<br/>
<div class="button-box">
<button onclick="showLogin()">Login</button>
<button onclick="showSignup()">Signup</button>
</div>

</div>


</div>

<script>

function showSignup(){
document.getElementById("loginForm").style.display="none";
document.getElementById("signupForm").style.display="block";
}

function showLogin(){
document.getElementById("loginForm").style.display="block";
document.getElementById("signupForm").style.display="none";
}

</script>

</body>
</html>