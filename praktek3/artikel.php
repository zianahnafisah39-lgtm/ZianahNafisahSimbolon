<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Artikel - Zianah Nafisah Burger House</title>
  <link rel="stylesheet" href="css/style.css">
  <style>
    /* ===== Tema Burger - Halaman Artikel ===== */
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #fff8f0;
      color: #4b2e05;
      margin: 0;
      padding: 0;
    }

    #wrapper {
      max-width: 1000px;
      margin: 40px auto;
      background: #fff;
      border-radius: 15px;
      box-shadow: 0 0 15px rgba(0,0,0,0.1);
      overflow: hidden;
    }

    header {
      background: linear-gradient(135deg, #ff9f00, #ff4e00);
      color: #fff;
      text-align: center;
      padding: 40px 20px;
    }

    header h1 {
      font-size: 2.3em;
      margin: 0;
      text-transform: uppercase;
      letter-spacing: 1px;
    }

    article {
      padding: 40px 50px;
    }

    article p {
      font-size: 1em;
      line-height: 1.7;
    }

    .article-list {
      margin-top: 30px;
      display: flex;
      flex-direction: column;
      gap: 25px;
    }

    .card {
      background: #fff3e0;
      border-left: 5px solid #ff9f00;
      border-radius: 10px;
      padding: 20px;
      transition: 0.3s;
    }

    .card:hover {
      background: #ffe0b2;
      transform: translateY(-5px);
    }

    .card h3 {
      margin-top: 0;
      color: #ff4e00;
    }

    .card p {
      margin-bottom: 10px;
    }

    .card a {
      text-decoration: none;
      color: #fff;
      background: #ff4e00;
      padding: 8px 14px;
      border-radius: 5px;
      font-size: 0.9em;
      transition: 0.3s;
    }

    .card a:hover {
      background: #cc3c00;
    }

    a.back {
      display: inline-block;
      margin-top: 30px;
      background: #ff4e00;
      color: #fff;
      padding: 10px 20px;
      border-radius: 6px;
      text-decoration: none;
      transition: 0.3s;
    }

    a.back:hover {
      background: #cc3c00;
    }

    footer {
      background: #4b2e05;
      color: #fff;
      text-align: center;
      padding: 20px;
      font-size: 0.9em;
    }
  </style>
</head>
<body>
  <div id="wrapper">
    <header>
      <h1>Daftar Artikel</h1>
      <p>Kumpulan kisah, inspirasi, dan tips dari dapur Burger Zianah Nafisah 🍔</p>
    </header>

    <article>
      <p>Selamat datang di halaman artikel kami!  
      Di sini kamu bisa membaca berbagai tulisan menarik seputar kuliner, inspirasi bisnis, dan cerita di balik dapur “Zianah Nafisah Burger House”.</p>

      <div class="article-list">
        <div class="card">
          <h3>1. Rahasia Rasa Juicy Burger yang Bikin Nagih</h3>
          <p>Pelajari bagaimana pemilihan bahan segar dan teknik memanggang yang tepat bisa membuat burger menjadi sempurna setiap kali disajikan.</p>
          <a href="#">Baca Selengkapnya</a>
        </div>

        <div class="card">
          <h3>2. Tips Membuat Saus Burger Homemade</h3>
          <p>Dengan bahan sederhana di dapur, kamu bisa membuat saus istimewa seperti di restoran! Yuk, simak resep dan caranya di sini.</p>
          <a href="#">Baca Selengkapnya</a>
        </div>

        <div class="card">
          <h3>3. Kisah di Balik Lahirnya Burger Zianah Nafisah</h3>
          <p>Cerita inspiratif dari Zianah Nafisah yang memulai usahanya dari rumah kecil hingga dikenal dengan cita rasa uniknya.</p>
          <a href="#">Baca Selengkapnya</a>
        </div>
      </div>

      <a href="index.php" class="back">← Kembali ke Beranda</a>
    </article>

    <footer>
      🍔 Zianah Nafisah Burger House © 2025 • Setiap Gigitan, Cerita Baru! 🍔
    </footer>
  </div>
</body>
</html>
