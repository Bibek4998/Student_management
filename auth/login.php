<?php
include(__DIR__.'/../config/config.php');
unset($_SESSION['error']);
include(__DIR__.'/../includes/header.php');
?>
<h2>Login</h2>
<?php if(isset($_SESSION['error'])): ?>
  <div class="alert error"><?php echo $_SESSION['error']; ?></div>
<?php endif; ?>
<form method="post" action="authenticate.php" style="max-width:480px">
  <label>Username</label>
  <input type="text" name="username" required>
  <label>Password</label>
  <div class="toggle-wrap">
    <input type="password" id="loginPassword" name="password" required>
    <span class="toggle-eye" onclick="const i=document.getElementById('loginPassword'); i.type = i.type==='password'?'text':'password';">👁</span>
  </div>
  <div style="margin-top:12px;display:flex;gap:8px">
    <button type="submit">Sign in</button>
    <a class="button secondary" href="../signup.php" style="display:inline-block;padding:10px 14px;border-radius:12px;background:#334155;color:#fff">Create an account</a>
  </div>
</form>
<?php include(__DIR__.'/../includes/footer.php'); ?>
