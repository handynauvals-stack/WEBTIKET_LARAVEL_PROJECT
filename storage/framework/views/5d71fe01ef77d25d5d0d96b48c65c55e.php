<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login & Register</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        html, body { height: 100%; font-family: Arial, sans-serif; background-color: #f0f0f0; }
        .page { display: flex; width: 100%; height: 100vh; }
        .left-panel { width: 50%; height: 100%; background-color: #d4d4d4; display: flex; align-items: center; justify-content: center; padding: 40px 30px; }
        .right-panel { width: 50%; height: 100%; overflow: hidden; background-color: #ccc; }
        .right-panel img { width: 100%; height: 100%; object-fit: cover; display: block; }
        .card { background-color: #c8c8c8; border-radius: 12px; padding: 40px 36px; width: 100%; max-width: 320px; }
        .card h2 { text-align: center; font-size: 28px; font-weight: bold; letter-spacing: 3px; margin-bottom: 28px; color: #111; font-family: 'Courier New', monospace; }
        .card label { display: block; font-size: 13px; margin-bottom: 6px; color: #222; }
        .card input[type="text"], .card input[type="password"] { width: 100%; padding: 10px 12px; margin-bottom: 18px; border: none; border-radius: 6px; background-color: #e8e8e8; font-size: 13px; color: #555; outline: none; }
        .card input[type="text"]::placeholder, .card input[type="password"]::placeholder { color: #aaa; }
        .card input[type="submit"] { width: 100%; padding: 11px; background-color: #111; color: #fff; border: none; border-radius: 6px; font-size: 15px; cursor: pointer; margin-top: 4px; letter-spacing: 1px; }
        .card input[type="submit"]:hover { background-color: #333; }
        .switch-link { text-align: center; margin-top: 16px; font-size: 12px; color: #444; }
        .switch-link span { color: #111; font-weight: bold; cursor: pointer; text-decoration: underline; }
        .switch-link span:hover { color: #555; }
        .pesan { text-align: center; font-size: 12px; margin-top: 12px; }
        .pesan.error { color: #cc0000; }
        .pesan.success { color: #117700; }
    </style>
</head>
<body>
<div class="page">
    <div class="left-panel">

        
        <div class="card" id="form-login" style="display: <?php echo e(session('active_form', 'login') === 'login' ? 'block' : 'none'); ?>">
            <h2>LOGIN</h2>
            <form action="<?php echo e(route('login.post')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <label>Username</label>
                <input type="text" name="usrname" placeholder="Username" required>
                <label>Password</label>
                <input type="password" name="pass" placeholder="Password" required>
                <input type="submit" value="Login">
            </form>
            <?php if(session('pesan') && session('active_form', 'login') === 'login'): ?>
                <p class="pesan <?php echo e(session('pesan_type')); ?>"><?php echo e(session('pesan')); ?></p>
            <?php endif; ?>
            <div class="switch-link">
                Belum ada akun? <span onclick="showForm('register')">Klik Register</span>
            </div>
        </div>

        
        <div class="card" id="form-register" style="display: <?php echo e(session('active_form') === 'register' ? 'block' : 'none'); ?>">
            <h2>REGISTER</h2>
            <form action="<?php echo e(route('register')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <label>Username</label>
                <input type="text" name="usrname" placeholder="Username" required>
                <label>Password</label>
                <input type="password" name="pass" placeholder="Password" required>
                <input type="submit" value="Buat Akun">
            </form>
            <?php if(session('pesan') && session('active_form') === 'register'): ?>
                <p class="pesan <?php echo e(session('pesan_type')); ?>"><?php echo e(session('pesan')); ?></p>
            <?php endif; ?>
            <div class="switch-link">
                Sudah punya akun? <span onclick="showForm('login')">Klik Login</span>
            </div>
        </div>

    </div>
    <div class="right-panel">
        <img src="https://img.magnific.com/free-photo/assortment-cinema-elements-red-background-with-copy-space_23-2148457848.jpg?semt=ais_hybrid&w=740&q=80" alt="Cinema">
    </div>
</div>
<script>
    function showForm(which) {
        document.getElementById('form-login').style.display    = which === 'login'    ? 'block' : 'none';
        document.getElementById('form-register').style.display = which === 'register' ? 'block' : 'none';
    }
</script>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\Webtiket\Project laravel\resources\views/auth/login.blade.php ENDPATH**/ ?>