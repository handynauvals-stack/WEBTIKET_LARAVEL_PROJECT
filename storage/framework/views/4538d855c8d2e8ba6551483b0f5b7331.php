<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cinema The X - Dashboard</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background-color: #e8e8e8; min-height: 100vh; }
        .navbar { background-color: #2b2b2b; display: flex; align-items: center; justify-content: space-between; padding: 14px 24px; }
        .navbar .brand { display: flex; align-items: center; gap: 10px; color: #fff; font-size: 20px; font-weight: bold; letter-spacing: 1px; text-decoration: none; }
        .navbar .nav-icons { display: flex; align-items: center; gap: 18px; }
        .navbar .nav-icons a { color: #fff; text-decoration: none; position: relative; }
        .navbar .nav-icons a:hover { color: #e0e0e0; }
        .cart-badge { position: absolute; top: -6px; right: -8px; background-color: #cc2222; color: #fff; font-size: 10px; font-weight: bold; border-radius: 50%; width: 17px; height: 17px; display: <?php echo e($cartCount > 0 ? 'flex' : 'none'); ?>; align-items: center; justify-content: center; }
        .user-wrap { position: relative; }
        .btn-user { background: none; border: none; cursor: pointer; color: #fff; padding: 0; display: flex; align-items: center; }
        .btn-user:hover { color: #e0e0e0; }
        .user-popup { display: none; position: absolute; top: calc(100% + 14px); right: 0; background-color: #2b2b2b; border: 1px solid #444; border-radius: 10px; padding: 18px 20px 14px; min-width: 220px; z-index: 9999; box-shadow: 0 8px 28px rgba(0,0,0,0.45); }
        .user-popup::before { content: ''; position: absolute; top: -7px; right: 12px; width: 13px; height: 13px; background-color: #2b2b2b; border-left: 1px solid #444; border-top: 1px solid #444; transform: rotate(45deg); }
        .user-popup.open { display: block; }
        .popup-avatar { display: flex; align-items: center; gap: 12px; margin-bottom: 14px; }
        .popup-avatar-icon { width: 40px; height: 40px; border-radius: 50%; background-color: #444; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .popup-avatar-icon svg { width: 22px; height: 22px; color: #ccc; }
        .popup-info { flex: 1; }
        .popup-username { font-size: 15px; font-weight: bold; color: #fff; word-break: break-all; }
        .popup-role { font-size: 11px; color: #999; margin-top: 2px; }
        .btn-delete-account { background: none; border: none; cursor: pointer; color: #888; padding: 4px; display: flex; align-items: center; border-radius: 4px; flex-shrink: 0; }
        .btn-delete-account:hover { color: #e05555; background-color: rgba(255,255,255,0.06); }
        .btn-delete-account svg { width: 17px; height: 17px; }
        .popup-divider { border: none; border-top: 1px solid #444; margin: 0 0 12px; }
        .popup-logout { display: flex; align-items: center; gap: 8px; width: 100%; background: none; border: none; color: #e05555; font-size: 14px; font-weight: bold; cursor: pointer; padding: 4px 0; letter-spacing: 0.5px; }
        .popup-logout:hover { color: #ff7777; }
        .popup-logout svg { width: 16px; height: 16px; }
        .main-layout { display: flex; min-height: calc(100vh - 54px); }
        .sidebar { width: 310px; min-width: 260px; background-color: #cc2222; padding: 30px 20px; flex-shrink: 0; }
        .sidebar h3 { color: #fff; font-size: 22px; font-weight: bold; letter-spacing: 2px; margin-bottom: 18px; }
        .sidebar .filter-btn { display: block; width: 100%; background-color: #b0b0b0; color: #111; border: none; padding: 12px 16px; margin-bottom: 10px; border-radius: 6px; font-size: 14px; letter-spacing: 1px; text-align: left; cursor: pointer; }
        .sidebar .filter-btn:hover { background-color: #999; }
        .sidebar .section-gap { margin-top: 28px; }
        .content { flex: 1; padding: 24px 20px; overflow-y: auto; }
        .movie-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; }
        .movie-card { background-color: #d8d8d8; border-radius: 12px; display: flex; overflow: hidden; min-height: 180px; }
        .movie-card .poster { width: 145px; min-width: 145px; overflow: hidden; }
        .movie-card .poster img { width: 100%; height: 100%; object-fit: cover; display: block; }
        .movie-card .info { padding: 16px 14px; display: flex; flex-direction: column; justify-content: space-between; flex: 1; }
        .movie-card .info .title { font-size: 15px; font-weight: bold; color: #111; margin-bottom: 6px; line-height: 1.3; }
        .movie-card .info .desc { font-size: 12px; color: #555; margin-bottom: 8px; line-height: 1.4; }
        .movie-card .info .time-label { font-size: 13px; color: #333; margin-bottom: 2px; }
        .movie-card .info .time-value { font-size: 13px; color: #333; font-family: 'Courier New', monospace; margin-bottom: 12px; }
        .movie-card .info .price-row { display: flex; align-items: center; gap: 8px; }
        .qty-badge { font-size: 13px; color: #fff; background-color: #cc2222; border-radius: 4px; padding: 2px 8px; min-width: 28px; text-align: center; display: none; font-weight: bold; }
        .qty-badge.visible { display: inline-block; }
        .btn-plus { background: none; border: none; cursor: pointer; padding: 0; display: flex; align-items: center; }
        .btn-plus svg { width: 26px; height: 26px; color: #333; }
        .btn-plus:hover svg { color: #cc2222; }
        .btn-plus:disabled svg { color: #aaa; }
        .price-text { font-size: 13px; color: #222; font-weight: bold; }
        .toast { position: fixed; bottom: 24px; right: 24px; background-color: #222; color: #fff; padding: 12px 20px; border-radius: 8px; font-size: 13px; opacity: 0; transition: opacity 0.3s; z-index: 999; pointer-events: none; }
        .toast.show { opacity: 1; }
    </style>
</head>
<body>
<nav class="navbar">
    <a class="brand" href="<?php echo e(route('dashboard')); ?>"><span>🎬</span> CINEMA THE X</a>
    <div class="nav-icons">
        <a href="<?php echo e(route('booking')); ?>" title="Keranjang">
            <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2 9m12-9l2 9M9 21a1 1 0 100-2 1 1 0 000 2zm6 0a1 1 0 100-2 1 1 0 000 2z"/>
            </svg>
            <span class="cart-badge" id="cart-badge"><?php echo e($cartCount); ?></span>
        </a>
        <div class="user-wrap">
            <button class="btn-user" onclick="togglePopup(event)" title="Akun">
                <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
            </button>
            <div class="user-popup" id="user-popup">
                <div class="popup-avatar">
                    <div class="popup-avatar-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </div>
                    <div class="popup-info">
                        <div class="popup-username"><?php echo e(session('username')); ?></div>
                        <div class="popup-role">Member</div>
                    </div>
                    <button class="btn-delete-account" onclick="deleteAccount()" title="Hapus Akun">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                    </button>
                </div>
                <hr class="popup-divider">
                <form action="<?php echo e(route('logout')); ?>" method="POST" style="margin:0">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="popup-logout">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h6a2 2 0 012 2v1"/>
                        </svg>
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>

<div class="main-layout">
    <aside class="sidebar">
        <h3>CATEGORIES</h3>
        <button class="filter-btn">ACTION</button>
        <button class="filter-btn">HORROR</button>
        <button class="filter-btn">KIDS</button>
        <button class="filter-btn">COMEDY</button>
        <button class="filter-btn">ADVENTURE</button>
        <div class="section-gap">
            <h3>LANGUAGE</h3>
            <button class="filter-btn">ENGLISH</button>
            <button class="filter-btn">INDONESIA</button>
        </div>
    </aside>
    <main class="content">
        <div class="movie-grid">
            <?php
            $movies = [
                ['title'=>'MARVEL: AVENGER ENDGAME',    'desc'=>'Sisa Avengers bangkit untuk membalikkan kerusakan yang dilakukan Thanos.',            'time'=>'18:00 - 20:00','price'=>'Rp. 80.000,00','img'=>'https://upload.wikimedia.org/wikipedia/en/0/0d/Avengers_Endgame_poster.jpg'],
                ['title'=>'MARVEL: AVENGER INFINITY WAR','desc'=>'Avengers bersatu melawan Thanos yang ingin memusnahkan setengah semesta.',          'time'=>'18:00 - 20:00','price'=>'Rp. 70.000,00','img'=>'https://upload.wikimedia.org/wikipedia/en/4/4b/Avengers_Infinity_War_poster.jpg'],
                ['title'=>'MARVEL: CAPTAIN AMERICA',    'desc'=>'Steve Rogers berubah menjadi super soldier untuk melawan HYDRA dalam Perang Dunia II.','time'=>'18:00 - 20:00','price'=>'Rp. 65.000,00','img'=>'https://upload.wikimedia.org/wikipedia/en/3/37/Captain_America_The_First_Avenger_poster.jpg'],
                ['title'=>'MARVEL: AVENGER AGE OF ULTRON','desc'=>'Tony Stark menciptakan AI Ultron yang justru menjadi ancaman bagi umat manusia.',  'time'=>'18:00 - 20:00','price'=>'Rp. 45.000,00','img'=>'https://upload.wikimedia.org/wikipedia/en/8/8a/Avengers_Age_of_Ultron_poster.jpg'],
            ];
            ?>
            <?php $__currentLoopData = $movies; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="movie-card" data-title="<?php echo e($m['title']); ?>" data-time="<?php echo e($m['time']); ?>" data-price="<?php echo e($m['price']); ?>">
                <div class="poster"><img src="<?php echo e($m['img']); ?>" alt="<?php echo e($m['title']); ?>"></div>
                <div class="info">
                    <div class="title"><?php echo e($m['title']); ?></div>
                    <div class="desc"><?php echo e($m['desc']); ?></div>
                    <div class="time-label">Time:</div>
                    <div class="time-value"><?php echo e($m['time']); ?></div>
                    <div class="price-row">
                        <button class="btn-plus" onclick="addToCart(this)">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="16"/><line x1="8" y1="12" x2="16" y2="12"/></svg>
                        </button>
                        <span class="qty-badge">0</span>
                        <span class="price-text"><?php echo e($m['price']); ?></span>
                    </div>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </main>
</div>

<div class="toast" id="toast"></div>

<script>
    var CART_URL = "<?php echo e(route('cart.action')); ?>";
    var CSRF     = "<?php echo e(csrf_token()); ?>";

    function togglePopup(e) { e.stopPropagation(); document.getElementById('user-popup').classList.toggle('open'); }
    document.addEventListener('click', function() { document.getElementById('user-popup').classList.remove('open'); });
    document.getElementById('user-popup').addEventListener('click', function(e) { e.stopPropagation(); });

    function updateBadge(count) {
        var b = document.getElementById('cart-badge');
        b.textContent = count;
        b.style.display = count > 0 ? 'flex' : 'none';
    }

    function showToast(msg) {
        var t = document.getElementById('toast');
        t.textContent = msg;
        t.classList.add('show');
        setTimeout(function() { t.classList.remove('show'); }, 2500);
    }

    function cartFetch(data, cb) {
        var fd = new FormData();
        fd.append('_token', CSRF);
        for (var k in data) fd.append(k, data[k]);
        fetch(CART_URL, { method: 'POST', body: fd })
            .then(function(r) { return r.json(); })
            .then(cb)
            .catch(function() { showToast('Terjadi kesalahan.'); });
    }

    function addToCart(btn) {
        var card = btn.closest('.movie-card');
        btn.disabled = true;
        cartFetch({ action:'add', title: card.dataset.title, time: card.dataset.time, price: card.dataset.price }, function(data) {
            if (data.success) {
                var q = btn.parentElement.querySelector('.qty-badge');
                q.textContent = (parseInt(q.textContent) || 0) + 1;
                q.classList.add('visible');
                updateBadge(data.cart_count);
                showToast('✓ Tiket ditambahkan ke pesanan');
            } else { showToast('Gagal: ' + data.message); }
            btn.disabled = false;
        });
    }

    function deleteAccount() {
        if (!confirm('Hapus akun ini secara permanen?\nSemua data pesanan juga akan dihapus.')) return;
        cartFetch({ action:'delete_account' }, function(data) {
            if (data.success) window.location = '<?php echo e(route('login')); ?>';
            else showToast('Gagal menghapus akun.');
        });
    }
</script>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\Webtiket\Project laravel\resources\views/dashboard.blade.php ENDPATH**/ ?>