<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cinema The X - Ticket Booking</title>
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
        .main-content { background-color: #fff; margin: 16px; border-radius: 6px; padding: 30px 28px; min-height: calc(100vh - 86px); }
        .main-content h2 { font-size: 22px; font-weight: bold; letter-spacing: 2px; color: #111; margin-bottom: 22px; }
        .booking-table { width: 100%; border-collapse: collapse; }
        .booking-table th { border: 1px solid #555; padding: 10px 18px; text-align: center; font-size: 14px; font-weight: bold; letter-spacing: 1px; color: #111; background-color: #f0f0f0; }
        .booking-table td { border: 1px solid #bbb; padding: 10px 18px; font-size: 13px; color: #222; text-align: center; }
        .booking-table tr:nth-child(even) td { background-color: #fafafa; }
        .booking-table tr:hover td { background-color: #f0f0f0; }
        .btn-del { background: none; border: none; cursor: pointer; color: #cc2222; font-size: 16px; padding: 0 4px; }
        .btn-del:hover { color: #aa0000; }
        .empty-msg { text-align: center; color: #888; font-size: 14px; margin-top: 40px; }
        .action-row { display: flex; justify-content: space-between; align-items: center; margin-top: 24px; flex-wrap: wrap; gap: 12px; }
        .btn-clear { background-color: #cc2222; color: #fff; border: none; padding: 9px 22px; border-radius: 6px; font-size: 13px; cursor: pointer; letter-spacing: 1px; }
        .btn-clear:hover { background-color: #aa1111; }
        .btn-back { background-color: #2b2b2b; color: #fff; border: none; padding: 9px 22px; border-radius: 6px; font-size: 13px; cursor: pointer; letter-spacing: 1px; text-decoration: none; display: inline-block; }
        .btn-back:hover { background-color: #444; }
        .total-row { font-size: 15px; font-weight: bold; color: #111; }
        .toast { position: fixed; bottom: 24px; right: 24px; background-color: #222; color: #fff; padding: 12px 20px; border-radius: 8px; font-size: 13px; opacity: 0; transition: opacity 0.3s; z-index: 998; pointer-events: none; }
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

<div class="main-content">
    <h2>TICKET BOOKING</h2>
    <?php if($bookings->isEmpty()): ?>
        <p class="empty-msg">Belum ada tiket yang dipesan.</p>
        <div style="text-align:center;margin-top:24px;">
            <a href="<?php echo e(route('dashboard')); ?>" class="btn-back">← Pilih Film</a>
        </div>
    <?php else: ?>
        <table class="booking-table">
            <thead>
                <tr><th>NO</th><th>TIME</th><th>DATE</th><th>MOVIE TITLE</th><th>PRICE</th><th>HAPUS</th></tr>
            </thead>
            <tbody id="table-body">
                <?php $__currentLoopData = $bookings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr id="row-<?php echo e($row->id); ?>">
                    <td><?php echo e($i + 1); ?></td>
                    <td><?php echo e($row->movie_time); ?></td>
                    <td><?php echo e(\Carbon\Carbon::parse($row->booking_date)->format('d/m/Y')); ?></td>
                    <td style="text-align:left;"><?php echo e($row->movie_title); ?></td>
                    <td><?php echo e($row->price); ?></td>
                    <td><button class="btn-del" onclick="deleteOne(<?php echo e($row->id); ?>)" title="Hapus">✕</button></td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
        <div class="action-row">
            <a href="<?php echo e(route('dashboard')); ?>" class="btn-back">← Tambah Film</a>
            <span class="total-row">Total: Rp. <?php echo e(number_format($total, 0, ',', '.')); ?>,00</span>
            <button class="btn-clear" onclick="clearAll()">Hapus Semua</button>
        </div>
    <?php endif; ?>
</div>

<div class="toast" id="toast"></div>

<script>
    var CART_URL = "<?php echo e(route('cart.action')); ?>";
    var CSRF     = "<?php echo e(csrf_token()); ?>";

    function togglePopup(e) { e.stopPropagation(); document.getElementById('user-popup').classList.toggle('open'); }
    document.addEventListener('click', function() { document.getElementById('user-popup').classList.remove('open'); });
    document.getElementById('user-popup').addEventListener('click', function(e) { e.stopPropagation(); });

    function showToast(msg) {
        var t = document.getElementById('toast');
        t.textContent = msg; t.classList.add('show');
        setTimeout(function() { t.classList.remove('show'); }, 2500);
    }

    function cartFetch(data, cb) {
        var fd = new FormData();
        fd.append('_token', CSRF);
        for (var k in data) fd.append(k, data[k]);
        fetch(CART_URL, { method: 'POST', body: fd })
            .then(function(r) { return r.json(); }).then(cb)
            .catch(function() { showToast('Terjadi kesalahan.'); });
    }

    function deleteOne(id) {
        cartFetch({ action:'delete_one', booking_id: id }, function(data) {
            if (data.success) {
                document.getElementById('row-' + id).remove();
                renumber();
                var b = document.getElementById('cart-badge');
                b.textContent = data.cart_count;
                b.style.display = data.cart_count > 0 ? 'flex' : 'none';
                if (data.cart_count === 0) location.reload();
                showToast('Tiket dihapus.');
            }
        });
    }

    function clearAll() {
        cartFetch({ action:'clear' }, function(data) { if (data.success) location.reload(); });
    }

    function deleteAccount() {
        if (!confirm('Hapus akun ini secara permanen?\nSemua data pesanan juga akan dihapus.')) return;
        cartFetch({ action:'delete_account' }, function(data) {
            if (data.success) window.location = '<?php echo e(route('login')); ?>';
            else showToast('Gagal menghapus akun.');
        });
    }

    function renumber() {
        document.querySelectorAll('#table-body tr').forEach(function(r, i) { r.cells[0].textContent = i + 1; });
    }
</script>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\Webtiket\Project laravel\resources\views/booking.blade.php ENDPATH**/ ?>