<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🍽️ <?= $menu['nama'] ?> — Kantin Digital</title>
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
            --green:     #5DAD7A;
            --accent:    <?= $menu['warna'] ?>;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            background: var(--bg);
            color: var(--text);
            font-family: 'DM Sans', sans-serif;
            min-height: 100vh;
        }

        body::before {
            content: '';
            position: fixed; inset: 0;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='0.03'/%3E%3C/svg%3E");
            pointer-events: none; z-index: 0; opacity: 0.4;
        }

        /* HEADER */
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
            font-size: 22px; font-weight: 900;
            color: var(--gold); display: flex; align-items: center; gap: 10px;
        }
        .logo span { color: var(--text); }
        .back-btn {
            display: flex; align-items: center; gap: 8px;
            color: var(--muted); text-decoration: none;
            font-size: 14px; font-weight: 500;
            padding: 8px 16px;
            border-radius: 100px;
            border: 1px solid var(--border);
            transition: all .2s;
        }
        .back-btn:hover {
            background: var(--card);
            color: var(--text);
        }

        /* HERO IMAGE */
        .hero-image {
            position: relative; z-index: 1;
            height: 380px;
            display: flex; align-items: center; justify-content: center;
            font-size: 160px;
            overflow: hidden;
        }
        .hero-image::before {
            content: '';
            position: absolute; inset: 0;
            background: radial-gradient(ellipse at center, <?= $menu['warna'] ?>33 0%, transparent 70%);
        }
        .hero-image::after {
            content: '';
            position: absolute; bottom: 0; left: 0; right: 0;
            height: 160px;
            background: linear-gradient(to bottom, transparent, var(--bg));
        }
        .emoji-float {
            animation: floatEmoji 3s ease-in-out infinite;
            position: relative; z-index: 2;
            filter: drop-shadow(0 30px 60px <?= $menu['warna'] ?>66);
        }
        @keyframes floatEmoji {
            0%,100% { transform: translateY(0px); }
            50%      { transform: translateY(-12px); }
        }

      
        .main {
            position: relative; z-index: 1;
            max-width: 860px;
            margin: 0 auto;
            padding: 0 24px 80px;
        }

     
        .breadcrumb {
            display: flex; align-items: center; gap: 8px;
            font-size: 12px; color: var(--muted);
            margin-bottom: 24px;
        }
        .breadcrumb a { color: var(--muted); text-decoration: none; }
        .breadcrumb a:hover { color: var(--gold); }
        .breadcrumb span { color: var(--border); }

   
        .title-section { margin-bottom: 32px; }

        .tags { display: flex; align-items: center; gap: 10px; margin-bottom: 16px; flex-wrap: wrap; }
        .tag {
            font-size: 11px; font-weight: 700; letter-spacing: 1.5px;
            text-transform: uppercase; padding: 5px 14px; border-radius: 100px;
        }
        .tag-deskripsi { background: <?= $menu['warna'] ?>22; color: <?= $menu['warna'] ?>; border: 1px solid <?= $menu['warna'] ?>44; }
        .tag-badge-mewah { background: rgba(212,168,75,.15); color: var(--gold); border: 1px solid rgba(212,168,75,.3); }
        .tag-badge-hemat { background: rgba(93,173,122,.15); color: var(--green); border: 1px solid rgba(93,173,122,.3); }

        h1 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(34px, 6vw, 54px);
            font-weight: 900; line-height: 1.1;
            letter-spacing: -1.5px;
            margin-bottom: 16px;
        }

        .subtitle {
            font-size: 17px; color: var(--muted); line-height: 1.7;
        }

   
        .info-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            margin: 36px 0;
        }
        .info-card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 22px;
            animation: fadeUp .4s both;
        }
        @keyframes fadeUp {
            from { opacity:0; transform: translateY(16px); }
            to   { opacity:1; transform: translateY(0); }
        }
        .info-card:nth-child(1) { animation-delay: .1s; }
        .info-card:nth-child(2) { animation-delay: .2s; }
        .info-card:nth-child(3) { animation-delay: .3s; }

        .info-label { font-size: 11px; font-weight: 700; letter-spacing: 1.5px; text-transform: uppercase; color: var(--muted); margin-bottom: 8px; }
        .info-value { font-family: 'Playfair Display', serif; font-size: 22px; font-weight: 700; color: var(--gold); }
        .info-sub   { font-size: 13px; color: var(--muted); margin-top: 4px; }

     
        .detail-section {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 32px;
            margin-bottom: 24px;
            animation: fadeUp .4s .35s both;
        }
        .section-title {
            font-family: 'Playfair Display', serif;
            font-size: 20px; font-weight: 700;
            margin-bottom: 16px;
            display: flex; align-items: center; gap: 10px;
        }
        .section-title::after {
            content: '';
            flex: 1; height: 1px;
            background: var(--border);
        }
        .detail-text { font-size: 15px; color: var(--muted); line-height: 1.8; }

      
        .other-title {
            font-family: 'Playfair Display', serif;
            font-size: 26px; font-weight: 700;
            margin: 48px 0 20px;
        }
        .other-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 14px;
        }
        .other-card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 18px;
            text-decoration: none; color: var(--text);
            transition: all .2s;
            display: flex; align-items: center; gap: 14px;
        }
        .other-card:hover {
            border-color: rgba(212,168,75,.25);
            background: #26231E;
            transform: translateY(-2px);
        }
        .other-emoji { font-size: 32px; }
        .other-name  { font-size: 13px; font-weight: 600; margin-bottom: 4px; }
        .other-price { font-size: 12px; color: var(--gold); }


        .cta {
            display: block;
            background: var(--gold);
            color: #0F0E0C;
            font-family: 'DM Sans', sans-serif;
            font-size: 15px; font-weight: 700;
            text-align: center;
            padding: 16px;
            border-radius: 14px;
            text-decoration: none;
            margin-top: 24px;
            transition: all .2s;
        }
        .cta:hover { background: var(--gold-light); transform: translateY(-2px); }

        footer {
            position: relative; z-index: 1;
            border-top: 1px solid var(--border);
            padding: 28px 48px;
            text-align: center;
            font-size: 13px; color: var(--muted);
        }

        @media(max-width:640px) {
            header { padding: 0 16px; }
            .info-grid { grid-template-columns: 1fr 1fr; }
            .main { padding: 0 16px 60px; }
            footer { padding: 20px; }
        }
    </style>
