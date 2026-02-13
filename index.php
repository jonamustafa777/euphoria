<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Register - Euphoria</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    html, body {
      height: 100%;
    }
    body {
      display: flex;
      align-items: center;
      padding-top: 40px;
      padding-bottom: 40px;
      background-color: #f5f5f5;
    }
    .form-signin {
      width: 100%;
      max-width: 400px;
      padding: 15px;
      margin: auto;
    }
    .form-floating {
      margin: 10px 0;
    }
  </style>
</head>
<body class="text-center">

<main class="form-signin">
  <form action="register.php" method="post">
    <img class="mb-4" src="https://getbootstrap.com/docs/5.1/assets/brand/bootstrap-logo.svg" alt="" width="72" height="57">
    <h1 class="h3 mb-3 fw-normal">Register</h1>

    <div class="form-floating">
      <input type="text" class="form-control" id="floatingEmri" placeholder="Emri" name="emri" required>
      <label for="floatingEmri">Emri</label>
    </div>

    <div class="form-floating">
      <input type="text" class="form-control" id="floatingUsername" placeholder="Username" name="username" required>
      <label for="floatingUsername">Username</label>
    </div>

    <div class="form-floating">
      <input type="email" class="form-control" id="floatingEmail" placeholder="Email" name="email" required>
      <label for="floatingEmail">Email</label>
    </div>

    <div class="form-floating">
      <input type="password" class="form-control" id="floatingPassword" placeholder="Password" name="password" required>
      <label for="floatingPassword">Password</label>
    </div>

    <div class="form-floating">
      <input type="password" class="form-control" id="floatingConfirmPassword" placeholder="Confirm Password" name="confirm_password" required>
      <label for="floatingConfirmPassword">Confirm Password</label>
    </div>

    <div class="checkbox mb-3 text-start">
      <label>
        <input type="checkbox" value="remember-me" name="remember"> Remember me
      </label>
    </div>

    <button class="w-100 btn btn-lg btn-primary" type="submit" name="submit">Sign up</button>
    <p class="mt-3">Already have an account? <a href="login.php">Sign in</a></p>
  </form>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
