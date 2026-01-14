<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Login - Akun</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: "Poppins", "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
    }

    body {
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      background: linear-gradient(135deg, #0d6efd, #6610f2);
      background-attachment: fixed;
      overflow: hidden;
    }

    /* Efek cahaya latar */
    body::before {
      content: "";
      position: absolute;
      width: 300px;
      height: 300px;
      background: rgba(255, 255, 255, 0.15);
      filter: blur(120px);
      border-radius: 50%;
      top: 20%;
      left: 60%;
      transform: translate(-50%, -50%);
      animation: float 6s ease-in-out infinite alternate;
    }

    @keyframes float {
      from { transform: translate(-50%, -50%) scale(1); }
      to { transform: translate(-50%, -55%) scale(1.1); }
    }

    .login-box {
      position: relative;
      width: 380px;
      padding: 40px 35px;
      border-radius: 20px;
      background: rgba(255, 255, 255, 0.1);
      box-shadow: 0 10px 40px rgba(0, 0, 0, 0.25);
      backdrop-filter: blur(16px);
      color: #fff;
      text-align: center;
      animation: fadeIn 0.8s ease;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .login-box img {
      width: 70px;
      margin-bottom: 15px;
      filter: drop-shadow(0 3px 6px rgba(0,0,0,0.2));
    }

    .login-box h2 {
      font-size: 22px;
      margin-bottom: 28px;
      color: #fff;
      letter-spacing: 0.5px;
    }

    .form-group {
      text-align: left;
      margin-bottom: 18px;
    }

    label {
      font-size: 13px;
      color: #ddd;
      margin-bottom: 6px;
      display: block;
    }

    .form-control {
      width: 100%;
      padding: 12px 14px;
      border: none;
      border-radius: 10px;
      background: rgba(255, 255, 255, 0.2);
      color: #fff;
      font-size: 14px;
      transition: all 0.3s ease;
    }

    .form-control::placeholder {
      color: rgba(255, 255, 255, 0.7);
    }

    .form-control:focus {
      outline: none;
      background: rgba(255, 255, 255, 0.3);
      box-shadow: 0 0 0 2px rgba(255, 255, 255, 0.25);
    }

    .btn {
      width: 100%;
      padding: 12px;
      border: none;
      border-radius: 10px;
      font-size: 15px;
      font-weight: 600;
      cursor: pointer;
      transition: 0.3s;
    }

    .btn-primary {
      background: linear-gradient(to right, #00c6ff, #0072ff);
      color: #fff;
      box-shadow: 0 4px 10px rgba(0, 114, 255, 0.3);
    }

    .btn-primary:hover {
      background: linear-gradient(to right, #0096ff, #0056ff);
      transform: translateY(-2px);
    }

    .extra-links {
      margin-top: 22px;
      font-size: 13px;
      color: #ddd;
    }

    .extra-links a {
      color: #fff;
      text-decoration: none;
      font-weight: 500;
      margin: 0 6px;
      opacity: 0.9;
    }

    .extra-links a:hover {
      text-decoration: underline;
      opacity: 1;
    }
  </style>
</head>
<body>
  <div class="login-box">
    <img src="image.png" alt="Logo">
    <h2>Login </h2>
    <form action="proses/proses_login.php" method="POST">
      <div class="form-group">
        <label for="username"><i class="bi bi-person"></i> Username</label>
        <input type="text" class="form-control" name="username" id="username" placeholder="Masukkan username" required>
      </div>
      <div class="form-group">
        <label for="password"><i class="bi bi-lock"></i> Kata Sandi</label>
        <input type="password" class="form-control" name="password" id="password" placeholder="Masukkan password" required>
        <i class="bi bi-eye-slash toggle-password" id="togglePassword"></i>
      </div>

      <button type="submit" class="btn btn-primary">Masuk</button>
    </form>
    <div class="extra-links">
      <a href="#">Lupa Password?</a> • 
      <a href="#">Buat Akun Baru</a> 
     <div
      <a href="#">buatan araainr imut bwanget</a>
     </div>
    </div>
  </div>

  <script>
    const togglePassword = document.querySelector('#togglePassword');
    const passwordInput = document.querySelector('#password');

    togglePassword.addEventListener('click', () => {
      const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
      passwordInput.setAttribute('type', type);
      togglePassword.classList.toggle('bi-eye');
      togglePassword.classList.toggle('bi-eye-slash');
    });
  </script>
</body>
</html>
