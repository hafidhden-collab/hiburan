<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pemesanan Tiket</title>
  <style>
    * {
      box-sizing: border-box;
      font-family: "Poppins", sans-serif;
    }

    body {
      background: linear-gradient(135deg, #a8edea, #fed6e3);
      margin: 0;
      padding: 0;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
    }

    .container {
      background: white;
      border-radius: 15px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.15);
      padding: 30px;
      width: 90%;
      max-width: 500px;
    }

    h2 {
      text-align: center;
      color: #333;
    }

    label {
      font-weight: 600;
      margin-top: 10px;
      display: block;
    }

    input, select {
      width: 100%;
      padding: 10px;
      margin-top: 5px;
      border: 1px solid #ccc;
      border-radius: 8px;
    }

    button {
      margin-top: 20px;
      width: 100%;
      background: #4c63ff;
      color: white;
      border: none;
      padding: 12px;
      font-size: 16px;
      border-radius: 8px;
      cursor: pointer;
      transition: 0.3s;
    }

    button:hover {
      background: #3949ab;
    }

    .hasil {
      margin-top: 25px;
      background: #f0f3ff;
      padding: 15px;
      border-radius: 10px;
      display: none;
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>Form Pemesanan Tiket</h2>
    <form id="formTiket">
      <label for="nama">Nama Lengkap</label>
      <input type="text" id="nama" required placeholder="Masukkan nama kamu">

      <label for="event">Nama Event</label>
      <input type="text" id="event" readonly>

      <label for="jumlah">Jumlah Tiket</label>
      <input type="number" id="jumlah" min="1" required>

      <label for="metode">Metode Pembayaran</label>
      <select id="metode" required>
        <option value="">-- Pilih --</option>
        <option value="Transfer Bank">Transfer Bank</option>
        <option value="Dana">Dana</option>
        <option value="Gopay">Gopay</option>
        <option value="Tunai">Tunai</option>
      </select>

      <button type="submit">Konfirmasi Pesanan</button>
    </form>

    <div class="hasil" id="hasil"></div>
  </div>


</body>
</html>
