<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta http-equiv="X-UA-Compatible" content="ie=edge" />
  <title>Input Data Pesawat</title>

  <style>
    :root{
      --bg: #f5f7fb;
      --card: #ffffff;
      --muted: #6b7280;
      --accent: #2c7be5;
      --accent-700: #245fc1;
      --success: #16a34a;
      --danger: #ef4444;
      --radius: 10px;
      --gap: 12px;
    }

    *{box-sizing:border-box}
    body{
      margin:0;
      font-family: Inter, ui-sans-serif, system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
      background: var(--bg);
      color:#0f172a;
      display:flex;
      flex-direction:column;
      align-items:center;
      padding:40px 20px;
    }

    h1{
      margin-bottom:24px;
      color:#0b1320;
      font-weight:600;
    }

    /* --- Form Container --- */
    form{
      background: var(--card);
      padding: 28px 32px;
      border-radius: var(--radius);
      box-shadow: 0 6px 20px rgba(12,18,28,0.06);
      width:100%;
      max-width:480px;
      display:flex;
      flex-direction:column;
      gap:20px;
    }

    form div{
      display:flex;
      flex-direction:column;
    }

    label{
      margin-bottom:6px;
      font-weight:600;
      font-size:15px;
      color:#1e293b;
    }

    input[type="text"]{
      padding:10px 12px;
      border:1px solid #d1d5db;
      border-radius:8px;
      font-size:15px;
      outline:none;
      transition:border-color 0.2s, box-shadow 0.2s;
    }

    input[type="text"]:focus{
      border-color: var(--accent);
      box-shadow: 0 0 0 3px rgba(44,123,229,0.2);
    }

    /* --- Submit Button --- */
    button{
      -webkit-appearance:none;
      appearance:none;
      border:none;
      background: linear-gradient(180deg, var(--accent), var(--accent-700));
      color:#fff;
      padding:12px 16px;
      border-radius:8px;
      font-weight:600;
      font-size:15px;
      cursor:pointer;
      box-shadow:0 6px 16px rgba(44,123,229,0.14);
      transition:transform .1s ease, box-shadow .15s ease;
    }

    button:hover{
      transform: translateY(-2px);
      box-shadow:0 10px 22px rgba(44,123,229,0.18);
    }

    button:active{
      transform:translateY(0);
      opacity:.95;
    }

    /* --- Responsive --- */
    @media (max-width:600px){
      body{ padding:24px 14px; }
      form{ padding:24px 20px; }
      label{ font-size:14px; }
      input, button{ font-size:14px; }
    }
  </style>
</head>
<body>
  <h1>Input Data Pesawat</h1>

  <form action="{{ route('tbpesawat.store') }}" method="POST">
    @csrf
    <div>
      <label for="image">Merk</label>
      <input type="text" id="brand" name="brand" placeholder="Merk..." required>
    </div>

    <div>
      <label for="title">Jenis</label>
      <input type="text" id="type" name="type" placeholder="Masukkan jenis..." required>
    </div>

    <div>
      <label for="description">Deskripsi</label>
      <input type="text" id="description" name="description" placeholder="Masukkan deskripsi..." required>
    </div>
    <div>
      <label for="price">Harga</label>
      <input type="text" id="price" name="price" placeholder="Masukkan harga..." required>
    </div>
    <div>
      <label for="stock">Stok</label>
      <input type="text" id="stock" name="stock" placeholder="Masukkan stok..." required>
    </div>

    <button type="submit">Simpan</button>
  </form>
</body>
</html>
