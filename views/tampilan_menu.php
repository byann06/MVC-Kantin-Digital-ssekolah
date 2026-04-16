<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🍽️ Kantin Digital E</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg:        #0F0E0C;
            --bg2:       #1A1814;
            --card:      #1F1D19;
            --border:    rgba(255,255,255,0.07);
            --gold:      #D4A84B;
            --gold-light:#F5C97A;
            --text:      #F0EBE1;
            --muted:     #8A8070;
            --red:       #E8534A;
            --green:     #5DAD7A;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            background: var(--bg);
            color: var(--text);
            font-family: 'DM Sans', sans-serif;
            min-height: 100vh;
            overflow-x: hidden;
        }

        
        body::before {
            content: '';
            position: fixed; inset: 0;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='0.03'/%3E%3C/svg%3E");
            pointer-events: none; z-index: 0; opacity: 0.4;
        }

    
        header {
            position: relative; z-index: 10;
            border-bottom: 1px solid var(--border);
            background: rgba(15,14,12,0.95);
            backdrop-filter: blur(20px);
            padding: 0 48px;
            display: flex; align-items: center; justify-content: space-between;
            height: 72px;
        }

        .logo {
            font-family: 'Playfair Display', serif;
            font-size: 22px;
            font-weight: 900;
            color: var(--gold);
            letter-spacing: -0.5px;
            display: flex; align-items: center; gap: 10px;
        }
        .logo span { color: var(--text); }

        nav a {
            color: var(--muted);
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: color .2s;
        }
        nav a:hover { color: var(--gold); }

    
        .hero {
            position: relative; z-index: 1;
            text-align: center;
            padding: 80px 24px 60px;
        }

        .hero-badge {
            display: inline-block;
            background: rgba(212,168,75,0.12);
            border: 1px solid rgba(212,168,75,0.3);
            color: var(--gold);
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 2.5px;
            text-transform: uppercase;
            padding: 6px 18px;
            border-radius: 100px;
            margin-bottom: 24px;
        }

        .hero h1 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(40px, 7vw, 76px);
            font-weight: 900;
            line-height: 1.0;
            letter-spacing: -2px;
            margin-bottom: 16px;
        }

        .hero h1 em {
            font-style: italic;
            color: var(--gold);
        }

        .hero p {
            color: var(--muted);
            font-size: 16px;
            max-width: 480px;
            margin: 0 auto 40px;
            line-height: 1.7;
        }

        .hero-stats {
            display: flex; gap: 40px; justify-content: center;
            font-size: 13px; color: var(--muted);
        }
        .hero-stats strong {
            display: block;
            font-family: 'Playfair Display', serif;
            font-size: 28px;
            color: var(--text);
            font-weight: 700;
        }


        .divider {
            width: 100%; height: 1px;
            background: linear-gradient(90deg, transparent, var(--border), transparent);
            margin: 0;
        }


        .filter-bar {
            position: relative; z-index: 1;
            display: flex; align-items: center; gap: 12px;
            padding: 24px 48px;
            overflow-x: auto;
        }
        .filter-label {
            font-size: 12px; font-weight: 600; letter-spacing: 1px;
            text-transform: uppercase; color: var(--muted);
            white-space: nowrap;
        }
        .filter-btn {
            padding: 8px 18px;
            border-radius: 100px;
            border: 1px solid var(--border);
            background: transparent;
            color: var(--muted);
            font-family: 'DM Sans', sans-serif;
            font-size: 13px; font-weight: 500;
            cursor: pointer;
            transition: all .2s;
            white-space: nowrap;
        }
        .filter-btn:hover, .filter-btn.active {
            background: var(--gold);
            border-color: var(--gold);
            color: #0F0E0C;
        }

   
        .grid-section {
            position: relative; z-index: 1;
            padding: 8px 48px 80px;
        }

        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 20px;
        }

  
        .menu-card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 20px;
            overflow: hidden;
            transition: transform .3s cubic-bezier(.34,1.56,.64,1), box-shadow .3s;
            cursor: pointer;
            animation: fadeUp .5s both;
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(24px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .menu-card:nth-child(1)  { animation-delay: .05s; }
        .menu-card:nth-child(2)  { animation-delay: .10s; }
        .menu-card:nth-child(3)  { animation-delay: .15s; }
        .menu-card:nth-child(4)  { animation-delay: .20s; }
        .menu-card:nth-child(5)  { animation-delay: .25s; }
        .menu-card:nth-child(6)  { animation-delay: .30s; }
        .menu-card:nth-child(7)  { animation-delay: .35s; }
        .menu-card:nth-child(8)  { animation-delay: .40s; }
        .menu-card:nth-child(9)  { animation-delay: .45s; }
        .menu-card:nth-child(10) { animation-delay: .50s; }

        .menu-card:hover {
            transform: translateY(-6px) scale(1.01);
            box-shadow: 0 24px 48px rgba(0,0,0,0.5);
            border-color: rgba(212,168,75,0.25);
        }

        .card-img {
            height: 160px;
            display: flex; align-items: center; justify-content: center;
            font-size: 72px;
            position: relative;
            overflow: hidden;
        }

        .card-img::after {
            content: '';
            position: absolute; inset: 0;
            background: linear-gradient(to bottom, transparent 50%, var(--card));
        }

        .card-body {
            padding: 20px 22px 22px;
        }

        .card-tag {
            display: inline-flex; align-items: center; gap: 5px;
            font-size: 10px; font-weight: 700;
            letter-spacing: 1.5px; text-transform: uppercase;
            padding: 4px 10px;
            border-radius: 100px;
            margin-bottom: 12px;
        }
        .tag-pedas  { background: rgba(239,68,68,.15);  color: #F87171; }
        .tag-manis  { background: rgba(168,85,247,.15); color: #C084FC; }
        .tag-sehat  { background: rgba(34,197,94,.15);  color: #4ADE80; }
        .tag-gurih  { background: rgba(234,179,8,.15);  color: #FDE047; }

        .card-name {
            font-family: 'Playfair Display', serif;
            font-size: 19px;
            font-weight: 700;
            line-height: 1.25;
            margin-bottom: 8px;
            color: var(--text);
        }

        .card-desc {
            font-size: 13px;
            color: var(--muted);
            line-height: 1.6;
            margin-bottom: 18px;
        }

        .card-footer {
            display: flex; align-items: center; justify-content: space-between;
        }

        .card-price {
            font-family: 'Playfair Display', serif;
            font-size: 20px;
            font-weight: 700;
            color: var(--gold);
        }

        .card-badge {
            font-size: 10px; font-weight: 700;
            letter-spacing: 1px; text-transform: uppercase;
            padding: 5px 12px; border-radius: 100px;
        }
        .badge-mewah {
            background: rgba(212,168,75,.15);
            color: var(--gold);
            border: 1px solid rgba(212,168,75,.3);
        }
        .badge-hemat {
            background: rgba(93,173,122,.15);
            color: var(--green);
            border: 1px solid rgba(93,173,122,.3);
        }

        .card-btn {
            display: block;
            width: 100%;
            margin-top: 16px;
            padding: 12px;
            border-radius: 12px;
            background: rgba(255,255,255,0.05);
            border: 1px solid var(--border);
            color: var(--text);
            font-family: 'DM Sans', sans-serif;
            font-size: 13px; font-weight: 600;
            text-decoration: none;
            text-align: center;
            transition: all .2s;
        }
        .card-btn:hover {
            background: var(--gold);
            border-color: var(--gold);
            color: #0F0E0C;
        }

   
        footer {
            position: relative; z-index: 1;
            border-top: 1px solid var(--border);
            padding: 28px 48px;
            display: flex; align-items: center; justify-content: space-between;
            font-size: 13px; color: var(--muted);
        }


        @media (max-width: 768px) {
            header { padding: 0 20px; }
            .filter-bar, .grid-section { padding-left: 20px; padding-right: 20px; }
            footer { padding: 20px; flex-direction: column; gap: 8px; text-align: center; }
        }
    </style>
</head>
<body>


<header>
    <div class="logo">🍽️ <span>Kantin</span>Digital</div>
    <nav>
        <a href="index.php">Beranda</a>
    </nav>
</header>


<section class="hero">
    <div class="hero-badge">✦ Menu Hari Ini ✦</div>
    <h1>Kantin <em>Digital</em><br>Sekolah</h1>
    <p>Pilih menu favoritmu — dari sarapan hangat hingga minuman segar, semuanya ada di sini.</p>
    <div class="hero-stats">
        <div><strong><?= count($menus) ?></strong>Menu Tersedia</div>
        <div><strong>🔥</strong>Selalu Segar</div>
        <div><strong>⚡</strong>Cepat Saji</div>
    </div>
</section>

<div class="divider"></div>


<div class="filter-bar">
    <span class="filter-label">Filter:</span>
    <button class="filter-btn active" onclick="filterMenu('semua', this)">Semua</button>
    <button class="filter-btn" onclick="filterMenu('Pedas', this)">🌶️ Pedas</button>
    <button class="filter-btn" onclick="filterMenu('Manis', this)">🍬 Manis</button>
    <button class="filter-btn" onclick="filterMenu('Sehat', this)">🥗 Sehat</button>
    <button class="filter-btn" onclick="filterMenu('Gurih', this)">🧂 Gurih</button>
    <button class="filter-btn" onclick="filterMenu('hemat', this)">💰 Menu Hemat</button>
    <button class="filter-btn" onclick="filterMenu('mewah', this)">✨ Menu Mewah</button>
</div>


<section class="grid-section">
    <div class="menu-grid" id="menuGrid">
        <?php foreach ($menus as $slug => $menu): ?>
        <?php
            $isMewah = $menu['harga'] > 20000;
            $hargaFormat = 'Rp ' . number_format($menu['harga'], 0, ',', '.');
            $tagClass = 'tag-' . strtolower($menu['deskripsi']);
        ?>
        <div class="menu-card"
             data-deskripsi="<?= $menu['deskripsi'] ?>"
             data-tier="<?= $isMewah ? 'mewah' : 'hemat' ?>">

            <div class="card-img" style="background: linear-gradient(135deg, <?= $menu['warna'] ?>22, <?= $menu['warna'] ?>08);">
                <?= $menu['emoji'] ?>
            </div>

            <div class="card-body">
             
                <span class="card-tag <?= $tagClass ?>">
                    <?php
                        $icons = ['Pedas'=>'🌶️','Manis'=>'🍬','Sehat'=>'🥗','Gurih'=>'🧂'];
                        echo ($icons[$menu['deskripsi']] ?? '') . ' ' . $menu['deskripsi'];
                    ?>
                </span>

        
                <div class="card-name"><strong><?= $menu['nama'] ?></strong></div>

         
                <div class="card-desc"><?= $menu['detail'] ?></div>

                <div class="card-footer">
                    <div class="card-price"><?= $hargaFormat ?></div>
                    <?php if ($isMewah): ?>
                        <span class="card-badge badge-mewah">✨ Menu Mewah</span>
                    <?php else: ?>
                        <span class="card-badge badge-hemat">💰 Menu Hemat</span>
                    <?php endif; ?>
                </div>

 
                <a class="card-btn" href="index.php?page=kantin&item=<?= $slug ?>">
                    Lihat Detail →
                </a>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<footer>
    <span>🍽️ Kantin Digital Sekolah &mdash; WEB-II ABYAN</span>
    <span>Dibuat dengan ❤️ &nbsp;|&nbsp; MVC PHP</span>
</footer>

<script>
function filterMenu(type, btn) {
    document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');

    document.querySelectorAll('.menu-card').forEach(card => {
        const desc  = card.dataset.deskripsi;
        const tier  = card.dataset.tier;
        let visible = false;

        if (type === 'semua') visible = true;
        else if (type === 'hemat' || type === 'mewah') visible = (tier === type);
        else visible = (desc === type);

        card.style.display = visible ? '' : 'none';
    });
}
</script>
</body>
</html>
