<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Penjualan Motor</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f9f9f9;
        }
        h2, form, table {
            max-width: 800px;
            margin: 0 auto 20px;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        label, select, input[type="number"] {
            display: block;
            margin-bottom: 10px;
            width: 100%;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        input[type="checkbox"], input[type="radio"] {
            margin-right: 5px;
        }
        input[type="submit"], input[type="reset"] {
            width: 48%;
            padding: 10px;
            margin: 5px 1%;
            color: #fff;
            border: none;
            cursor: pointer;
        }
        input[type="submit"] { background-color: #4CAF50; }
        input[type="reset"] { background-color: #f44336; }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        table, th, td {
            border: 1px solid #ddd;
            padding: 8px;
        }
        th { background-color: #f2f2f2; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        .aksesoris-container {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }
        .aksesoris-item {
            flex: 1 1 30%;
            padding: 10px;
            background-color: #f2f2f2;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
    </style>
    <script>
        function updateHargaMotor() {
            const motor = document.getElementById("merk_motor").value;
            let harga = 0;

            if (motor === "honda") harga = 15000000;
            else if (motor === "yamaha") harga = 14000000;
            else if (motor === "suzuki") harga = 13000000;

            document.getElementById("harga_motor").value = harga;
            updateTotalMotor();
        }

        function updateTotalMotor() {
            const harga = parseFloat(document.getElementById("harga_motor").value);
            const aksesoris = calculateAksesoris();
            const total = harga + aksesoris;
            document.getElementById("total_motor").value = total;
            updateBayarMotor();
        }

        function calculateAksesoris() {
            let totalAksesoris = 0;
            if (document.getElementById("helm").checked) totalAksesoris += 200000;
            if (document.getElementById("jaket").checked) totalAksesoris += 150000;
            if (document.getElementById("velg").checked) totalAksesoris += 1200000;
            return totalAksesoris;
        }

        function updateBayarMotor() {
            const total = parseFloat(document.getElementById("total_motor").value);
            const cara_pembayaran = document.getElementById("cara_pembayaran").value;
            let diskonBunga = 0;
            if (cara_pembayaran === "tunai") diskonBunga = -0.15;
            else if (cara_pembayaran === "kredit") diskonBunga = 0.1;

            const bayar = total + (total * diskonBunga);
            document.getElementById("bayar_motor").value = bayar;
        }
    </script>
</head>
<body>
    <h2>Form Penjualan Motor</h2>
    <form method="POST" action="">
        <label for="merk_motor">Merk Motor:</label>
        <select id="merk_motor" name="merk_motor" onchange="updateHargaMotor()" required>
            <option value="">Pilih Merk</option>
            <option value="honda">Honda (Rp. 15.000.000)</option>
            <option value="yamaha">Yamaha (Rp. 14.000.000)</option>
            <option value="suzuki">Suzuki (Rp. 13.000.000)</option>
        </select>

        <label for="harga_motor">Harga Motor:</label>
        <input type="number" id="harga_motor" name="harga_motor" readonly>

        <label>Aksesoris Tambahan:</label>
        <div class="aksesoris-container">
            <div class="aksesoris-item">
                <input type="checkbox" id="helm" name="aksesoris[]" value="Helm (Rp. 200.000)" onchange="updateTotalMotor()"> Helm (Rp. 200.000)
            </div>
            <div class="aksesoris-item">
                <input type="checkbox" id="jaket" name="aksesoris[]" value="Jaket (Rp. 150.000)" onchange="updateTotalMotor()"> Jaket (Rp. 150.000)
            </div>
            <div class="aksesoris-item">
                <input type="checkbox" id="velg" name="aksesoris[]" value="Velg Racing (Rp. 1.200.000)" onchange="updateTotalMotor()"> Velg Racing (Rp. 1.200.000)
            </div>
        </div>

        <label for="cara_pembayaran">Metode Pembayaran:</label>
        <select id="cara_pembayaran" name="cara_pembayaran" onchange="updateBayarMotor()" required>
            <option value="tunai">Tunai (Diskon 15%)</option>
            <option value="kredit">Kredit (Bunga 10%)</option>
        </select>

        <label for="total_motor">Total Harga:</label>
        <input type="number" id="total_motor" name="total_motor" readonly>

        <label for="bayar_motor">Total Bayar:</label>
        <input type="number" id="bayar_motor" name="bayar_motor" readonly>

        <input type="submit" name="proses_motor" value="Proses">
        <input type="reset" value="Reset">
    </form>

    <?php
    $koneksi = new mysqli("localhost", "root", "", "penjualan_db");

    if ($koneksi->connect_error) {
        die("Koneksi ke database gagal: " . $koneksi->connect_error);
    }

    if (isset($_POST['proses_motor'])) {
        $merk_motor = $_POST['merk_motor'];
        $harga_motor = $_POST['harga_motor'];
        $aksesoris = isset($_POST['aksesoris']) ? implode(", ", $_POST['aksesoris']) : '';
        $total_motor = $_POST['total_motor'];
        $cara_pembayaran = $_POST['cara_pembayaran'];
        $bayar_motor = $_POST['bayar_motor'];

        $sql_motor = "INSERT INTO motor (merk_motor, harga_motor, aksesoris, total_motor, cara_pembayaran, bayar_motor)
                      VALUES ('$merk_motor', '$harga_motor', '$aksesoris', '$total_motor', '$cara_pembayaran', '$bayar_motor')";

        if ($koneksi->query($sql_motor) === TRUE) {
            echo "<p>Data penjualan motor berhasil disimpan.</p>";
        } else {
            echo "<p>Error: " . $koneksi->error . "</p>";
        }
    }

    $result = $koneksi->query("SELECT * FROM motor");
    if ($result->num_rows > 0) {
        echo "<table><tr><th>Merk Motor</th><th>Harga</th><th>Aksesoris</th><th>Total Harga</th><th>Cara Pembayaran</th><th>Total Bayar</th></tr>";
        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>" . htmlspecialchars($row['merk_motor']) . "</td>
                    <td>" . htmlspecialchars($row['harga_motor']) . "</td>
                    <td>" . htmlspecialchars($row['aksesoris']) . "</td>
                    <td>" . htmlspecialchars($row['total_motor']) . "</td>
                    <td>" . htmlspecialchars($row['cara_pembayaran']) . "</td>
                    <td>" . htmlspecialchars($row['bayar_motor']) . "</td>
                  </tr>";
        }
        echo "</table>";
    } else {
        echo "<p>Tidak ada data penjualan motor yang tersedia.</p>";
    }

    $koneksi->close();
    ?>
</body>
</html>
