<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Pegawai</title>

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
            max-width: 1050px;
            margin: 45px auto;
            padding: 0 20px;
        }

        .alert {
            padding: 14px;
            margin-bottom: 20px;
            background: #d1e7dd;
            color: #0f5132;
            border-radius: 6px;
        }

        .card {
            background: white;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 22px;
            box-shadow: 0 2px 6px #0000000d;
        }

        .heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        h2 {
            margin: 0;
            font-size: 21px;
        }

        .btn {
            display: inline-block;
            padding: 10px 16px;
            background: #0d6efd;
            color: white;
            text-decoration: none;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background: #212529;
            color: white;
        }

        .empty {
            text-align: center;
            background: #f1f1f1;
            color: #666;
        }
    </style>
</head>

<body>

<header class="navbar">
    PT. Rangga
</header>

<main class="container">

    @if (session('status'))
        <div class="alert">
            {{ session('status') }}
        </div>
    @endif

    <section class="card">

        <div class="heading">
            <h2>Daftar Pegawai</h2>

            <a href="{{ route('pegawai.createView') }}" class="btn">
                Tambah
            </a>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama</th>
                        <th>Posisi</th>
                        <th>Gaji</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($employees as $employee)
                        <tr>
                            <td>{{ $employee->id }}</td>
                            <td>{{ $employee->nama }}</td>
                            <td>{{ $employee->posisi }}</td>
                            <td>
                                Rp {{ number_format($employee->gaji, 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="empty">
                                No data available.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </section>

</main>

</body>
</html>
