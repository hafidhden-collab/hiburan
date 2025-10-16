<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Event Hiburan Terbaru</title>
  <style>
    * {
      box-sizing: border-box;
      font-family: "Poppins", sans-serif;
    }

    body {
      background: #f6f7fb;
      margin: 0;
      padding: 0;
    }

    header {
      background: #4c63ff;
      color: white;
      text-align: center;
      padding: 20px;
      font-size: 24px;
      font-weight: 600;
    }

    .container {
      max-width: 1200px;
      margin: 40px auto;
      padding: 0 20px;
    }

    h2 {
      margin-bottom: 20px;
      color: #333;
    }

    .card-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 25px;
    }

    .card {
      background: white;
      border-radius: 15px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      overflow: hidden;
      transition: transform 0.3s ease;
    }

    .card:hover {
      transform: translateY(-5px);
    }

    .card img {
      width: 100%;
      height: 300px;
      object-fit: cover;
    }

    .card-content {
      padding: 15px;
    }

    .card-content h3 {
      margin: 0;
      font-size: 18px;
      color: #333;
    }

    .info {
      font-size: 14px;
      color: #666;
      margin: 5px 0;
    }

    .harga {
      font-weight: 600;
      color: #ff4e50;
    }

    .status {
      color: green;
      font-weight: 600;
      font-size: 14px;
    }

    .status.tidak {
      color: red;
    }

    .btn {
      display: block;
      background: #4c63ff;
      color: white;
      text-align: center;
      padding: 10px;
      border-radius: 8px;
      text-decoration: none;
      margin-top: 10px;
      transition: 0.3s;
    }

    .btn:hover {
      background: #3949ab;
    }
  </style>
</head>
<body>
  <header>🎟️ Event Hiburan Terbaru</header>

  <div class="container">
    <h2>Event Terbaru</h2>
    <div class="card-grid">
      <!-- Event 1 -->
      <div class="card">
        <img src="https://i.ibb.co/3vKP6Lf/event1.jpg" alt="Carnival 13">
        <div class="card-content">
          <div class="info">📍 Jakarta Timur | 🗓️ 15 Nov 2025</div>
          <h3>Carnival 13</h3>
          <p class="harga">Mulai dari Rp. 95.000</p>
          <p class="status">Tiket Tersedia</p>
          <a href="pemesanan.php" class="btn">Pesan </a>
        </div>
      </div>

      <!-- Event 2 -->
      <div class="card">
        <img src="https://i.ibb.co/fvn6jzJ/event2.jpg" alt="Silver Sober">
        <div class="card-content">
          <div class="info">📍 Jakarta Selatan | 🗓️ 29 Nov 2025</div>
          <h3>Silver Sober</h3>
          <p class="harga">Mulai dari Rp. 199.000</p>
          <p class="status">Tiket Tersedia</p>
          <a href="pemesanan.php" class="btn">Pesan </a>
        </div>
      </div>

      <!-- Event 3 -->
      <div class="card">
        <img src="" alt="Sigma Festival 2025">
        <div class="card-content">
          <div class="info">📍 Bogor | 🗓️ 25 Okt 2025</div>
          <h3>Sigma Festival 2025</h3>
          <p class="harga">Mulai dari Rp. 120.000</p>
          <p class="status">Tiket Tersedia</p>
          <a href="pemesanan.php" class="btn">Pesan Tiket</a>
        </div>
      </div>

      <!-- Event 4 -->
      <div class="card">
        <img src="" alt="Ar Rohmah Fun Run">
        <div class="card-content">
          <div class="info">📍 Klaten | 🗓️ 01 Nov 2025</div>
          <h3>Ar Rohmah Fun Run</h3>
          <p class="harga">Mulai dari Rp. 150.000</p>
          <p class="status tidak">Tiket Tidak Tersedia</p>
          <a href="#" class="btn" style="background:#ccc; cursor:not-allowed;">Tiket Habis</a>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
