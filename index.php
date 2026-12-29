<?php
session_start();
require_once 'pdo.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = $_POST['email'];
    $pw = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? AND password = ?");
    $stmt->execute([$email, $pw]);

    $user = $stmt->fetch();
    if ($user) {

        $_SESSION['user_id'] = $user['id'];
        $id = $_SESSION['user_id'];
        $time = $pdo->query("INSERT INTO connexion(id_member, date_creation) VALUES($id, NOW())");
        header("Location: page.php");
        exit;

    } else {
        echo "Email ou mot de passe incorrect";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Connexion</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
    }

    body {
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      background-color: #141414;
      background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1440 900' preserveAspectRatio='xMidYMid slice'%3E%3Cdefs%3E%3ClinearGradient id='sky' x1='0' y1='0' x2='0' y2='1'%3E%3Cstop offset='0%25' stop-color='%23595959'/%3E%3Cstop offset='60%25' stop-color='%23a3a3a3'/%3E%3Cstop offset='100%25' stop-color='%23d4d4d4'/%3E%3C/linearGradient%3E%3C/defs%3E%3Crect width='1440' height='900' fill='url(%23sky)'/%3E%3Cpath d='M0,340 L120,240 L260,310 L420,200 L580,290 L760,210 L930,300 L1100,220 L1280,290 L1440,210 L1440,900 L0,900 Z' fill='%23787878' opacity='0.8'/%3E%3Cpath d='M0,450 L180,350 L360,420 L540,330 L720,410 L910,320 L1080,410 L1260,340 L1440,420 L1440,900 L0,900 Z' fill='%23525252' opacity='0.9'/%3E%3Cpath d='M0,560 L150,470 L320,540 L510,450 L700,530 L880,460 L1090,540 L1270,450 L1440,530 L1440,900 L0,900 Z' fill='%23333333'/%3E%3Cpath d='M0,690 L220,610 L440,670 L660,590 L880,660 L1120,600 L1320,660 L1440,620 L1440,900 L0,900 Z' fill='%231c1c1c'/%3E%3Cpath d='M0,800 L280,740 L560,790 L840,730 L1140,780 L1440,730 L1440,900 L0,900 Z' fill='%230d0d0d'/%3E%3C/svg%3E");
      background-size: cover;
      background-position: center;
      padding: 20px;
    }

    .login-card {
      display: flex;
      width: 100%;
      max-width: 920px;
      min-height: 540px;
      border-radius: 16px;
      overflow: hidden;
      border: 1px solid rgba(255, 255, 255, 0.22);
      box-shadow: 0 30px 60px rgba(0, 0, 0, 0.55);
      background: linear-gradient(
        105deg,
        rgba(110, 110, 110, 0.52) 0%,
        rgba(65, 65, 65, 0.65) 42%,
        rgba(12, 12, 12, 0.94) 56%,
        #050505 100%
      );
      backdrop-filter: blur(22px);
      -webkit-backdrop-filter: blur(22px);
    }

    .form-side {
      flex: 1;
      display: flex;
      flex-direction: column;
      justify-content: center;
      padding: 48px 56px;
      z-index: 2;
    }

    .form-side h1 {
      color: #ffffff;
      font-size: 28px;
      font-weight: 600;
      margin-bottom: 6px;
      letter-spacing: -0.3px;
    }

    .subtitle {
      color: rgba(255, 255, 255, 0.7);
      font-size: 13px;
      margin-bottom: 32px;
    }

    .input-group {
      margin-bottom: 18px;
    }

    .label-row {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 7px;
    }

    .input-group label {
      color: #e5e5e5;
      font-size: 12px;
      font-weight: 500;
    }

    .forgot-link {
      color: rgba(255, 255, 255, 0.75);
      font-size: 11px;
      text-decoration: none;
    }

    .forgot-link:hover {
      color: #ffffff;
      text-decoration: underline;
    }

    .input-wrapper {
      position: relative;
    }

    .input-group input {
      width: 100%;
      padding: 13px 18px;
      border-radius: 999px;
      border: 1px solid rgba(255, 255, 255, 0.25);
      background: rgba(255, 255, 255, 0.12);
      color: #ffffff;
      font-size: 13px;
      outline: none;
      transition: all 0.25s ease;
    }

    .input-group input::placeholder {
      color: rgba(255, 255, 255, 0.5);
    }

    .input-group input:focus {
      border-color: rgba(255, 255, 255, 0.6);
      background: rgba(255, 255, 255, 0.18);
    }

    .toggle-pwd {
      position: absolute;
      right: 16px;
      top: 50%;
      transform: translateY(-50%);
      background: none;
      border: none;
      color: rgba(255, 255, 255, 0.65);
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .toggle-pwd:hover {
      color: #ffffff;
    }

    .btn-submit {
      width: 100%;
      padding: 13px;
      margin-top: 10px;
      border-radius: 999px;
      border: 1px solid rgba(255, 255, 255, 0.1);
      background-color: #050505;
      color: #ffffff;
      font-size: 13px;
      font-weight: 600;
      cursor: pointer;
      transition: background-color 0.2s, transform 0.1s;
    }

    .btn-submit:hover {
      background-color: #1a1a1a;
    }

    .btn-submit:active {
      transform: scale(0.98);
    }

    .status-msg {
      margin-top: 14px;
      padding: 10px 14px;
      border-radius: 10px;
      font-size: 12px;
      text-align: center;
      display: none;
    }

    .status-msg.success {
      display: block;
      background: rgba(16, 185, 129, 0.18);
      border: 1px solid rgba(16, 185, 129, 0.45);
      color: #86efac;
    }

    .status-msg.error {
      display: block;
      background: rgba(239, 68, 68, 0.18);
      border: 1px solid rgba(239, 68, 68, 0.45);
      color: #fecaca;
    }

    .register-text {
      text-align: center;
      margin-top: 22px;
      font-size: 11px;
      color: rgba(255, 255, 255, 0.65);
      line-height: 1.6;
    }

    .register-text a {
      color: #ffffff;
      text-decoration: underline;
      font-weight: 500;
    }

    .art-side {
      flex: 1.05;
      position: relative;
      display: flex;
      align-items: flex-end;
      justify-content: center;
      overflow: hidden;
    }

    #catCanvas {
      width: 100%;
      height: 100%;
      display: block;
    }

    @media (max-width: 768px) {
      .art-side {
        display: none;
      }
      .form-side {
        padding: 40px 28px;
      }
      .login-card {
        max-width: 400px;
        min-height: auto;
        background: rgba(45, 45, 45, 0.72);
      }
    }
  </style>
