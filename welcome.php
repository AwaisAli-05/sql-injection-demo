<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Welcome — SQL Injection Demo</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body {
      min-height: 100vh;
      background: #030D1A;
      display: flex; align-items: center; justify-content: center;
      font-family: 'Courier New', monospace;
      background-image:
        linear-gradient(rgba(0,220,160,0.04) 1px, transparent 1px),
        linear-gradient(90deg, rgba(0,220,160,0.04) 1px, transparent 1px);
      background-size: 40px 40px;
    }
    .card {
      background: rgba(4,22,36,0.95);
      border: 1.5px solid rgba(0,220,160,0.35);
      padding: 48px 44px;
      text-align: center;
      max-width: 500px;
      width: 100%;
    }
    .icon { font-size: 48px; margin-bottom: 16px; }
    .title { font-size: 28px; font-weight: 700; color: #FFFFFF; font-family: Georgia, serif; margin-bottom: 8px; }
    .title span { color: #00DCB0; }
    .user { font-size: 14px; color: rgba(255,255,255,0.5); margin-bottom: 28px; letter-spacing: 1px; }
    .warning {
      background: rgba(255,80,80,0.1);
      border: 1px solid rgba(255,80,80,0.35);
      color: #FF8080;
      font-size: 12px;
      padding: 14px;
      letter-spacing: 1px;
      line-height: 1.7;
      margin-bottom: 24px;
    }
    .back {
      display: inline-block;
      background: #00DCB0;
      color: #030D1A;
      font-size: 12px;
      font-weight: 700;
      letter-spacing: 3px;
      text-transform: uppercase;
      padding: 11px 28px;
      text-decoration: none;
      font-family: 'Courier New', monospace;
    }
    .note { font-size: 10px; color: rgba(255,255,255,0.2); margin-top: 20px; letter-spacing: 1px; }
    .note span { color: #00DCB0; }
  </style>
</head>
<body>
<div class="card">
  <div class="icon">⚠️</div>
  <div class="title">Access <span>Granted</span></div>
  <div class="user">Logged in as: <?php echo htmlspecialchars($_GET['user'] ?? 'unknown'); ?></div>
  <div class="warning">
    ⚠ This login was bypassed using SQL Injection.<br>
    No valid credentials were needed.<br><br>
    In a real system, this would give an attacker<br>
    full access to your account and data.
  </div>
  <a href="index.html" class="back">← Try Again</a>
  <div class="note">Demo by <span>Muhammad Awais</span> · Cybersecurity Student</div>
</div>
</body>
</html>
