
<?php

require 'koneksi.php';

$id = $_GET['id'];

$data = mysqli_query(
    $conn,
    "SELECT * FROM barang WHERE id = $id"
);

$row = mysqli_fetch_assoc($data);


if (isset($_POST['update'])) {

    $nama = $_POST['nama_barang'];

    $stok = $_POST['stok'];

    $harga = $_POST['harga'];


    mysqli_query(
        $conn,
        "UPDATE barang 
         SET nama_barang='$nama',
             stok='$stok',
             harga='$harga'
         WHERE id=$id"
    );


    header("Location: index.php");

    exit;
}

?>


<!DOCTYPE html>

<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Edit Product - Blue Inventory</title>


    <style>

        /* ====================================
           RESET
        ==================================== */

        * {
            box-sizing: border-box;
        }


        /* ====================================
           BODY
        ==================================== */

        body {

            margin: 0;

            min-height: 100vh;

            font-family:
                "Segoe UI",
                Arial,
                sans-serif;

            display: flex;

            justify-content: center;

            align-items: center;

            padding: 25px;

            background:
                linear-gradient(
                    135deg,
                    #eaf9ff 0%,
                    #ffffff 45%,
                    #dff5ff 100%
                );

            position: relative;

            overflow: hidden;

            color: #214d68;
        }


        /* ====================================
           BACKGROUND CIRCLES
        ==================================== */

        body::before {

            content: "";

            position: fixed;

            width: 430px;

            height: 430px;

            border-radius: 50%;

            background:
                linear-gradient(
                    135deg,
                    rgba(0,174,255,0.18),
                    rgba(0,110,255,0.04)
                );

            top: -180px;

            left: -150px;

            filter: blur(3px);

            animation:
                floating 8s ease-in-out infinite;
        }


        body::after {

            content: "";

            position: fixed;

            width: 500px;

            height: 500px;

            border-radius: 50%;

            background:
                linear-gradient(
                    135deg,
                    rgba(0,183,255,0.16),
                    rgba(255,255,255,0)
                );

            right: -220px;

            bottom: -250px;

            filter: blur(4px);

            animation:
                floating 10s ease-in-out infinite reverse;
        }


        @keyframes floating {

            0% {

                transform:
                    translate(0, 0);
            }

            50% {

                transform:
                    translate(25px, -20px);
            }

            100% {

                transform:
                    translate(0, 0);
            }

        }


        /* ====================================
           CONTAINER
        ==================================== */

        .page {

            width: 100%;

            max-width: 500px;

            position: relative;

            z-index: 5;
        }


        /* ====================================
           CARD
        ==================================== */

        .edit-card {

            background:
                rgba(255,255,255,0.92);

            backdrop-filter:
                blur(15px);

            -webkit-backdrop-filter:
                blur(15px);

            border:
                1px solid
                rgba(255,255,255,0.95);

            border-radius: 22px;

            padding: 32px;

            box-shadow:

                0 25px 60px
                rgba(0,112,220,0.14),

                0 5px 15px
                rgba(0,130,220,0.05);

            animation:
                appear 0.5s ease;
        }


        @keyframes appear {

            from {

                opacity: 0;

                transform:
                    translateY(25px)
                    scale(0.97);
            }

            to {

                opacity: 1;

                transform:
                    translateY(0)
                    scale(1);
            }

        }


        /* ====================================
           HEADER
        ==================================== */

        .header {

            display: flex;

            align-items: center;

            gap: 14px;

            margin-bottom: 28px;
        }


        .icon {

            width: 52px;

            height: 52px;

            flex-shrink: 0;

            border-radius: 15px;

            display: flex;

            justify-content: center;

            align-items: center;

            background:
                linear-gradient(
                    135deg,
                    #1ab8ff,
                    #087cf2
                );

            color: white;

            font-size: 22px;

            font-weight: bold;

            box-shadow:
                0 8px 20px
                rgba(0,130,255,0.25);
        }


        .header h1 {

            margin: 0;

            font-size: 23px;

            color: #154b69;
        }


        .header p {

            margin:
                4px 0 0;

            font-size: 12px;

            color: #88a5b5;
        }


        /* ====================================
           FORM
        ==================================== */

        .form-group {

            margin-bottom: 19px;
        }


        .form-group label {

            display: block;

            margin-bottom: 8px;

            color: #3a637c;

            font-size: 12px;

            font-weight: 700;

            letter-spacing: 0.3px;
        }


        .input {

            width: 100%;

            height: 49px;

            padding:
                0 14px;

            border:
                2px solid #e1f0f7;

            border-radius: 11px;

            outline: none;

            background:
                #f8fcfe;

            color: #244f68;

            font-size: 14px;

            transition:
                0.2s;
        }


        .input:hover {

            border-color:
                #c6e7f6;
        }


        .input:focus {

            background: white;

            border-color:
                #12a9ff;

            box-shadow:
                0 0 0 4px
                rgba(18,169,255,0.11);
        }


        /* ====================================
           BUTTON AREA
        ==================================== */

        .buttons {

            display: flex;

            gap: 10px;

            margin-top: 25px;
        }


        .button {

            flex: 1;

            height: 48px;

            border-radius: 11px;

            display: flex;

            justify-content: center;

            align-items: center;

            text-decoration: none;

            font-size: 13px;

            font-weight: bold;

            cursor: pointer;

            transition:
                transform 0.08s,
                box-shadow 0.08s,
                filter 0.2s;
        }


        /* ====================================
           UPDATE BUTTON
        ==================================== */

        .update-button {

            border:
                2px solid #0563b8;

            background:
                linear-gradient(
                    180deg,
                    #20b7ff,
                    #087df2
                );

            color: white;

            box-shadow:

                0 4px 0 #055ca9,

                0 8px 18px
                rgba(0,120,255,0.2);
        }


        .update-button:hover {

            filter:
                brightness(1.08);
        }


        .update-button:active {

            transform:
                translateY(4px);

            box-shadow:
                0 0 0 #055ca9;
        }


        /* ====================================
           BACK BUTTON
        ==================================== */

        .back-button {

            border:
                2px solid #d7e8f0;

            background:
                white;

            color:
                #52758a;

            box-shadow:
                0 4px 0 #c5d9e3;
        }


        .back-button:hover {

            background:
                #f5fbfe;
        }


        .back-button:active {

            transform:
                translateY(4px);

            box-shadow:
                0 0 0 #c5d9e3;
        }


        /* ====================================
           PRODUCT ID
        ==================================== */

        .product-id {

            margin-top: 22px;

            text-align: center;

            font-size: 11px;

            color: #9ab1bd;
        }


        .product-id span {

            color: #4c91b5;

            font-weight: bold;
        }


        /* ====================================
           MOBILE
        ==================================== */

        @media (max-width: 520px) {

            .edit-card {

                padding: 25px 20px;

                border-radius: 18px;
            }


            .header h1 {

                font-size: 20px;
            }


            .buttons {

                flex-direction:
                    column-reverse;
            }

        }

    </style>

