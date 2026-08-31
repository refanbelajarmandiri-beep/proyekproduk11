
<?php
session_start();
require 'koneksi.php';

// Mencegah akses jika belum login
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header("Location: login.php");
    exit;
}

// Mencegah cache browser agar tidak bisa di-back setelah logout
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");


// ============================
// CREATE DATA
// ============================

if (isset($_POST['tambah'])) {

    $nama = mysqli_real_escape_string(
        $conn,
        $_POST['nama_barang']
    );

    $stok = (int)$_POST['stok'];

    $harga = (int)$_POST['harga'];

    $query = "
        INSERT INTO barang
        (nama_barang, stok, harga)
        VALUES
        ('$nama', '$stok', '$harga')
    ";

    mysqli_query($conn, $query);

    header("Location: index.php");

    exit;
}


// ============================
// READ DATA
// ============================

$barang = mysqli_query(
    $conn,
    "SELECT * FROM barang ORDER BY id DESC"
);

?>

<!DOCTYPE html>

<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Blue Inventory</title>


    <style>

        /* ==================================
           RESET
        ================================== */

        * {
            box-sizing: border-box;
        }


        body {

            margin: 0;

            font-family:
                "Segoe UI",
                Arial,
                sans-serif;

            color: #173b56;

            background:
                linear-gradient(
                    135deg,
                    #eaf8ff,
                    #ffffff
                );

            min-height: 100vh;
        }


        /* ==================================
           LAYOUT
        ================================== */

        .layout {

            display: flex;

            min-height: 100vh;
        }


        /* ==================================
           SIDEBAR
        ================================== */

        .sidebar {

            width: 245px;

            padding: 28px 18px;

            background:
                linear-gradient(
                    180deg,
                    #087ff5,
                    #0064d9
                );

            color: white;

            box-shadow:
                8px 0 30px
                rgba(0,100,220,0.15);

            position: fixed;

            left: 0;
            top: 0;
            bottom: 0;

            z-index: 10;
        }


        .brand {

            display: flex;

            align-items: center;

            gap: 12px;

            padding:
                0 10px 28px;

            border-bottom:
                1px solid
                rgba(255,255,255,0.2);
        }


        .brand-icon {

            width: 45px;
            height: 45px;

            border-radius: 13px;

            display: flex;

            align-items: center;

            justify-content: center;

            background:
                rgba(255,255,255,0.18);

            border:
                1px solid
                rgba(255,255,255,0.3);

            font-size: 20px;

            font-weight: bold;
        }


        .brand-text {

            font-size: 18px;

            font-weight: 800;

            letter-spacing: 0.3px;
        }


        .brand-sub {

            display: block;

            margin-top: 3px;

            font-size: 11px;

            opacity: 0.75;

            font-weight: normal;
        }


        /* ==================================
           SIDEBAR MENU
        ================================== */

        .menu-title {

            margin:
                28px 10px 10px;

            font-size: 11px;

            text-transform:
                uppercase;

            letter-spacing: 1.2px;

            opacity: 0.65;
        }


        .menu-item {

            display: flex;

            align-items: center;

            gap: 12px;

            padding:
                12px 13px;

            margin-bottom: 6px;

            border-radius: 10px;

            color: white;

            text-decoration: none;

            font-size: 14px;

            transition:
                0.2s;
        }


        .menu-item:hover {

            background:
                rgba(255,255,255,0.14);

            transform:
                translateX(3px);
        }


        .menu-item.active {

            background:
                rgba(255,255,255,0.18);

            box-shadow:
                inset 3px 0 white;
        }


        .menu-icon {

            width: 22px;

            text-align: center;

            font-weight: bold;
        }


        /* ==================================
           LOGOUT
        ================================== */

        .logout {

            position: absolute;

            left: 18px;
            right: 18px;

            bottom: 25px;

            display: flex;

            justify-content: center;

            align-items: center;

            padding: 11px;

            border-radius: 10px;

            color: white;

            text-decoration: none;

            background:
                rgb(239, 73, 73);

            border:
                1px solid
                rgba(255,255,255,0.2);

            font-size: 13px;

            font-weight: bold;

            transition:
                0.2s;
        }


        .logout:hover {

            background:
                rgb(240, 45, 45);
        }


        /* ==================================
           MAIN
        ================================== */

        .main {

            margin-left: 245px;

            width:
                calc(100% - 245px);

            padding: 30px;

            min-height: 100vh;
        }


        /* ==================================
           TOP BAR
        ================================== */

        .topbar {

            display: flex;

            justify-content:
                space-between;

            align-items: center;

            margin-bottom: 28px;
        }


        .page-title h1 {

            margin: 0;

            font-size: 27px;

            color: #123f60;
        }


        .page-title p {

            margin:
                6px 0 0;

            color: #7a9caf;

            font-size: 13px;
        }


        .profile {

            display: flex;

            align-items: center;

            gap: 11px;

            background: white;

            padding:
                8px 13px 8px 8px;

            border-radius: 14px;

            box-shadow:
                0 8px 25px
                rgba(40,130,200,0.08);

            border:
                1px solid #e5f3fa;
        }


        .profile-avatar {

            width: 38px;
            height: 38px;

            border-radius: 11px;

            background:
                linear-gradient(
                    135deg,
                    #15b8ff,
                    #087af3
                );

            color: white;

            display: flex;

            justify-content: center;

            align-items: center;

            font-weight: bold;
        }


        .profile-name {

            font-size: 13px;

            font-weight: bold;

            color: #225471;
        }


        .profile-status {

            font-size: 10px;

            color: #55b886;

            margin-top: 2px;
        }


        /* ==================================
           STATISTICS
        ================================== */

        .stats {

            display: grid;

            grid-template-columns:
                repeat(3, 1fr);

            gap: 18px;

            margin-bottom: 25px;
        }


        .stat-card {

            background: white;

            border-radius: 17px;

            padding: 20px;

            border:
                1px solid #e5f3fa;

            box-shadow:
                0 10px 30px
                rgba(40,130,200,0.08);

            position: relative;

            overflow: hidden;
        }


        .stat-card::after {

            content: "";

            position: absolute;

            width: 90px;
            height: 90px;

            border-radius: 50%;

            background:
                rgba(0,160,255,0.08);

            right: -30px;

            top: -30px;
        }


        .stat-label {

            color: #7d9caf;

            font-size: 12px;

            margin-bottom: 8px;
        }


        .stat-value {

            color: #0879d5;

            font-size: 25px;

            font-weight: 800;
        }


        /* ==================================
           CONTENT GRID
        ================================== */

        .content-grid {

            display: grid;

            grid-template-columns:
                320px 1fr;

            gap: 20px;

            align-items: start;
        }


        /* ==================================
           CARD
        ================================== */

        .card {

            background: white;

            border:
                1px solid #e3f1f8;

            border-radius: 18px;

            box-shadow:
                0 10px 35px
                rgba(40,130,200,0.08);

            overflow: hidden;
        }


        .card-header {

            padding:
                20px 22px;

            border-bottom:
                1px solid #edf5f9;
        }


        .card-header h2 {

            margin: 0;

            color: #174b6b;

            font-size: 16px;
        }


        .card-header p {

            margin:
                5px 0 0;

            color: #8aa5b5;

            font-size: 12px;
        }


        /* ==================================
           ADD FORM
        ================================== */

        .form-body {

            padding: 22px;
        }


        .form-group {

            margin-bottom: 15px;
        }


        .form-group label {

            display: block;

            margin-bottom: 7px;

            color: #3b647d;

            font-size: 12px;

            font-weight: bold;
        }


        .form-group input {

            width: 100%;

            height: 43px;

            padding:
                0 12px;

            border:
                2px solid #e3f2f8;

            border-radius: 10px;

            outline: none;

            background:
                #f8fcfe;

            color: #28546e;

            transition:
                0.2s;
        }


        .form-group input:focus {

            background: white;

            border-color:
                #12aaff;

            box-shadow:
                0 0 0 4px
                rgba(18,170,255,0.1);
        }


        /* ==================================
           SAVE BUTTON
        ================================== */

        .save-button {

            width: 100%;

            height: 45px;

            margin-top: 5px;

            border:
                2px solid #0564bc;

            border-radius: 10px;

            background:
                linear-gradient(
                    180deg,
                    #20b5ff,
                    #087ef3
                );

            color: white;

            font-size: 13px;

            font-weight: bold;

            cursor: pointer;

            box-shadow:
                0 4px 0 #055cae,

                0 8px 15px
                rgba(0,120,255,0.2);

            transition:
                0.08s;
        }


        .save-button:hover {

            filter:
                brightness(1.08);
        }


        .save-button:active {

            transform:
                translateY(4px);

            box-shadow:
                0 0 0 #055cae;
        }


        /* ==================================
           TABLE
        ================================== */

        .table-wrapper {

            overflow-x: auto;
        }


        table {

            width: 100%;

            border-collapse:
                collapse;
        }


        th {

            padding:
                14px 18px;

            text-align: left;

            color: #7896a8;

            font-size: 11px;

            text-transform:
                uppercase;

            letter-spacing: 0.5px;

            background:
                #f7fcff;

            border-bottom:
                1px solid #e7f2f7;
        }


        td {

            padding:
                15px 18px;

            border-bottom:
                1px solid #edf5f8;

            color: #315b73;

            font-size: 13px;
        }


        tbody tr {

            transition:
                0.15s;
        }


        tbody tr:hover {

            background:
                #f5fbff;
        }


        .number {

            color: #8ca7b6;

            font-size: 12px;
        }


        .product-name {

            font-weight: bold;

            color: #185174;
        }


        .stock {

            display: inline-block;

            padding:
                5px 9px;

            border-radius: 7px;

            background:
                #e9f8ff;

            color:
                #0085db;

            font-weight: bold;

            font-size: 11px;
        }


        .price {

            color:
                #087bd8;

            font-weight:
                bold;
        }


        /* ==================================
           ACTION BUTTON
        ================================== */

        .actions {

            display: flex;

            gap: 7px;
        }


        .action-button {

            display: inline-flex;

            justify-content: center;

            align-items: center;

            height: 32px;

            padding:
                0 11px;

            border-radius: 8px;

            text-decoration: none;

            font-size: 11px;

            font-weight: bold;

            transition:
                0.08s;
        }


        /* EDIT */

        .edit-button {

            background:
                #ffc928;

            color:
                #6b5000;

            border:
                2px solid #dca900;

            box-shadow:
                0 3px 0 #b88d00;
        }


        .edit-button:hover {

            filter:
                brightness(1.06);
        }


        .edit-button:active {

            transform:
                translateY(3px);

            box-shadow:
                0 0 0 #b88d00;
        }


        /* DELETE */

        .delete-button {

            background:
                #ff4d5d;

            color: white;

            border:
                2px solid #d73545;

            box-shadow:
                0 3px 0 #b92332;
        }


        .delete-button:hover {

            filter:
                brightness(1.06);
        }


        .delete-button:active {

            transform:
                translateY(3px);

            box-shadow:
                0 0 0 #b92332;
        }


        /* ==================================
           EMPTY
        ================================== */

        .empty {

            padding:
                45px 20px;

            text-align: center;

            color: #8ca7b6;

            font-size: 13px;
        }


        .empty-title {

            color: #42708b;

            font-weight: bold;

            margin-bottom: 5px;
        }


        /* ==================================
           RESPONSIVE
        ================================== */

        @media (max-width: 1000px) {

            .content-grid {

                grid-template-columns:
                    1fr;
            }


            .stats {

                grid-template-columns:
                    repeat(3, 1fr);
            }

        }


        @media (max-width: 750px) {

            .sidebar {

                width: 70px;

                padding:
                    20px 10px;
            }


            .brand {

                justify-content: center;

                padding:
                    0 0 20px;
            }


            .brand-text,
            .menu-title,
            .menu-item span,
            .logout span {

                display: none;
            }


            .menu-item {

                justify-content: center;
            }


            .logout {

                left: 10px;
                right: 10px;
            }


            .main {

                margin-left: 70px;

                width:
                    calc(100% - 70px);

                padding:
                    20px;
            }


            .stats {

                grid-template-columns:
                    1fr;
            }

        }


        @media (max-width: 500px) {

            .topbar {

                align-items:
                    flex-start;

                gap: 15px;

                flex-direction:
                    column;
            }


            .profile {

                width: 100%;
            }


            .main {

                padding:
                    15px;
            }

        }

    </style>

