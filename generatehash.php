<?php
// AJAX এর জন্য hash generate
if(isset($_POST['password'])) {
    $password = $_POST['password'];
    echo password_hash($password, PASSWORD_BCRYPT);
    exit;
}
?>

<!DOCTYPE html>
<html lang="bn">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Ultra Pro Password Hash Generator</title>
<style>
    * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
    body { display: flex; justify-content: center; align-items: center; min-height: 100vh; background: linear-gradient(135deg, #667eea, #764ba2); color: #fff; }
    .container { background: rgba(255,255,255,0.05); padding: 40px 30px; border-radius: 15px; box-shadow: 0 8px 20px rgba(0,0,0,0.25); width: 100%; max-width: 500px; text-align: center; }
    h2 { margin-bottom: 20px; font-size: 28px; letter-spacing: 1px; }
    input[type="password"] { width: 100%; padding: 12px 15px; margin-bottom: 10px; border-radius: 8px; border: none; font-size: 16px; outline: none; }
    .strength { height: 10px; border-radius: 5px; background: rgba(255,255,255,0.2); margin-bottom: 15px; overflow: hidden; }
    .strength-bar { height: 100%; width: 0%; background: #ff4757; transition: width 0.3s; }
    textarea { width: 100%; padding: 15px; border-radius: 8px; border: none; margin-top: 15px; font-size: 14px; resize: none; display: none; }
    .copy-btn { margin-top: 10px; background: #1dd1a1; border: none; padding: 12px; border-radius: 8px; font-size: 16px; cursor: pointer; display: none; transition: 0.3s; }
    .copy-btn:hover { background: #10ac84; }
    @media(max-width: 500px) { .container { padding: 30px 20px; } }
</style>
</head>
<body>
<div class="container">
    <h2>Ultra Pro Password Hash Generator</h2>
    <input type="password" id="password" placeholder="আপনার Password লিখুন">
    <div class="strength"><div class="strength-bar" id="strengthBar"></div></div>
    <textarea readonly id="hashText"></textarea>
    <button class="copy-btn" id="copyBtn">Copy Hash</button>
</div>

<script>
    const passwordInput = document.getElementById('password');
    const strengthBar = document.getElementById('strengthBar');
    const hashText = document.getElementById('hashText');
    const copyBtn = document.getElementById('copyBtn');

    // Password strength checker
    passwordInput.addEventListener('input', () => {
        const val = passwordInput.value;
        let strength = 0;
        if(val.length >= 6) strength += 1;
        if(/[A-Z]/.test(val)) strength += 1;
        if(/[a-z]/.test(val)) strength += 1;
        if(/[0-9]/.test(val)) strength += 1;
        if(/[\W]/.test(val)) strength += 1;

        const width = (strength / 5) * 100;
        strengthBar.style.width = width + '%';
        if(width < 40) strengthBar.style.background = '#ff4757';
        else if(width < 80) strengthBar.style.background = '#ffa502';
        else strengthBar.style.background = '#1dd1a1';

        // Generate hash via AJAX
        if(val.length > 0){
            fetch('', {method:'POST', headers:{'Content-Type':'application/x-www-form-urlencoded'}, body:'password=' + encodeURIComponent(val)})
            .then(res=>res.text())
            .then(hash=>{
                hashText.value = hash;
                hashText.style.display = 'block';
                copyBtn.style.display = 'inline-block';
            });
        } else {
            hashText.style.display = 'none';
            copyBtn.style.display = 'none';
        }
    });

    // Copy hash
    copyBtn.addEventListener('click', () => {
        hashText.select();
        hashText.setSelectionRange(0,99999);
        document.execCommand('copy');
        copyBtn.textContent = '✅ Copied!';
        setTimeout(()=>{ copyBtn.textContent = 'Copy Hash'; }, 1500);
    });
</script>
</body>
</html>
