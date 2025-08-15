<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembelian Laptop dan Smartphone</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f9f9f9;
            margin: 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        h2, form {
            width: 100%;
            max-width: 800px;
            margin-bottom: 20px;
        }
        form {
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        label, select, input {
            display: block;
            width: 100%;
            margin-bottom: 12px;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        input[type="submit"], input[type="reset"] {
            width: 48%;
            margin-right: 4%;
            cursor: pointer;
            color: #fff;
        }
        input[type="submit"] { background-color: #5cb85c; }
        input[type="reset"] { background-color: #d9534f; margin-right: 0; }
        .checkbox-group {
            display: flex;
            flex-direction: column;
        }
        .checkbox-group label {
            display: flex;
            align-items: center;
            margin-bottom: 10px;
            font-weight: normal;
        }
        .checkbox-group input[type="checkbox"] {
            margin-right: 10px;
            width: auto;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            max-width: 800px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        table, th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
    </style>
    <script>
        function updateHargaBarang() {
            const barang = document.getElementById("nama_barang").value;
            let harga = 0;

            switch (barang) {
                case "laptop_i9":
                    harga = 25000000;
                    break;
                case "laptop_i7":
                    harga = 15000000;
                    break;
                case "laptop_i5":
                    harga = 10000000;
                    break;
                case "laptop_i3":
                    harga = 5000000;
                    break;
                case "laptop_celeron":
                    harga = 2700000;
                    break;
                case "samsung_galaxy":
                    harga = 15000000; 
                    break;
                case "iphone_14":
                    harga = 10000000; 
                    break;
                case "oppo_f3":
                    harga = 4000000;
                    break;
                default:
                    harga = 0;
            }

            document.getElementById("harga_barang").value = harga;
            updateTotalBarang();
        }

        function updateTotalBarang() {
            const harga = parseFloat(document.getElementById("harga_barang").value);
            const jumlah = parseFloat(document.getElementById("jumlah_barang").value);

            let aksesorisTotal = 0;

            if (document.getElementById("usb").checked) {
                aksesorisTotal += 50000;
            }
            if (document.getElementById("memory").checked) {
                aksesorisTotal += 120000;
            }
            if (document.getElementById("speaker").checked) {
                aksesorisTotal += 40000;
            }

            const totalHarga = (harga * jumlah) + aksesorisTotal;
            document.getElementById("total_barang").value = totalHarga;

            const totalBayar = totalHarga + (totalHarga * 0.10);
            document.getElementById("bayar_barang").value = totalBayar;
        }
    </script>
</head>
<body>
    <h2>Form penjualan barang elektronik</h2>
    <form method="POST" action="">
        <label for="nama_barang">Nama Barang</label>
        <select id="nama_barang" name="nama_barang" onchange="updateHargaBarang()" required>
            <option value=""> Pilih Barang </option>
            <option value="laptop_i9">Laptop i9 (Rp. 25.000.000)</option>
            <option value="laptop_i7">Laptop i7 (Rp. 15.000.000)</option>
            <option value="laptop_i5">Laptop i5 (Rp. 10.000.000)</option>
            <option value="laptop_i3">Laptop i3 (Rp. 5.000.000)</option>
            <option value="laptop_celeron">Laptop Celeron (Rp. 2.700.000)</option>
            <option value="samsung_galaxy">Samsung Galaxy (Rp. 15.000.000)</option>
            <option value="iphone_14">iPhone 14 (Rp. 10.000.000)</option>
            <option value="oppo_find_x3">Oppo f3 (Rp. 4.000.000)</option>
        </select>

        <label for="harga_barang">Harga Barang</label>
        <input type="number" id="harga_barang" name="harga_barang" readonly>

        <label for="jumlah_barang">Jumlah</label>
        <input type="number" id="jumlah_barang" name="jumlah_barang" value="1" min="1" onchange="updateTotalBarang()" required>

        <label>Aksesoris Tambahan</label>
        <div class="checkbox-group">
            <label><input type="checkbox" id="usb" name="aksesoris[]" value="USB (Rp. 50.000)" onchange="updateTotalBarang()"> USB (Rp. 50.000)</label>
            <label><input type="checkbox" id="memory" name="aksesoris[]" value="Memory (Rp. 120.000)" onchange="updateTotalBarang()"> Memory (Rp. 120.000)</label>
            <label><input type="checkbox" id="speaker" name="aksesoris[]" value="Speaker (Rp. 40.000)" onchange="updateTotalBarang()"> Speaker (Rp. 40.000)</label>
        </div>

        <label for="total_barang">Total Harga</label>
        <input type="number" id="total_barang" name="total_barang" readonly>

        <label for="bayar_barang">Total Bayar (termasuk Pajak 10%)</label>
        <input type="number" id="bayar_barang" name="bayar_barang" readonly>

        <input type="submit" name="proses_barang" value="Proses">
        <input type="reset" value="Reset">
    </form>

    <?php
    $koneksi = new mysqli("localhost", "root", "", "penjualan_db");
    if ($koneksi->connect_error) {
        die("Koneksi ke database gagal: " . $koneksi->connect_error);
    }

    if (isset($_POST['proses_barang'])) {
        $nama_barang = $_POST['nama_barang'];
        $harga_barang = $_POST['harga_barang'];
        $jumlah_barang = $_POST['jumlah_barang'];
        $aksesoris = isset($_POST['aksesoris']) ? implode(", ", $_POST['aksesoris']) : '';
        $total_barang = $_POST['total_barang'];
        $bayar_barang = $_POST['bayar_barang'];

        $sql_barang = "INSERT INTO barang_elektronik (nama_barang, harga_barang, jumlah_barang, aksesoris, total_barang, bayar_barang)
                       VALUES ('$nama_barang', '$harga_barang', '$jumlah_barang', '$aksesoris', '$total_barang', '$bayar_barang')";

        if ($koneksi->query($sql_barang)) {
            echo "Data penjualan barang elektronik berhasil disimpan.<br><br>";
        } else {
            echo "Error: " . $koneksi->error . "<br><br>";
        }
    }

    $result = $koneksi->query("SELECT * FROM barang_elektronik");
    if ($result->num_rows > 0) {
        echo "<table><tr><th>Nama Barang</th><th>Harga</th><th>Jumlah</th><th>Aksesoris</th><th>Total Harga</th><th>Total Bayar</th></tr>";
        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>" . htmlspecialchars($row['nama_barang']) . "</td>
                    <td>" . htmlspecialchars($row['harga_barang']) . "</td>
                    <td>" . htmlspecialchars($row['jumlah_barang']) . "</td>
                    <td>" . htmlspecialchars($row['aksesoris']) . "</td>
                    <td>" . htmlspecialchars($row['total_barang']) . "</td>
                    <td>" . htmlspecialchars($row['bayar_barang']) . "</td>
                  </tr>";
        }
        echo "</table>";
    } else {
        echo "<p>Tidak ada data penjualan barang elektronik yang tersedia.</p>";
    }

    $koneksi->close();
    ?>
</body>
</html>