</head>


<body>


<div class="layout">


    <!-- =================================
         SIDEBAR
    ================================== -->

    <aside class="sidebar">


        <div class="brand">

            <div class="brand-icon">
                B
            </div>

            <div class="brand-text">

                Blue Inventory

                <span class="brand-sub">
                    Management System
                </span>

            </div>

        </div>


        <div class="menu-title">
            Menu
        </div>


        <a
            href="index.php"
            class="menu-item active"
        >

            <div class="menu-icon">
                ▦
            </div>

            <span>
                Inventory
            </span>

        </a>


       


        <a
            href="logout.php"
            class="logout"
            onclick="return confirm('Apakah Anda yakin ingin logout?');"
        >

            <span>
                Sign Out
            </span>

        </a>


    </aside>


    <!-- =================================
         MAIN
    ================================== -->

    <main class="main">


        <!-- TOP BAR -->

        <div class="topbar">


            <div class="page-title">

                <h1>
                    Inventory
                </h1>

                <p>
                    Manage and monitor your products
                </p>

            </div>


            <div class="profile">

                <div class="profile-avatar">

                    <?= strtoupper(substr($_SESSION['username'], 0, 1)); ?>

                </div>


                <div>

                    <div class="profile-name">

                        <?= htmlspecialchars($_SESSION['username']); ?>

                    </div>

                    <div class="profile-status">

                        ● Online

                    </div>

                </div>

            </div>


        </div>


        <!-- =================================
             STATISTICS
        ================================== -->

        <div class="stats">


            <div class="stat-card">

                <div class="stat-label">
                    Total Products
                </div>

                <div class="stat-value">

                    <?= mysqli_num_rows($barang); ?>

                </div>

            </div>


            <div class="stat-card">

                <div class="stat-label">
                    Account
                </div>

                <div class="stat-value">

                    <?= htmlspecialchars($_SESSION['username']); ?>

                </div>

            </div>


            <div class="stat-card">

                <div class="stat-label">
                    System Status
                </div>

                <div class="stat-value">
                    Active
                </div>

            </div>


        </div>


        <!-- =================================
             CONTENT
        ================================== -->

        <div class="content-grid">


            <!-- ADD PRODUCT -->

            <div class="card">


                <div class="card-header">

                    <h2>
                        Add Product
                    </h2>

                    <p>
                        Add a new item to inventory
                    </p>

                </div>


                <div class="form-body">


                    <form method="POST">


                        <div class="form-group">

                            <label>
                                PRODUCT NAME
                            </label>

                            <input
                                type="text"
                                name="nama_barang"
                                placeholder="Enter product name"
                                required
                            >

                        </div>


                        <div class="form-group">

                            <label>
                                STOCK
                            </label>

                            <input
                                type="number"
                                name="stok"
                                placeholder="Enter stock"
                                min="0"
                                required
                            >

                        </div>


                        <div class="form-group">

                            <label>
                                PRICE
                            </label>

                            <input
                                type="number"
                                name="harga"
                                placeholder="Enter price"
                                min="0"
                                required
                            >

                        </div>


                        <button
                            type="submit"
                            name="tambah"
                            class="save-button"
                        >

                            + Add Product

                        </button>


                    </form>


                </div>

            </div>


            <!-- PRODUCT TABLE -->

            <div class="card">


                <div class="card-header">

                    <h2>
                        Product Inventory
                    </h2>

                    <p>
                        List of products currently stored
                    </p>

                </div>


                <div class="table-wrapper">


                    <table>


                        <thead>

                            <tr>

                                <th>
                                    No
                                </th>

                                <th>
                                    Product
                                </th>

                                <th>
                                    Stock
                                </th>

                                <th>
                                    Price
                                </th>

                                <th>
                                    Action
                                </th>

                            </tr>

                        </thead>


                        <tbody>


                        <?php if (mysqli_num_rows($barang) > 0): ?>


                            <?php

                            $i = 1;

                            while (
                                $row =
                                mysqli_fetch_assoc($barang)
                            ):

                            ?>


                            <tr>


                                <td class="number">

                                    <?= $i++; ?>

                                </td>


                                <td class="product-name">

                                    <?= htmlspecialchars(
                                        $row['nama_barang']
                                    ); ?>

                                </td>


                                <td>

                                    <span class="stock">

                                        <?= $row['stok']; ?>

                                    </span>

                                </td>


                                <td class="price">

                                    Rp
                                    <?= number_format(
                                        $row['harga'],
                                        0,
                                        ',',
                                        '.'
                                    ); ?>

                                </td>


                                <td>


                                    <div class="actions">


                                        <a
                                            href="edit.php?id=<?= $row['id']; ?>"
                                            class="action-button edit-button"
                                        >

                                            Edit

                                        </a>


                                        <a
                                            href="hapus.php?id=<?= $row['id']; ?>"
                                            class="action-button delete-button"
                                            onclick="return confirm('Yakin ingin menghapus data ini?');"
                                        >

                                            Hapus

                                        </a>


                                    </div>


                                </td>


                            </tr>


                            <?php endwhile; ?>


                        <?php else: ?>


                            <tr>

                                <td
                                    colspan="5"
                                    class="empty"
                                >

                                    <div class="empty-title">
                                        No Products Yet
                                    </div>

                                    Tambahkan produk pertama kamu
                                    menggunakan form di sebelah kiri.

                                </td>

                            </tr>


                        <?php endif; ?>


                        </tbody>


                    </table>


                </div>


            </div>


        </div>


    </main>


</div>


</body>

</html>