</head>
<body>


<header>
    <div class="logo">🍽️ <span>Kantin</span>Digital</div>
    <a href="index.php" class="back-btn">← Kembali ke Menu</a>
</header>


<div class="hero-image">
    <span class="emoji-float"><?= $menu['emoji'] ?></span>
</div>


<div class="main">

   
    <div class="breadcrumb">
        <a href="index.php">Beranda</a>
        <span>/</span>
        <a href="index.php?page=kantin">Menu</a>
        <span>/</span>
        <span style="color:var(--text)"><?= $menu['nama'] ?></span>
    </div>

  
    <div class="title-section">
        <div class="tags">
            <span class="tag tag-deskripsi">
                <?php
                    $icons = ['Pedas'=>'🌶️','Manis'=>'🍬','Sehat'=>'🥗','Gurih'=>'🧂'];
                    echo ($icons[$menu['deskripsi']] ?? '') . ' ' . $menu['deskripsi'];
                ?>
            </span>
            <?php if ($menu['harga'] > 20000): ?>
                <span class="tag tag-badge-mewah">✨ Menu Mewah</span>
            <?php else: ?>
                <span class="tag tag-badge-hemat">💰 Menu Hemat</span>
            <?php endif; ?>
        </div>

        <h1><strong><?= $menu['nama'] ?></strong></h1>
        <p class="subtitle"><?= $menu['detail'] ?></p>
    </div>

   
    <div class="info-grid">
        <div class="info-card">
            <div class="info-label">Harga</div>
            <div class="info-value">Rp <?= number_format($menu['harga'], 0, ',', '.') ?></div>
            <div class="info-sub">per porsi</div>
        </div>
        <div class="info-card">
            <div class="info-label">Kategori</div>
            <div class="info-value"><?= $menu['deskripsi'] ?></div>
            <div class="info-sub">karakter rasa</div>
        </div>
        <div class="info-card">
            <div class="info-label">Kelas Menu</div>
            <div class="info-value"><?= $menu['harga'] > 20000 ? 'Mewah' : 'Hemat' ?></div>
            <div class="info-sub"><?= $menu['harga'] > 20000 ? '> Rp 20.000' : '≤ Rp 20.000' ?></div>
        </div>
    </div>

    
    <div class="detail-section">
        <div class="section-title">📋 Deskripsi Menu</div>
        <p class="detail-text">
            <?= $menu['nama'] ?> adalah salah satu menu andalan Kantin Digital yang wajib kamu coba!
            <?= $menu['detail'] ?>
            Disajikan fresh setiap hari dengan bahan-bahan pilihan berkualitas tinggi.
        </p>
    </div>

    <a class="cta" href="index.php?page=kantin">← Lihat Semua Menu Lainnya</a>

   
    <div class="other-title">Menu Lainnya</div>
    <div class="other-grid">
        <?php foreach ($allMenus as $slug => $m):
            if ($m['nama'] === $menu['nama']) continue;
        ?>
        <a class="other-card" href="index.php?page=kantin&item=<?= $slug ?>">
            <span class="other-emoji"><?= $m['emoji'] ?></span>
            <div>
                <div class="other-name"><?= $m['nama'] ?></div>
                <div class="other-price">Rp <?= number_format($m['harga'], 0, ',', '.') ?></div>
            </div>
        </a>
        <?php endforeach; ?>
    </div>

</div>

<footer>🍽️ Kantin Digital Sekolah &mdash; WEB-II ABYAN &nbsp;|&nbsp; MVC PHP</footer>

</body>
</html>
