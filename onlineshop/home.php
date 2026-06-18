<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pastimes - Curated Vintage Clothing</title>
    <link rel="stylesheet" href="styles/style.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600&family=Inter:wght@400;500;600&display=swap');

        :root {
            --brown-deep: #4a2610;
            --brown-main: #6B3E1B;
            --brown-mid: #8B5E3C;
            --tan: #C8955A;
            --tan-light: #D2B48C;
            --cream: #F5EDD8;
            --cream-light: #FDF8EF;
            --parchment: #F9F3E3;
            --text-dark: #2A1A0E;
            --text-mid: #5A3E28;
        }

        * { margin:0; padding:0; box-sizing:border-box; }

        body {
            font-family: 'Inter', 'Segoe UI', sans-serif;
            background: var(--cream-light);
            color: var(--text-dark);
        }

        /* ── NAVBAR ── */
        .navbar {
            background: var(--brown-main);
            padding: 0 40px;
            height: 64px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 1px 0 rgba(0,0,0,0.2);
        }

        .logo {
            font-family: 'Playfair Display', serif;
            font-size: 22px;
            font-weight: 600;
            color: var(--cream);
            text-decoration: none;
            letter-spacing: 0.5px;
            transition: color 0.25s;
        }
        .logo:hover { color: var(--tan-light); }
        .logo span { color: var(--tan-light); }

        .nav-links {
            display: flex;
            gap: 28px;
            align-items: center;
        }
        .nav-links a {
            color: rgba(253,248,239,0.85);
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            letter-spacing: 0.2px;
            transition: color 0.25s;
            position: relative;
        }
        .nav-links a::after {
            content: '';
            position: absolute;
            bottom: -2px; left: 0;
            width: 0; height: 1.5px;
            background: var(--tan-light);
            transition: width 0.25s;
        }
        .nav-links a:hover { color: var(--tan-light); }
        .nav-links a:hover::after { width: 100%; }

        .nav-buttons { display: flex; gap: 10px; }

        .nav-btn {
            padding: 7px 18px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.2s;
            letter-spacing: 0.2px;
        }
        .nav-btn-login {
            background: transparent;
            color: var(--cream);
            border: 1.5px solid rgba(255,255,255,0.45);
        }
        .nav-btn-login:hover {
            background: rgba(255,255,255,0.12);
            border-color: rgba(255,255,255,0.7);
        }
        .nav-btn-signup {
            background: var(--tan);
            color: #fff;
            border: 1.5px solid transparent;
        }
        .nav-btn-signup:hover {
            background: var(--tan-light);
            color: var(--brown-deep);
        }

        /* ── HERO ── */
        .hero {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 40px;
            padding: 64px 48px;
            background: #fff;
            margin: 20px;
            border-radius: 16px;
            border: 0.5px solid #e8ddd0;
            animation: fadeUp 0.55s ease both;
        }
        @keyframes fadeUp {
            from { opacity:0; transform: translateY(18px); }
            to   { opacity:1; transform: translateY(0); }
        }

        .hero-content { flex: 1; }
        .hero-content h1 {
            font-family: 'Playfair Display', serif;
            font-size: 46px;
            font-weight: 600;
            line-height: 1.15;
            color: var(--text-dark);
            margin-bottom: 18px;
        }
        .hero-content h1 em {
            font-style: normal;
            color: var(--brown-main);
        }
        .hero-content p {
            font-size: 17px;
            color: #7A5C42;
            line-height: 1.65;
            margin-bottom: 32px;
            max-width: 440px;
        }

        .hero-buttons { display: flex; gap: 12px; flex-wrap: wrap; }

        .btn-primary {
            background: var(--brown-main);
            color: #fff;
            padding: 12px 28px;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 600;
            text-decoration: none;
            border: none;
            cursor: pointer;
            transition: background 0.2s, transform 0.15s;
            display: inline-block;
        }
        .btn-primary:hover {
            background: var(--brown-deep);
            transform: translateY(-1px);
            text-decoration: none;
        }

        .btn-secondary {
            background: transparent;
            color: var(--brown-main);
            padding: 12px 28px;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 600;
            text-decoration: none;
            border: 1.5px solid var(--brown-mid);
            cursor: pointer;
            transition: all 0.2s;
            display: inline-block;
        }
        .btn-secondary:hover {
            background: var(--brown-main);
            color: #fff;
            border-color: var(--brown-main);
            transform: translateY(-1px);
            text-decoration: none;
        }

        .hero-visual {
            flex: 1;
            max-width: 340px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }
        .hero-tile {
            background: var(--cream);
            border-radius: 12px;
            height: 100px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 6px;
            border: 0.5px solid #ddd0bb;
            transition: transform 0.25s, box-shadow 0.25s;
            cursor: default;
        }
        .hero-tile:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 20px rgba(107,62,27,0.12);
        }
        .hero-tile:nth-child(1) { animation: fadeUp 0.55s 0.1s ease both; }
        .hero-tile:nth-child(2) { animation: fadeUp 0.55s 0.2s ease both; }
        .hero-tile:nth-child(3) { animation: fadeUp 0.55s 0.3s ease both; }
        .hero-tile:nth-child(4) { animation: fadeUp 0.55s 0.4s ease both; }
        .tile-icon { font-size: 24px; }
        .tile-label { font-size: 12px; font-weight: 500; color: var(--brown-mid); }

        /* ── FEATURES ── */
        .features {
            padding: 60px 48px;
            text-align: center;
            background: var(--parchment);
        }
        .features h2 {
            font-family: 'Playfair Display', serif;
            font-size: 34px;
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 10px;
        }
        .features-sub {
            color: #7A5C42;
            font-size: 17px;
            margin-bottom: 44px;
        }
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
        }
        .feature-card {
            background: #fff;
            padding: 36px 24px;
            border-radius: 12px;
            border: 0.5px solid #e0d4c0;
            border-bottom: 3px solid var(--tan-light);
            transition: transform 0.3s, box-shadow 0.3s;
            animation: fadeUp 0.5s ease both;
        }
        .feature-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 28px rgba(107,62,27,0.1);
        }
        .feature-icon {
            font-size: 36px;
            margin-bottom: 16px;
        }
        .feature-card h3 {
            font-size: 16px;
            font-weight: 600;
            color: var(--brown-main);
            margin-bottom: 10px;
        }
        .feature-card p {
            font-size: 14px;
            color: #7A5C42;
            line-height: 1.6;
        }

        /* ── ITEM CARDS ── */
        .items-section { padding: 20px 48px 48px; }
        .section-title {
            font-family: 'Playfair Display', serif;
            font-size: 24px;
            color: var(--text-dark);
            margin-bottom: 20px;
        }
        .items-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
            gap: 20px;
        }
        .item-card {
            background: #fff;
            border: 0.5px solid #e0d4c0;
            border-radius: 12px;
            overflow: hidden;
            transition: transform 0.3s, box-shadow 0.3s;
        }
        .item-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 24px rgba(107,62,27,0.12);
        }
        .item-image {
            width: 100%; height: 160px;
            background: linear-gradient(135deg, var(--cream) 0%, #e8d5be 100%);
            display: flex; align-items: center; justify-content: center;
            font-size: 40px;
            color: var(--brown-mid);
        }
        .item-details { padding: 14px 16px; }
        .item-details h3 { font-size: 15px; font-weight: 600; color: var(--text-dark); margin-bottom: 6px; }
        .item-details p { font-size: 13px; color: #888; margin-bottom: 10px; }
        .item-price { font-size: 18px; font-weight: 600; color: var(--brown-main); }

        /* ── STAT CARDS ── */
        .stats-section { padding: 20px 48px; }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
            gap: 14px;
            margin-bottom: 24px;
        }
        .stat-card {
            background: var(--brown-main);
            color: #fff;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            transition: background 0.25s, transform 0.2s;
        }
        .stat-card:hover {
            background: var(--brown-deep);
            transform: translateY(-2px);
        }
        .stat-title { font-size: 12px; opacity: 0.8; margin-bottom: 8px; letter-spacing: 0.5px; text-transform: uppercase; }
        .stat-value { font-size: 28px; font-weight: 600; }

        /* ── STATUS BADGES ── */
        .badge-row { display: flex; gap: 10px; flex-wrap: wrap; padding: 0 48px 28px; }
        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 5px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 0.3px;
        }
        .status-badge::before {
            content: '';
            width: 6px; height: 6px;
            border-radius: 50%;
            background: currentColor;
            opacity: 0.7;
        }
        .badge-pending { background: #FEF3C7; color: #92400E; }
        .badge-approved { background: #D1FAE5; color: #065F46; }
        .badge-sold { background: #F3F4F6; color: #4B5563; }

        /* ── CTA ── */
        .cta-section {
            background: var(--brown-main);
            margin: 20px;
            padding: 56px 48px;
            border-radius: 16px;
            text-align: center;
            color: #fff;
            position: relative;
            overflow: hidden;
        }
        .cta-section h2 {
            font-family: 'Playfair Display', serif;
            font-size: 34px;
            font-weight: 600;
            color: #fff;
            margin-bottom: 14px;
            position: relative;
        }
        .cta-section p {
            font-size: 17px;
            opacity: 0.85;
            margin-bottom: 28px;
            position: relative;
        }
        .cta-btn {
            background: #fff;
            color: var(--brown-main);
            padding: 13px 32px;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: background 0.2s, transform 0.15s;
            position: relative;
            text-decoration: none;
            display: inline-block;
        }
        .cta-btn:hover {
            background: var(--tan-light);
            transform: translateY(-1px);
        }

        /* ── FORMS ── */
        .form-section {
            background: #fff;
            margin: 20px;
            padding: 36px 40px;
            border-radius: 16px;
            border: 0.5px solid #e0d4c0;
        }
        .form-section h2 {
            font-family: 'Playfair Display', serif;
            font-size: 22px;
            color: var(--text-dark);
            text-align: left;
            margin-bottom: 24px;
        }
        .form-row { margin-bottom: 18px; }
        label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: var(--text-mid);
            margin-bottom: 6px;
            letter-spacing: 0.2px;
        }
        input, select, textarea {
            width: 100%;
            padding: 10px 14px;
            border: 1.5px solid #DDD0BB;
            border-radius: 7px;
            font-size: 14px;
            font-family: inherit;
            color: var(--text-dark);
            background: var(--cream-light);
            transition: border-color 0.2s, box-shadow 0.2s;
            outline: none;
        }
        input:focus, select:focus, textarea:focus {
            border-color: var(--brown-main);
            box-shadow: 0 0 0 3px rgba(107,62,27,0.1);
            background: #fff;
        }
        .form-btn {
            background: var(--brown-main);
            color: #fff;
            padding: 11px 28px;
            border: none;
            border-radius: 7px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s, transform 0.15s;
            font-family: inherit;
            margin-top: 4px;
        }
        .form-btn:hover { background: var(--brown-deep); transform: translateY(-1px); }

        /* ── FOOTER ── */
        .footer {
            background: var(--brown-deep);
            padding: 40px 48px 24px;
            margin-top: 20px;
            color: var(--cream);
        }
        .footer-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
            gap: 28px;
            max-width: 1200px;
            margin: 0 auto 28px;
        }
        .footer h4 {
            color: var(--tan-light);
            font-size: 13px;
            font-weight: 600;
            letter-spacing: 0.8px;
            text-transform: uppercase;
            margin-bottom: 14px;
        }
        .footer a {
            display: block;
            color: rgba(245,237,216,0.7);
            text-decoration: none;
            font-size: 13px;
            margin-bottom: 9px;
            transition: color 0.2s;
        }
        .footer a:hover { color: var(--tan-light); }
        .footer-bottom {
            border-top: 0.5px solid rgba(255,255,255,0.12);
            padding-top: 20px;
            text-align: center;
            font-size: 12px;
            color: rgba(245,237,216,0.5);
        }

        /* ── ALERTS ── */
        .alerts-row { padding: 0 48px 20px; display: flex; flex-direction: column; gap: 8px; }
        .alert {
            padding: 11px 16px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .alert-success { background: #D1FAE5; color: #065F46; border: 0.5px solid #A7F3D0; }
        .alert-error   { background: #FEE2E2; color: #991B1B; border: 0.5px solid #FECACA; }
        .alert-warning { background: #FEF3C7; color: #92400E; border: 0.5px solid #FDE68A; }

        @media (max-width: 700px) {
            .navbar { padding: 12px 16px; height: auto; flex-wrap: wrap; gap: 10px; }
            .nav-links { display: none; }
            .hero { flex-direction: column; padding: 28px 20px; margin: 12px; }
            .hero-content h1 { font-size: 30px; }
            .hero-visual { max-width: 100%; }
        }
    </style>
</head>
<body>

<nav class="navbar">
    <a class="logo" href="home.php">Pastime<span>s</span></a>
    <div class="nav-links">
        <a href="browse.php">Browse Collection</a>
        <a href="sell.php">Sell Vintage</a>
        <a href="how-it-works.php">How it works</a>
        <a href="about.php">About Us</a>
    </div>
    <div class="nav-buttons">
        <a class="nav-btn nav-btn-login" href="login.php">Log in</a>
        <a class="nav-btn nav-btn-signup" href="register.php">Sign up</a>
    </div>
</nav>

<section class="hero">
    <div class="hero-content">
        <h1>Wear the <em>past.</em><br>Shape the future.</h1>
        <p>Pastimes is the premier destination for authentic vintage clothing. From rare denim to 90s streetwear, give timeless fashion a second life.</p>
        <div class="hero-buttons">
            <a class="btn-primary" href="sell.php">Start selling</a>
            <a class="btn-secondary" href="browse.php">Browse collection</a>
        </div>
    </div>
    <div class="hero-visual">
        <div class="hero-tile"><div class="tile-icon">🧥</div><div class="tile-label">Outerwear</div></div>
        <div class="hero-tile"><div class="tile-icon">👕</div><div class="tile-label">Rare Tees</div></div>
        <div class="hero-tile"><div class="tile-icon">👖</div><div class="tile-label">Denim</div></div>
        <div class="hero-tile"><div class="tile-icon">👗</div><div class="tile-label">Dresses</div></div>
    </div>
</section>

<section class="features">
    <h2>Why Pastimes Vintage?</h2>
    <p class="features-sub">The trusted home for pre-loved fashion curators.</p>
    <div class="features-grid">
        <div class="feature-card">
            <div class="feature-icon">🛡️</div>
            <h3>Authentic Quality</h3>
            <p>Every piece is checked for quality and era-accuracy before shipping.</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon">🌿</div>
            <h3>Circular Fashion</h3>
            <p>Reduce fashion waste by giving high-quality textiles a second life.</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon">💬</div>
            <h3>Curator Network</h3>
            <p>Directly chat with sellers about garment history and exact sizing.</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon">⭐</div>
            <h3>Verified Reviews</h3>
            <p>Buy with confidence through our verified seller rating system.</p>
        </div>
    </div>
</section>

<section class="stats-section">
    <div class="stats-grid">
        <div class="stat-card"><div class="stat-title">Items Sold</div><div class="stat-value">12,480</div></div>
        <div class="stat-card"><div class="stat-title">Fashion Curators</div><div class="stat-value">8,310</div></div>
        <div class="stat-card"><div class="stat-title">Revenue Generated</div><div class="stat-value">R 94K</div></div>
        <div class="stat-card"><div class="stat-title">Seller Rating</div><div class="stat-value">4.9</div></div>
    </div>
</section>

<section class="items-section">
    <h2 class="section-title">Fresh Arrivals</h2>
    <div class="items-grid">
        <div class="item-card">
            <div class="item-image">👕</div>
            <div class="item-details"><h3>Vintage 90s Graphic Tee</h3><p>Size L · Single stitch, perfect fade</p><div class="item-price">R 450</div></div>
        </div>
        <div class="item-card">
            <div class="item-image">🧥</div>
            <div class="item-details"><h3>70s Shearling Jacket</h3><p>Size M · Genuine leather, camel tone</p><div class="item-price">R 1,800</div></div>
        </div>
        <div class="item-card">
            <div class="item-image">👖</div>
            <div class="item-details"><h3>Levi's 501 Custom Cut</h3><p>Size 32 · Light wash, vintage wear</p><div class="item-price">R 950</div></div>
        </div>
        <div class="item-card">
            <div class="item-image">👗</div>
            <div class="item-details"><h3>Floral Silk Wrap Dress</h3><p>Size S · Authentic 80s, hand-dyed</p><div class="item-price">R 720</div></div>
        </div>
    </div>
</section>

<div class="badge-row">
    <span class="status-badge badge-pending">Pending Review</span>
    <span class="status-badge badge-approved">Quality Verified</span>
    <span class="status-badge badge-sold">Found a Home</span>
</div>

<div class="alerts-row">
    <div class="alert alert-success"><span>✓</span> Your garment listing was published successfully.</div>
    <div class="alert alert-warning"><span>!</span> This item requires era-verification before going live.</div>
</div>

<section class="form-section">
    <h2>List a Vintage Piece</h2>
    <form action="process_listing.php" method="POST">
        <div class="form-row"><label>Item Name</label><input type="text" name="item_name" placeholder="e.g. 1992 Colorblock Windbreaker"></div>
        <div class="form-row">
            <label>Category</label>
            <select name="category">
                <option>Outerwear</option>
                <option>Rare Tees & Tops</option>
                <option>Denim & Bottoms</option>
                <option>Dresses & Skirts</option>
                <option>Retro Accessories</option>
            </select>
        </div>
        <div class="form-row"><label>Condition & Sizing</label><textarea name="desc" rows="3" placeholder="Describe the fit, era, and any vintage distressing…"></textarea></div>
        <button type="submit" class="form-btn">List My Piece</button>
    </form>
</section>

<section class="cta-section">
    <h2>Closet full of history?</h2>
    <p>List your first piece in minutes — turn your vintage eye into a side hustle.</p>
    <a class="cta-btn" href="register.php">Open My Shop</a>
</section>

<footer class="footer">
    <div class="footer-grid">
        <div>
            <h4>Pastimes</h4>
            <a href="about.php">Our Mission</a>
            <a href="how-it-works.php">How it works</a>
            <a href="blog.php">Vintage Blog</a>
        </div>
        <div>
            <h4>Sell</h4>
            <a href="sell.php">List an item</a>
            <a href="seller-guide.php">Condition Guide</a>
            <a href="fees.php">Pricing</a>
        </div>
        <div>
            <h4>Shop</h4>
            <a href="browse.php">All Listings</a>
            <a href="categories.php">By Era</a>
            <a href="saved.php">Wishlist</a>
        </div>
        <div>
            <h4>Support</h4>
            <a href="help.php">Help centre</a>
            <a href="contact.php">Contact us</a>
            <a href="safety.php">Authentication</a>
        </div>
    </div>
    <div class="footer-bottom">© 2026 Pastimes Vintage · All rights reserved</div>
</footer>

</body>
</html>