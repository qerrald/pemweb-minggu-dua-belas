<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pegawai</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #f4f6f8;
            font-family: Arial, sans-serif;
            color: #333;
        }

        .navbar {
            background: #212529;
            color: white;
            padding: 18px 8%;
        }

        .container {
            max-width: 550px;
            margin: 45px auto;
            padding: 0 20px;
        }

        .card {
            background: white;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 28px;
            box-shadow: 0 2px 6px #0000000d;
        }

        h2 {
            margin-top: 0;
            margin-bottom: 25px;
            font-size: 21px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
        }

        input, select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ced4da;
            border-radius: 5px;
            margin-bottom: 18px;
            background: white;
        }

        .error {
            color: #dc3545;
            font-size: 13px;
            margin-top: -12px;
            margin-bottom: 15px;
        }

        .actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }

        .btn {
            padding: 10px 16px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
        }

        .cancel {
            background: #6c757d;
            color: white;
        }

        .submit {
            background: #0d6efd;
            color: white;
        }
    </style>
</head>

<body>

<header class="navbar">
    PT. Rangga
</header>

<main class="container">

    <section class="card">

        <h2>Tambah Pegawai Baru</h2>

        <form action="{{ route('pegawai.store') }}" method="POST">
            @csrf

            <label>Nama Lengkap</label>
            <input
                type="text"
                name="nama"
                value="{{ old('nama') }}"
                placeholder="Contoh: Budi Santoso"
                required
            >

            @error('nama')
                <p class="error">{{ $message }}</p>
            @enderror

            <label>Posisi / Jabatan</label>
            <select name="posisi" required>
                <option value="">Pilih Posisi</option>

                <option value="Project Manager"
                    {{ old('posisi') == 'Project Manager' ? 'selected' : '' }}>
                    Project Manager
                </option>

                <option value="Web Developer"
                    {{ old('posisi') == 'Web Developer' ? 'selected' : '' }}>
                    Web Developer
                </option>

                <option value="UI/UX Designer"
                    {{ old('posisi') == 'UI/UX Designer' ? 'selected' : '' }}>
                    UI/UX Designer
                </option>

                <option value="Network Engineer"
                    {{ old('posisi') == 'Network Engineer' ? 'selected' : '' }}>
                    Network Engineer
                </option>

                <option value="Staff Administrasi"
                    {{ old('posisi') == 'Staff Administrasi' ? 'selected' : '' }}>
                    Staff Administrasi
                </option>
            </select>

            @error('posisi')
                <p class="error">{{ $message }}</p>
            @enderror

            <label>Gaji (IDR)</label>
            <input
                type="number"
                name="gaji"
                value="{{ old('gaji') }}"
                placeholder="Contoh: 5000000"
                min="0"
                step="1"
                required
            >

            @error('gaji')
                <p class="error">{{ $message }}</p>
            @enderror

            <div class="actions">
                <a href="{{ route('pegawai.index') }}"
                   class="btn cancel">
                    Batal
                </a>

                <button type="submit" class="btn submit">
                    Simpan Data
                </button>
            </div>

        </form>

    </section>

</main>

</body>
</html>
