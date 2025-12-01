<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta http-equiv="X-UA-Compatible" content="ie=edge" />
  <title>Detail Pesawat</title>

  <style>
    :root {
      --bg: #f5f7fb;
      --card: #ffffff;
      --accent: #2c7be5;
      --accent-700: #245fc1;
      --radius: 10px;
      --muted: #6b7280;
    }

    * { box-sizing: border-box; }

    body {
      margin: 0;
      font-family: Inter, ui-sans-serif, system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
      background: var(--bg);
      color: #0f172a;
      display: flex;
      flex-direction: column;
      align-items: center;
      padding: 40px 20px;
    }

    h1 {
      margin-bottom: 24px;
      color: #0b1320;
      font-weight: 600;
    }

    /* --- Card Container --- */
    .card {
      background: var(--card);
      padding: 32px;
      border-radius: var(--radius);
      box-shadow: 0 6px 20px rgba(12, 18, 28, 0.06);
      width: 100%;
      max-width: 480px;
      display: flex;
      flex-direction: column;
      gap: 16px;
    }

    .detail-item {
      display: flex;
      flex-direction: column;
      gap: 4px;
    }

    .label {
      font-size: 14px;
      color: var(--muted);
      font-weight: 500;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }

    .value {
      font-size: 18px;
      font-weight: 600;
      color: #1e293b;
    }

    /* --- Back Button --- */
    .back-btn {
      display: inline-block;
      margin-top: 24px;
      padding: 10px 16px;
      background: linear-gradient(180deg, var(--accent), var(--accent-700));
      color: #fff;
      border-radius: 8px;
      text-decoration: none;
      font-weight: 600;
      box-shadow: 0 6px 16px rgba(44, 123, 229, 0.14);
      transition: transform 0.1s ease, box-shadow 0.15s ease, opacity 0.1s ease;
    }

    .back-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 10px 22px rgba(44, 123, 229, 0.18);
    }

    .back-btn:active {
      transform: translateY(0);
      opacity: 0.95;
    }

    @media (max-width: 600px) {
      body { padding: 24px 14px; }
      .card { padding: 24px 20px; }
      .value { font-size: 16px; }
      .back-btn { font-size: 14px; padding: 9px 12px; }
    }
  </style>
</head>
<body>
  <h1>Detail Obat</h1>

  <div class="card">
    <div class="detail-item">
      <span class="label">Merk</span>
      <span class="value">{{ $tbpesawat->brand }}</span>
    </div>

    <div class="detail-item">
      <span class="label">Jenis</span>
      <span class="value">{{ $tbpesawat->type }}</span>
    </div>

    <div class="detail-item">
      <span class="label">Deskripsi</span>
      <span class="value">{{ $tbpesawat->description }}</span>
    </div>

     <div class="detail-item">
      <span class="label">Harga</span>
      <span class="value">{{ $tbpesawat->price }}</span>
    </div>
    <div class="detail-item">
      <span class="label">Stok</span>
      <span class="value">{{ $tbpesawat->stock }}</span>
  </div>

  <a href="{{ route('tbpesawat.index') }}" class="back-btn">← Kembali</a>
</body>
</html>
