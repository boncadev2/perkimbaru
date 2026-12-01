<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Rumah Umum</title>

    <style>
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 10pt;
        }

        th, td {
            border: 1px solid #c9c9c9;
            padding: 5px;
        }

        th {
            background: #4BACC6;
            color: white;
        }
    </style>
</head>

<body>

<h3>Rumah Umum</h3>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Kecamatan</th>
            <th>Desa</th>
            <th>ID Rumah</th>
            <th>Nama Pemilik</th>
            <th>Alamat</th>
            <th>Status</th>
        </tr>
    </thead>

    <tbody>
        <?php $no = 1; ?>
        <?php foreach($rumah as $rh): ?>
        <tr>

                 <td><?= $no++ ?></td>
            <td><?= $rh->nama_kecamatan ?></td>
            <td><?= $rh->nama_desa ?></td>
            <td><?= $rh->id_rumah ?></td>
            <td><?= $rh->nama ?></td>
            <td><?= $rh->alamat ?></td>
            <td>
                <?= $rh->status_text ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

</body>
</html>