<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Zianah Nafisah - Burger House</title>
  <link rel="stylesheet" href="css/style.css">
  <style>
    /* ====== Tema Burger Zianah Nafisah ====== */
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
      padding: 50px 20px;
    }
    header h1 {
      font-size: 2.8em;
      margin: 0;
      letter-spacing: 2px;
      text-transform: uppercase;
    }
    header p {
      font-size: 1.1em;
      margin-top: 8px;
      font-style: italic;
    }

    article {
      padding: 40px 50px;
      line-height: 1.8;
    }

    article h2 {
      color: #ff4e00;
      border-left: 5px solid #ff9f00;
      padding-left: 10px;
      margin-top: 25px;
    }

    .burger-image {
      text-align: center;
      margin: 20px 0;
    }
    .burger-image img {
      width: 250px;
      border-radius: 15px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.2);
      transition: 0.3s;
    }
    .burger-image img:hover {
      transform: scale(1.05);
    }

    .highlight {
      background: #fff3e0;
      border-left: 4px solid #ff9f00;
      padding: 15px;
      border-radius: 8px;
      margin: 20px 0;
    }

    .team {
      display: flex;
      justify-content: center;
      margin-top: 25px;
    }

    .member {
      background: #ffe9cc;
      border-radius: 10px;
      text-align: center;
      padding: 25px;
      width: 300px;
      transition: 0.3s;
    }

    .member:hover {
      background: #ffd699;
      transform: translateY(-5px);
    }

    .member img {
      width: 120px;
      height: 120px;
      border-radius: 50%;
      object-fit: cover;
      margin-bottom: 10px;
    }

    a.back {
      display: inline-block;
      margin-top: 25px;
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
      <h1>Zianah Nafisah</h1>
      <p>Burger House • Fresh | Juicy | Homemade</p>
    </header>

    <article>
      <div class="burger-image">
        <img src="assets/image/burger2.jpg" alt="Burger Spesial Zianah Nafisah">
      </div>

      <div class="highlight">
        <strong>Zianah Nafisah Burger House</strong> adalah tempat terbaik untuk menikmati burger lezat
        dengan cita rasa khas rumahan dan bahan segar pilihan setiap hari.
      </div>

      <h2>Tentang Kami</h2>
      <p>
        Berawal dari kecintaan Zianah terhadap dunia kuliner dan kreativitas dalam mengolah cita rasa,
        lahirlah “Zianah Nafisah Burger House”.  
        Di sini, setiap burger dibuat dengan sepenuh hati — dari bahan segar, daging pilihan, hingga saus rahasia racikan sendiri.
      </p>

      <h2>Menu Unggulan</h2>
      <ul>
        <li><strong>Classic Beef Burger</strong> — daging sapi panggang juicy dengan saus spesial.</li>
        <li><strong>Cheese Overload Burger</strong> — penuh lelehan keju yang menggoda selera.</li>
        <li><strong>Spicy Chicken Burger</strong> — ayam krispi pedas dengan rasa khas Zianah.</li>
      </ul>

      <h2>Visi & Misi</h2>
      <p><strong>Visi:</strong> Menjadi ikon burger lokal yang dikenal karena cita rasa dan kualitas terbaik.</p>
      <p><strong>Misi:</strong></p>
      <ul>
        <li>Menggunakan bahan segar dan berkualitas tinggi setiap hari.</li>
        <li>Menciptakan cita rasa yang memadukan selera lokal dengan inovasi modern.</li>
        <li>Memberikan pelayanan cepat, ramah, dan penuh kehangatan.</li>
      </ul>

      <h2>Founder</h2>
      <div class="team">
        <div class="member">
          <img src="assets/image/burger1.jpg" alt="Zianah Nafisah">
          <h3>Zianah Nafisah</h3>
          <p>Founder & Chef</p>
          <p>"Setiap burger punya cerita — dan setiap cerita dimulai dari dapur."</p>
        </div>
      </div>

      <a href="index.php" class="back">← Kembali ke Beranda</a>
    </article>

    <footer>
      🍔 Zianah Nafisah Burger House © 2025 • Cita Rasa Juara di Setiap Gigitan 🍔
    </footer>
  </div>
</body>
</html>