</head>
<body>

  <div class="login-card">
    <div class="form-side">
      <h1>Connexion</h1>
      <p class="subtitle">Connectez-vous pour accéder à votre espace</p>

      <form id="loginForm" method="POST">
        <div class="input-group">
          <div class="label-row">
            <label for="email">E-mail</label>
          </div>
          <input type="email" id="email" name="email" placeholder="Entrez votre e-mail" required>
        </div>

        <div class="input-group">
          <div class="label-row">
            <label for="password">Mot de passe</label>
            <a href="#" class="forgot-link">Mot de passe oublié ?</a>
          </div>
          <div class="input-wrapper">
            <input type="password" id="password" name="password" placeholder="Entrez votre mot de passe" required>
            <button type="button" class="toggle-pwd" id="togglePwd" aria-label="Afficher le mot de passe">
              <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                <circle cx="12" cy="12" r="3"></circle>
              </svg>
            </button>
          </div>
        </div>

        <button type="submit" class="btn-submit" id="submitBtn">Se connecter</button>
        <div id="statusMsg" class="status-msg"></div>
      </form>

      <div class="register-text">
        Vous n'avez pas encore de compte ?<br>
        <a href="register.php">S'inscrire</a>
      </div>
    </div>

    <div class="art-side">
      <canvas id="catCanvas"></canvas>
    </div>
  </div>

  <script>
    // Afficher / Masquer le mot de passe
    const passwordInput = document.getElementById('password');
    const togglePwd = document.getElementById('togglePwd');

    togglePwd.addEventListener('click', () => {
      const isPwd = passwordInput.type === 'password';
      passwordInput.type = isPwd ? 'text' : 'password';
      togglePwd.style.opacity = isPwd ? '1' : '0.65';
    });
    // Dessin du chat en demi-teinte (points)
    const canvas = document.getElementById('catCanvas');
    const ctx = canvas.getContext('2d');

    function drawCatHalftone() {
      const w = canvas.parentElement.clientWidth || 460;
      const h = canvas.parentElement.clientHeight || 540;
      canvas.width = w;
      canvas.height = h;

      const off = document.createElement('canvas');
      off.width = w;
      off.height = h;
      const octx = off.getContext('2d');

      octx.fillStyle = '#000';
      octx.fillRect(0, 0, w, h);

      const cx = w * 0.44;
      const cy = h * 0.54;

      // Oreilles
      octx.fillStyle = '#bdbdbd';
      octx.beginPath();
      octx.moveTo(cx - 115, cy - 30);
      octx.lineTo(cx - 125, cy - 190);
      octx.lineTo(cx - 25, cy - 95);
      octx.closePath();
      octx.fill();

      octx.beginPath();
      octx.moveTo(cx + 25, cy - 95);
      octx.lineTo(cx + 125, cy - 190);
      octx.lineTo(cx + 115, cy - 30);
      octx.closePath();
      octx.fill();

      octx.fillStyle = '#2a2a2a';
      octx.beginPath();
      octx.moveTo(cx - 98, cy - 60);
      octx.lineTo(cx - 105, cy - 155);
      octx.lineTo(cx - 45, cy - 95);
      octx.closePath();
      octx.fill();

      octx.beginPath();
      octx.moveTo(cx + 45, cy - 95);
      octx.lineTo(cx + 105, cy - 155);
      octx.lineTo(cx + 98, cy - 60);
      octx.closePath();
      octx.fill();

      // Tête
      const headGrad = octx.createRadialGradient(cx, cy - 20, 20, cx, cy, 175);
      headGrad.addColorStop(0, '#c2c2c2');
      headGrad.addColorStop(0.65, '#7a7a7a');
      headGrad.addColorStop(1, '#121212');
      octx.fillStyle = headGrad;
      octx.beginPath();
      octx.ellipse(cx, cy + 10, 145, 130, 0, 0, Math.PI * 2);
      octx.fill();

      // Épaules
      const bodyGrad = octx.createRadialGradient(cx, cy + 200, 30, cx, cy + 200, 220);
      bodyGrad.addColorStop(0, '#969696');
      bodyGrad.addColorStop(0.7, '#4a4a4a');
      bodyGrad.addColorStop(1, '#080808');
      octx.fillStyle = bodyGrad;
      octx.beginPath();
      octx.ellipse(cx, cy + 210, 195, 150, 0, 0, Math.PI * 2);
      octx.fill();

      // Yeux
      octx.fillStyle = '#0e0e0e';
      octx.beginPath();
      octx.ellipse(cx - 52, cy - 8, 26, 17, 0.15, 0, Math.PI * 2);
      octx.ellipse(cx + 52, cy - 8, 26, 17, -0.15, 0, Math.PI * 2);
      octx.fill();

      octx.fillStyle = '#cfcfcf';
      octx.beginPath();
      octx.ellipse(cx - 52, cy - 8, 12, 7, 0.15, 0, Math.PI * 2);
      octx.ellipse(cx + 52, cy - 8, 12, 7, -0.15, 0, Math.PI * 2);
      octx.fill();

      octx.fillStyle = '#111';
      octx.beginPath();
      octx.ellipse(cx - 52, cy - 8, 4, 8, 0, 0, Math.PI * 2);
      octx.ellipse(cx + 52, cy - 8, 4, 8, 0, 0, Math.PI * 2);
      octx.fill();

      // Nez
      octx.fillStyle = '#1f1f1f';
      octx.beginPath();
      octx.moveTo(cx - 16, cy + 32);
      octx.lineTo(cx + 16, cy + 32);
      octx.lineTo(cx, cy + 52);
      octx.closePath();
      octx.fill();

      // Moustaches
      octx.strokeStyle = '#d4d4d4';
      octx.lineWidth = 3.2;
      for (let i = -1; i <= 1; i++) {
        octx.beginPath();
        octx.moveTo(cx + 68, cy + 38 + i * 14);
        octx.lineTo(cx + 215, cy + 28 + i * 24);
        octx.stroke();

        octx.beginPath();
        octx.moveTo(cx - 68, cy + 38 + i * 14);
        octx.lineTo(cx - 210, cy + 28 + i * 24);
        octx.stroke();
      }

      const imgData = octx.getImageData(0, 0, w, h).data;
      ctx.clearRect(0, 0, w, h);

      const step = 6;
      for (let y = 0; y < h; y += step) {
        for (let x = 0; x < w; x += step) {
          const idx = (y * w + x) * 4;
          const brightness = imgData[idx] / 255;
          const fadeLeft = Math.min(1, Math.max(0, (x - 10) / 90));
          const val = brightness * fadeLeft;

          if (val > 0.08) {
            const radius = val * (step * 0.46);
            ctx.fillStyle = `rgba(215, 215, 215, ${0.15 + val * 0.65})`;
            ctx.beginPath();
            ctx.arc(x, y, radius, 0, Math.PI * 2);
            ctx.fill();
          }
        }
      }
    }

    drawCatHalftone();
    window.addEventListener('resize', drawCatHalftone);
  </script>

</body>
</html> 