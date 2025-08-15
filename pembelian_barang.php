<?php
// Database configuration
$servername = "localhost"; // your server name
$username = "root"; // your database username
$password = ""; // your database password
$dbname = "penjualan_db"; // your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['proses_barang'])) {
    // Get the form data
    $nama_barang = $_POST['nama_barang'];
    $status = $_POST['status'];
    $harga = $_POST['harga'];
    $jumlah = $_POST['jumlah'];
    $total = $_POST['total'];
    $diskon = $_POST['diskon'];
    $bayar = $_POST['bayar'];

    // Prepare and bind
    $stmt = $conn->prepare("INSERT INTO pembelian (nama_barang, status, harga, jumlah, total, diskon, bayar) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssiiidd", $nama_barang, $status, $harga, $jumlah, $total, $diskon, $bayar);

    // Execute the statement
    if ($stmt->execute()) {
        echo "Data berhasil disimpan.";
    } else {
        echo "Error: " . $stmt->error;
    }

    // Close the statement
    $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembelian PC</title>
    <style>
        body, h2, form, label, select, input {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background-color: #f4f4f4;
            padding: 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        h2 {
            margin-bottom: 20px;
        }

        form {
            width: 80%;
            background-color: #fff;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        label {
            margin-bottom: 8px;
            display: block;
            font-weight: bold;
        }

        select, input[type="number"], input[type="submit"], input[type="reset"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 12px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        input[type="submit"], input[type="reset"] {
            cursor: pointer;
            width: 48%;
        }

        input[type="submit"] {
            background-color: #5cb85c;
            color: white;
            margin-right: 4%;
        }

        input[type="reset"] {
            background-color: #d9534f;
            color: white;
        }

        a {
            text-decoration: none;
            color: #0275d8;
        }

        a:hover {
            color: #025aa5;
        }
    </style>
    <script>
        function updateHarga() {
            const barang = document.getElementById("nama_barang").value;
            let harga = 0;

            if (barang === "monitor") {
                harga = 1500000;
            } else if (barang === "pc") {
                harga = 7000000;
            } else if (barang === "mouse") {
                harga = 500000;
            } else if (barang === "keyboard") {
                harga = 600000;
            } else if (barang === "1 set") {
                harga = 1500000 + 7000000 + 500000 + 600000;
            }

            document.getElementById("harga").value = harga;
            updateTotal();
        }

        function updateTotal() {
            const harga = parseFloat(document.getElementById("harga").value);
            const jumlah = parseFloat(document.getElementById("jumlah").value);
            if (!isNaN(harga) && !isNaN(jumlah)) {
                const total = harga * jumlah;
                document.getElementById("total").value = total;
                updateBayar();
            }
        }

        function updateBayar() {
            const total = parseFloat(document.getElementById("total").value);
            const status = document.getElementById("status").value;
            let diskon = 0;

            if (status === "pelanggan") {
                diskon = 0.1; // 10% discount
            } else if (status === "tamu") {
                diskon = 0.05; // 5% discount
            }

            const bayar = total - (total * diskon);
            document.getElementById("diskon").value = diskon * 100; // Display discount as a percentage
            document.getElementById("bayar").value = bayar;
        }
    </script>
</head>

<body>
    <h2>Form Pembelian Barang</h2>
    <form method="POST" action="">
        <label for="nama_barang">Nama Barang:</label>
        <select id="nama_barang" name="nama_barang" onchange="updateHarga()" required>
            <option value="">-- Pilih Barang --</option>
            <option value="monitor">Monitor (Rp. 1.500.000)</option>
            <option value="pc">PC (Rp. 7.000.000)</option>
            <option value="mouse">Mouse (Rp. 500.000)</option>
            <option value="keyboard">Keyboard (Rp. 600.000)</option>
            <option value="1 set">1 Set (Rp. 9.600.000)</option>
        </select><br>

        <label for="status">Status:</label>
        <select id="status" name="status" onchange="updateBayar()" required>
            <option value="pelanggan">Pelanggan</option>
            <option value="tamu">Tamu</option>
        </select><br>

        <label for="harga">Harga:</label>
        <input type="number" id="harga" name="harga" readonly><br>

        <label for="jumlah">Jumlah:</label>
        <input type="number" id="jumlah" name="jumlah" oninput="updateTotal()" required><br>

        <label for="total">Total:</label>
        <input type="number" id="total" name="total" readonly><br>

        <label for="diskon">Diskon (%):</label>
        <input type="number" id="diskon" name="diskon" readonly><br>

        <label for="bayar">Bayar:</label>
        <input type="number" id="bayar" name="bayar" readonly><br>

        <input type="submit" name="proses_barang" value="Proses">
        <input type="reset" value="Reset">
    </form>
</body>

</html>
