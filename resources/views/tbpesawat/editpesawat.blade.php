<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta http-equiv="X-UA-Compatible" content="ie=edge" />
  <title>Edit Data Pesawat</title>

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

    /* --- Form Card --- */
    form {
      background: var(--card);
      padding: 28px 32px;
      border-radius: var(--radius);
      box-shadow: 0 6px 20px rgba(12, 18, 28, 0.06);
      width: 100%;
      max-width: 480px;
      display: flex;
      flex-direction: column;
      gap: 20px;
    }

    form div {
      display: flex;
      flex-direction: column;
    }

    label {
      margin-bottom: 6px;
      font-weight: 600;
      font-size: 15px;
      color: #1e293b;
    }

    input[type="text"] {
      padding: 10px 12px;
      border: 1px solid #d1d5db;
      border-radius: 8px;
      font-size: 15px;
      outline: none;
      transition: border-color 0.2s, box-shadow 0.2s;
    }

    input[type="text"]:focus {
      border-color: var(--accent);
      box-shadow: 0 0 0 3px rgba(44, 123, 229, 0.2);
    }

    /* --- Buttons --- */
    .btn-primary {
      -webkit-appearance: none;
      appearance: none;
      border: none;
      background: linear-gradient(180deg, var(--accent), var(--accent-700));
      color: #fff;
      padding: 12px 16px;
      border-radius: 8px;
      font-weight: 600;
      font-size: 15px;
      cursor: pointer;
      box-shadow: 0 6px 16px rgba(44, 123, 229, 0.14);
      transition: transform 0.1s ease, box-shadow 0.15s ease, opacity 0.1s ease;
    }

    .btn-primary:hover {
      transform: translateY(-2px);
      box-shadow: 0 10px 22px rgba(44, 123, 229, 0.18);
    }

    .btn-primary:active {
      transform: translateY(0);
      opacity: 0.95;
    }

    .btn-back {
      display: inline-block;
      margin-top: 16px;
      padding: 10px 16px;
      background: #e5e7eb;
      color: #374151;
      border-radius: 8px;
      text-decoration: none;
      font-weight: 600;
      transition: background-color 0.2s, transform 0.1s ease;
      text-align: center;
    }

    .btn-back:hover {
      background: #d1d5db;
      transform: translateY(-2px);
    }

    @media (max-width: 600px) {
      body { padding: 24px 14px; }
      form { padding: 24px 20px; }
      label { font-size: 14px; }
      input, button { font-size: 14px; }
      .btn-back { font-size: 14px; padding: 9px 12px; }
    }
  </style>
</head>
<body>
  <h1>Edit Data Pesawat</h1>

  <form action="{{ route('tbpesawat.update', $tbpesawat->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div>
      <label for="nama">Merk</label>
      <input type="text" id="brand" name="brand" value="{{ $tbpesawat->brand }}" required>
    </div>

    <div>
      <label for="jenis">Jenis</label>
      <input type="text" id="type" name="type" value="{{ $tbpesawat->type }}" required>
    </div>


    <div>
      <label for="stok">Deskripsi</label>
      <input type="text" id="description" name="description" value="{{ $tbpesawat->description }}" required>
    </div>

    <div>
      <label for="stok">Harga</label>
      <input type="text" id="price" name="price" value="{{ $tbpesawat->price }}" required>
    </div>

    <div>
      <label for="stok">Stok</label>
      <input type="text" id="stock" name="stock" value="{{ $tbpesawat->stock }}" required>
    </div>
    <button type="submit" class="btn-primary">Simpan Perubahan</button>
  </form>

  <a href="{{ route('tbpesawat.index') }}" class="btn-back">← Kembali</a>
</body>
</html>
