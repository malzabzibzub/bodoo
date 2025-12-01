<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Daftar Pesawat</title>

  <style>
    /* --- Base / page --- */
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

    *{box-sizing: border-box}
    body{
      margin:0;
      font-family: Inter, ui-sans-serif, system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
      background: var(--bg);
      color: #0f172a;
      padding: 32px;
      -webkit-font-smoothing:antialiased;
      -moz-osx-font-smoothing:grayscale;
    }

    h1{
      margin:0 0 18px 0;
      font-size: 26px;
      font-weight: 600;
      color: #0b1320;
    }

    /* --- Add link --- */
    .add-link{
      display:inline-block;
      margin: 0 0 18px 0;
      padding: 10px 14px;
      background: linear-gradient(180deg, var(--accent), var(--accent-700));
      color: #fff;
      border-radius: 8px;
      text-decoration: none;
      font-weight: 600;
      box-shadow: 0 6px 18px rgba(44,123,229,0.12);
      transition: transform .12s ease, box-shadow .12s ease, opacity .12s ease;
    }
    .add-link:hover{ transform: translateY(-2px); box-shadow:0 10px 22px rgba(44,123,229,0.14); }
    .add-link:active{ transform: translateY(0); opacity:.95; }
    .add-link:focus{ outline: 3px solid rgba(44,123,229,0.16); outline-offset: 2px; }

    /* --- Table card --- */
    .table-card{
      width: 100%;
      max-width: 980px;
      background: var(--card);
      border-radius: var(--radius);
      padding: 8px;
      box-shadow: 0 6px 20px rgba(12,18,28,0.06);
      overflow-x: auto;
    }

    table{
      width: 100%;
      border-collapse: collapse;
      min-width: 640px; /* so it can horizontally scroll on small screens */
    }

    thead th{
      text-align: left;
      font-size: 13px;
      letter-spacing: .6px;
      text-transform: uppercase;
      padding: 14px 16px;
      background: linear-gradient(90deg, rgba(44,123,229,0.95), rgba(36,95,193,0.95));
      color: #fff;
      font-weight: 700;
      position: sticky;
      top: 0;
      z-index: 2;
    }

    tbody td{
      padding: 12px 16px;
      border-bottom: 1px solid #eef2f6;
      vertical-align: middle;
      font-size: 15px;
      color: #0f172a;
    }

    tbody tr:nth-child(even){ background: #fbfdff; }
    tbody tr:hover{ background: #f0f7ff; }

    /* --- Action links styled as buttons --- */
    .actions {
      display: flex;
      gap: var(--gap);
      align-items: center;
      flex-wrap: wrap;
    }

    /* generic button look */
    .btn {
      -webkit-appearance: none;
      appearance: none;
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 8px 10px;
      border-radius: 8px;
      font-weight: 600;
      font-size: 13px;
      border: 1px solid transparent;
      text-decoration: none;
      cursor: pointer;
      transition: transform .08s ease, box-shadow .12s ease, opacity .12s ease;
    }
    .btn:active{ transform: translateY(0); }
    .btn:focus{ outline: 3px solid rgba(59,130,246,0.16); outline-offset: 2px; }

    /* specific colours */
    .btn-detail{
      background: white;
      color: var(--success);
      border-color: rgba(22,163,74,0.12);
      box-shadow: 0 6px 14px rgba(16,185,129,0.04);
    }
    .btn-detail:hover{ transform: translateY(-2px); box-shadow: 0 10px 20px rgba(16,185,129,0.06); }

    .btn-edit{
      background: white;
      color: var(--accent-700);
      border-color: rgba(44,123,229,0.12);
      box-shadow: 0 6px 14px rgba(44,123,229,0.04);
    }
    .btn-edit:hover{ transform: translateY(-2px); box-shadow: 0 10px 20px rgba(44,123,229,0.06); }

    .btn-delete{
      background: linear-gradient(180deg, #ff6b6b, var(--danger));
      color: #fff;
      border-color: rgba(239,68,68,0.12);
      box-shadow: 0 6px 16px rgba(239,68,68,0.12);
    }
    .btn-delete:hover{ transform: translateY(-2px); box-shadow: 0 10px 22px rgba(239,68,68,0.14); }

    /* Make <a> look like .btn when inside action area */
    .actions a { display:inline-block; }
    .actions form { display:inline-block; margin:0; }

    /* Small screens styling */
    @media (max-width: 720px){
      body{ padding: 18px; }
      h1{ font-size: 20px; margin-bottom: 12px; }
      .add-link{ padding: 9px 12px; font-size: 14px; }
      thead th{ font-size: 12px; padding:10px 12px; }
      tbody td{ padding:10px 12px; font-size: 14px; }
      .actions { gap: 8px; }
      .btn { padding: 7px 8px; font-size: 13px; border-radius: 7px; }
    }
  </style>
</head>
<body>
  <h1>Daftar Pesawat</h1>

  <!-- Add link -->
  <a class="add-link" href="{{ route('tbpesawat.create') }}">+ Tambah Data Pesawat</a>

  <!-- Table card wrapper -->
  <div class="table-card" role="region" aria-label="Daftar Pesawat">
    <table>
      <thead>
        <tr>
          <th>Merk</th>
          <th>Judul</th>
          <th>Deskripsi</th>
          <th>Harga</th>
          <th>Stock</th>
          <th>Action</th>
        </tr>
      </thead>

      <tbody>
        @csrf
        @foreach ( $tbpesawat as $listpesawat)
        <tr>
          <td>{{ $listpesawat->brand }}</td>
          <td>{{ $listpesawat->type }}</td>
          <td>{{ $listpesawat->description }}</td>
          <td>{{ $listpesawat->price }}</td>
          <td>{{ $listpesawat->stock }}</td>
          <td>
            <div class="actions" aria-label="Tindakan">
              <a class="btn btn-detail" href="{{ route('tbpesawat.show', $listpesawat->id) }}">Detail</a>

              <a class="btn btn-edit" href="{{ route('tbpesawat.edit', $listpesawat->id) }}">Edit</a>

              <form action="{{ route('tbpesawat.destroy', $listpesawat->id) }}" method="POST" onsubmit="return confirm('Apakah kamu yakin ingin menghapus data ini?');" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-delete">Hapus</button>
              </form>
            </div>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>

</body>
</html>