</head>


<body>


<div class="page">


    <div class="edit-card">


        <!-- HEADER -->

        <div class="header">


            <div class="icon">

                ✎

            </div>


            <div>

                <h1>
                    Edit Product
                </h1>

                <p>
                    Update your inventory information
                </p>

            </div>


        </div>


        <!-- FORM -->

        <form method="POST">


            <!-- NAMA -->

            <div class="form-group">

                <label>
                    PRODUCT NAME
                </label>

                <input
                    class="input"
                    type="text"
                    name="nama_barang"
                    value="<?= htmlspecialchars($row['nama_barang']); ?>"
                    placeholder="Product name"
                    required
                >

            </div>


            <!-- STOK -->

            <div class="form-group">

                <label>
                    STOCK
                </label>

                <input
                    class="input"
                    type="number"
                    name="stok"
                    value="<?= $row['stok']; ?>"
                    min="0"
                    placeholder="Stock"
                    required
                >

            </div>


            <!-- HARGA -->

            <div class="form-group">

                <label>
                    PRICE
                </label>

                <input
                    class="input"
                    type="number"
                    name="harga"
                    value="<?= $row['harga']; ?>"
                    min="0"
                    placeholder="Price"
                    required
                >

            </div>


            <!-- BUTTON -->

            <div class="buttons">


                <a
                    href="index.php"
                    class="button back-button"
                >

                    Cancel

                </a>


                <button
                    type="submit"
                    name="update"
                    class="button update-button"
                >

                    Save Changes

                </button>


            </div>


        </form>


        <div class="product-id">

            Editing product ID:
            <span>
                #<?= $row['id']; ?>
            </span>

        </div>


    </div>

</div>


</body>

</html>

