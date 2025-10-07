<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Data Karyawan</title>
    <style>
        body {
            font-family: sans-serif;
            margin: 2em;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            margin-bottom: 20px;
        }

        th,
        td {
            border: 1px solid #dddddd;
            text-align: left;
            padding: 8px;
        }

        th {
            background-color: #f2f2f2;
        }

        form {
            border: 1px solid #ccc;
            padding: 20px;
            border-radius: 5px;
        }

        input {
            width: 100%;
            padding: 8px;
            margin-bottom: 10px;
            box-sizing: border-box;
        }

        button {
            background-color: #4CAF50;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
    </style>
</head>

<body>

    <h2>Data Karyawan dari CSV</h2>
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
            <?php
            // a. Membaca file employees.csv dan menampilkan datanya
            $fileHandle = fopen("employees.csv", "r");
            if ($fileHandle !== FALSE) {
                fgetcsv($fileHandle); // Lewati baris header
                while (($data = fgetcsv($fileHandle, 1000, ",")) !== FALSE) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($data[0]) . "</td>";
                    echo "<td>" . htmlspecialchars($data[1]) . "</td>";
                    echo "<td>" . htmlspecialchars($data[2]) . "</td>";
                    echo "<td>" . htmlspecialchars($data[3]) . "</td>";
                    echo "</tr>";
                }
                fclose($fileHandle);
            }
            ?>
        </tbody>
    </table>

    <hr>

    <h2>Tambah Karyawan Baru</h2>
    <form action="tambah_data.php" method="post">
        <label for="id">ID:</label>
        <input type="number" id="id" name="id" required>

        <label for="name">Nama:</label>
        <input type="text" id="name" name="name" required>

        <label for="position">Posisi:</label>
        <input type="text" id="position" name="position" required>

        <label for="salary">Gaji:</label>
        <input type="number" id="salary" name="salary" required>

        <button type="submit">Tambah Data</button>
    </form>

</body>

</html>