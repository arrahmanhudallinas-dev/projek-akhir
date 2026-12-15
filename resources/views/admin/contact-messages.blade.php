
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesan Masuk - CekDulu Admin</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f5f7f6;
            color: #222;
        }

        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            padding: 18px 5%;
            background: white;
            border-bottom: 2px solid #111;
        }

        .logo {
            font-size: 23px;
            font-weight: 800;
        }

        .logo span {
            color: #75dca8;
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .nav-link, .logout {
            display: inline-block;
            padding: 10px 15px;
            border: 2px solid #111;
            border-radius: 10px;
            color: #111;
            background: #83efbd;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
        }

        .container {
            width: 90%;
            max-width: 1150px;
            margin: 38px auto 55px;
        }

        .page-heading {
            margin-bottom: 25px;
        }

        .page-heading h1 {
            margin-bottom: 8px;
            font-size: clamp(24px, 4vw, 30px);
        }

        .page-heading p {
            color: #66716b;
            line-height: 1.6;
        }

        .section {
            margin-top: 25px;
            padding: 25px;
            border: 2px solid #111;
            border-radius: 17px;
            background: white;
        }

        .section-heading {
            margin-bottom: 20px;
        }

        .section-heading h2 {
            margin-bottom: 6px;
            font-size: 21px;
        }

        .section-heading p {
            color: #66716b;
            font-size: 13px;
            line-height: 1.6;
        }

        .table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 850px;
            border-collapse: collapse;
        }

        th, td {
            padding: 14px 12px;
            border-bottom: 1px solid #e4eae6;
            text-align: left;
            vertical-align: top;
            font-size: 13px;
        }

        th {
            color: #405047;
            background: #effaf3;
            font-size: 12px;
            white-space: nowrap;
        }

        tbody tr:hover {
            background: #f8fcf9;
        }

        .sender-name {
            font-weight: 800;
            margin-bottom: 5px;
        }

        .sender-email {
            color: #77827b;
            font-size: 12px;
            overflow-wrap: anywhere;
        }

        .message-content {
            min-width: 230px;
            max-width: 430px;
            line-height: 1.7;
            overflow-wrap: anywhere;
            white-space: pre-wrap;
        }

        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 800;
            white-space: nowrap;
        }

        .status-unread {
            background: #fff1c7;
            color: #8a5a00;
        }

        .status-read {
            background: #d1fae5;
            color: #065f46;
        }

        .empty-state {
            padding: 35px 15px;
            color: #68756d;
            text-align: center;
            line-height: 1.7;
        }

        .pagination {
            margin-top: 20px;
        }

        .pagination nav {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
        }

        .pagination a, .pagination span {
            color: #246b48;
        }
        .read-button {
            padding: 8px 10px;
            border: 2px solid #111;
            border-radius: 8px;
            background: #83efbd;
            color: #17251e;
            font-size: 11px;
            font-weight: bold;
            cursor: pointer;
        }

        .read-button:hover {
            background: #69cfa1;
        }

        @media (max-width: 560px) {
            .navbar {
                padding: 15px 4%;
            }

            .logo {
                font-size: 19px;
            }

            .nav-link, .logout {
                padding: 9px 10px;
                font-size: 11px;
            }

            .container {
                width: 92%;
                margin-top: 27px;
            }

            .section {
                padding: 17px 13px;
            }
        }
    </style>
</head>

<body>

<header class="navbar">
    <div class="logo">Cek<span>Dulu</span> Admin</div>

    <div class="nav-actions">
        <a href="{{ route('admin.dashboard') }}" class="nav-link">
            Dashboard
        </a>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="logout">Keluar</button>
        </form>
    </div>
</header>

<main class="container">

    <section class="page-heading">
        <h1>Pesan Masuk</h1>
        <p>
            Lihat pesan, pertanyaan, kritik, dan saran yang dikirim
            pengunjung melalui formulir Kontak CekDulu.
        </p>
    </section>

    <section class="section">

        <div class="section-heading">
            <h2>Daftar Pesan Pengunjung</h2>
            <p>
                Total pesan tersimpan: {{ $messages->total() }} pesan.
            </p>
        </div>

        @if ($messages->isNotEmpty())

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Pengirim</th>
                            <th>Isi Pesan</th>
                            <th>Tanggal Dikirim</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($messages as $message)
                            <tr>
                                <td>
                                    {{ $messages->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    <div class="sender-name">
                                        {{ $message->name }}
                                    </div>

                                    <div class="sender-email">
                                        {{ $message->email }}
                                    </div>
                                </td>

                                <td>
                                    <div class="message-content">
                                        {{ $message->message }}
                                    </div>
                                </td>

                                <td>
                                    {{ $message->created_at->format('d/m/Y H:i') }}
                                </td>

                                <td>
                                    @if ($message->is_read)
                                        <span class="status status-read">
                                            Sudah Dibaca
                                        </span>
                                    @else
                                        <span class="status status-unread">
                                            Belum Dibaca
                                        </span>

                                        <form
                                            action="{{ route('admin.contact-messages.read', $message->id) }}"
                                            method="POST"
                                            style="margin-top: 10px;"
                                        >
                                            @csrf
                                            @method('PATCH')

                                            <button type="submit" class="read-button">
                                                Tandai Sudah Dibaca
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="pagination">
                {{ $messages->links() }}
            </div>

        @else

            <div class="empty-state">
                <h3>Belum Ada Pesan</h3>
                <p>
                    Pesan dari pengunjung akan muncul di sini
                    setelah mereka mengirim formulir Kontak.
                </p>
            </div>

        @endif

    </section>

</main>

</body>
</html>
