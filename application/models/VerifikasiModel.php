<?php
class VerifikasiModel extends CI_Model {
    

function getProgresSurveyor($postData) {

$response = array();
    $tanggal_hari_ini = date('Y-m-d');
    ## Read value
    $draw = $postData['draw'];
    $start = $postData['start'];
    $rowperpage = $postData['length']; // Rows display per page
    $columnIndex = $postData['order'][0]['column']; // Column index
    $columnName = $postData['columns'][$columnIndex]['data']; // Column name
    $columnSortOrder = $postData['order'][0]['dir']; // asc or desc
    $searchValue = $postData['search']['value']; // Search value
    $startDate = $postData['startDate'] ?? null;
$endDate = $postData['endDate'] ?? null;

    ## Search 
    $searchQuery = "";
    if ($searchValue != '') {
        $searchQuery = " (nama LIKE '%" . $searchValue . "%' OR nama_kecamatan LIKE '%" . $searchValue . "%' OR nama_desa LIKE '%" . $searchValue . "%') ";
    }

    ## UNION query (tanpa limit dan order)
    $unionQueryBase = "
        (
            SELECT rumah.user_id,rumah.id, rumah.kategori, rumah.id_rumah, rumah.nama AS nama, alamat, nama_desa,desa.id_desa, nama_kecamatan, date_create,
            (SELECT username FROM user WHERE user.user_id = rumah.user_id) AS surveyor
            FROM rumah
            JOIN kecamatan ON kecamatan.id_kec = rumah.id_kec
            JOIN desa ON desa.id_desa = rumah.id_desa
            WHERE  DATE(date_create) BETWEEN '$startDate' AND '$endDate'
        )
        UNION ALL
        (
            SELECT tradisional.user_id,tradisional.id, tradisional.kategori, tradisional.id_rumah, tradisional.nama AS nama, alamat, nama_desa,desa.id_desa, nama_kecamatan, date_create,
            (SELECT username FROM user WHERE user.user_id = tradisional.user_id) AS surveyor
            FROM tradisional
            JOIN kecamatan ON kecamatan.id_kec = tradisional.id_kec
            JOIN desa ON desa.id_desa = tradisional.id_desa
            WHERE  DATE(date_create) BETWEEN '$startDate' AND '$endDate'
        )
        UNION ALL
        (
            SELECT susun.user_id,susun.id, susun.kategori, susun.id_rumah, susun.nama_lembaga AS nama, alamat, nama_desa, desa.id_desa, nama_kecamatan, date_create,
            (SELECT username FROM user WHERE user.user_id = susun.user_id) AS surveyor
            FROM susun
            JOIN kecamatan ON kecamatan.id_kec = susun.id_kec
            JOIN desa ON desa.id_desa = susun.id_desa
            WHERE   DATE(date_create) BETWEEN '$startDate' AND '$endDate'
        )
        UNION ALL
        (
            SELECT khusus.user_id,khusus.id, khusus.kategori, khusus.id_rumah, khusus.nama AS nama, alamat, nama_desa, desa.id_desa, nama_kecamatan, date_create,
            (SELECT username FROM user WHERE user.user_id = khusus.user_id) AS surveyor
            FROM khusus
            JOIN kecamatan ON kecamatan.id_kec = khusus.id_kec
            JOIN desa ON desa.id_desa = khusus.id_desa
            WHERE DATE(date_create) BETWEEN '$startDate' AND '$endDate'
        )
        UNION ALL
        (
            SELECT komersil.user_id,komersil.id, komersil.kategori, komersil.id_rumah, komersil.nama_perumahan AS nama, alamat, nama_desa,desa.id_desa, nama_kecamatan, date_create,
            (SELECT username FROM user WHERE user.user_id = komersil.user_id) AS surveyor
            FROM komersil
            JOIN kecamatan ON kecamatan.id_kec = komersil.id_kec
            JOIN desa ON desa.id_desa = komersil.id_desa
            WHERE  DATE(date_create) BETWEEN '$startDate' AND '$endDate'
        )
    ";

    // Total records tanpa filter
    $queryAll = "SELECT surveyor,COUNT(*) AS total FROM ($unionQueryBase) AS all_data GROUP BY surveyor";
    $totalRecords = $this->db->query($queryAll)->row()->total;

    // Total records dengan filter
    if ($searchQuery != '') {
        $queryFiltered = "SELECT surveyor, COUNT(*) AS total FROM ($unionQueryBase) AS filtered_data WHERE $searchQuery GROUP BY surveyor ";
        $totalRecordwithFilter = $this->db->query($queryFiltered)->row()->total;

        // Tambah WHERE ke union query utama
        $unionQuery = "SELECT *,count(*) AS jumlah,Date(date_create) AS tanggal  FROM ($unionQueryBase) AS data WHERE $searchQuery GROUP BY surveyor,nama_desa ";
    } else {
        $totalRecordwithFilter = $totalRecords;
        $unionQuery = "SELECT *,count(*) AS jumlah,Date(date_create) AS tanggal  FROM ($unionQueryBase) AS data GROUP BY surveyor,nama_desa";
    }

    // Tambah ORDER dan LIMIT
    $unionQuery .= " ORDER BY date_create DESC ";

    // Eksekusi query
    $records = $this->db->query($unionQuery)->result();

    // Proses data
    $data = array();
    foreach ($records as $record) {
        $data[] = array(
            "tglinput" => date('d-m-Y', strtotime($record->tanggal)),
            "kategori" => $record->kategori,
            "kecamatan" => $record->nama_kecamatan,
            "desa" => $record->nama_desa,
            // "id_desa" => $record->id_desa,
            "surveyor" => $record->surveyor,
            "jumlah" => $record->jumlah,
            
            "aksi" => '<a href='.base_url('user/getDetail/'.$record->user_id.'/'.$startDate.'/'.$endDate.'/'.$record->id_desa).' class="btn btn-outline-secondary btn-xs viewRumah"" id="'.$record->user_id.'">
                             <i class="la la-eye"></i>
                            </a>'

        );
    }

    ## Response
    $response = array(
        "draw" => intval($draw),
        "iTotalRecords" => $totalRecords,
        "iTotalDisplayRecords" => $totalRecordwithFilter,
        "aaData" => $data
    );

    return $response;

    
}

function getDataVerifikasi($postData)
{
    $response = array();

    ## Read value
    $draw = $postData['draw'];
    $start = $postData['start'];
    $rowperpage = $postData['length']; // Rows display per page
    $columnIndex = $postData['order'][0]['column']; // Column index
    $columnName = $postData['columns'][$columnIndex]['data']; // Column name
    $columnSortOrder = $postData['order'][0]['dir']; // asc or desc
    $searchValue = $postData['search']['value']; // Search value

    ## Search 
    $searchQuery = "";
    if ($searchValue != '') {
        $searchQuery = " (nama LIKE '%" . $searchValue . "%' OR nama_kecamatan LIKE '%" . $searchValue . "%' OR nama_desa LIKE '%" . $searchValue . "%') ";
    }

    ## UNION query (tanpa limit dan order)
    $unionQueryBase = "
        (
            SELECT rumah.id, rumah.kategori, rumah.id_rumah, rumah.nama AS nama, alamat, nama_desa, nama_kecamatan, date_create,
            (SELECT username FROM user WHERE user.user_id = rumah.user_id) AS surveyor
            FROM rumah
            JOIN kecamatan ON kecamatan.id_kec = rumah.id_kec
            JOIN desa ON desa.id_desa = rumah.id_desa
            WHERE rumah.verif = 0
        )
        UNION ALL
        (
            SELECT tradisional.id, tradisional.kategori, tradisional.id_rumah, tradisional.nama AS nama, alamat, nama_desa, nama_kecamatan, date_create,
            (SELECT username FROM user WHERE user.user_id = tradisional.user_id) AS surveyor
            FROM tradisional
            JOIN kecamatan ON kecamatan.id_kec = tradisional.id_kec
            JOIN desa ON desa.id_desa = tradisional.id_desa
            WHERE tradisional.verif = 0
        )
        UNION ALL
        (
            SELECT susun.id, susun.kategori, susun.id_rumah, susun.nama_lembaga AS nama, alamat, nama_desa, nama_kecamatan, date_create,
            (SELECT username FROM user WHERE user.user_id = susun.user_id) AS surveyor
            FROM susun
            JOIN kecamatan ON kecamatan.id_kec = susun.id_kec
            JOIN desa ON desa.id_desa = susun.id_desa
            WHERE susun.verif = 0
        )
        UNION ALL
        (
            SELECT khusus.id, khusus.kategori, khusus.id_rumah, khusus.nama AS nama, alamat, nama_desa, nama_kecamatan, date_create,
            (SELECT username FROM user WHERE user.user_id = khusus.user_id) AS surveyor
            FROM khusus
            JOIN kecamatan ON kecamatan.id_kec = khusus.id_kec
            JOIN desa ON desa.id_desa = khusus.id_desa
            WHERE khusus.verif = 0
        )
        UNION ALL
        (
            SELECT komersil.id, komersil.kategori, komersil.id_rumah, komersil.nama_perumahan AS nama, alamat, nama_desa, nama_kecamatan, date_create,
            (SELECT username FROM user WHERE user.user_id = komersil.user_id) AS surveyor
            FROM komersil
            JOIN kecamatan ON kecamatan.id_kec = komersil.id_kec
            JOIN desa ON desa.id_desa = komersil.id_desa
            WHERE komersil.verif = 0
        )
    ";

    // Total records tanpa filter
    $queryAll = "SELECT COUNT(*) AS total FROM ($unionQueryBase) AS all_data";
    $totalRecords = $this->db->query($queryAll)->row()->total;

    // Total records dengan filter
    if ($searchQuery != '') {
        $queryFiltered = "SELECT COUNT(*) AS total FROM ($unionQueryBase) AS filtered_data WHERE $searchQuery";
        $totalRecordwithFilter = $this->db->query($queryFiltered)->row()->total;

        // Tambah WHERE ke union query utama
        $unionQuery = "SELECT * FROM ($unionQueryBase) AS data WHERE $searchQuery";
    } else {
        $totalRecordwithFilter = $totalRecords;
        $unionQuery = "SELECT * FROM ($unionQueryBase) AS data";
    }

    // Tambah ORDER dan LIMIT
    $unionQuery .= " ORDER BY date_create DESC LIMIT $rowperpage OFFSET $start";

    // Eksekusi query
    $records = $this->db->query($unionQuery)->result();

    // Proses data
    $data = array();
    foreach ($records as $record) {
        $data[] = array(
            "kategori" => '<span class="badge-kategori" style="
background:#e0f2fe;
color:#0369a1">'.$record->kategori.'</span>',
            "nama" => $record->nama,
            "alamat" => $record->alamat,
            "nama_desa" => $record->nama_desa,
            "nama_kecamatan" => $record->nama_kecamatan,
            "surveyor" => $record->surveyor,
            "tglinput" => $record->date_create,
            "aksi" => '<a class="btn btn-outline-secondary btn-xs viewRumah" title="Detail" id="' . $record->id . '" kat="' . $record->kategori . '">
                            <i class="la la-eye"></i>
                        </a>'
        );
    }

    ## Response
    $response = array(
        "draw" => intval($draw),
        "iTotalRecords" => $totalRecords,
        "iTotalDisplayRecords" => $totalRecordwithFilter,
        "aaData" => $data
    );

    return $response;
}


    function getVerifikasiId($id,$kategori) {

        

        if($kategori=='rumahumum') {
            $query=$this->db->query("SELECT rumah.*,kecamatan.nama_kecamatan,desa.nama_desa,(SELECT username FROM user u WHEre u.user_id=rumah.user_id) as surveyor FROM rumah,kecamatan,desa WHERE kecamatan.id_kec=rumah.id_kec AND desa.id_desa=rumah.id_desa AND id='$id'");
            return $query;

        } else  if($kategori=='rumahtradisional') {
            $query=$this->db->query("SELECT tradisional.*,kecamatan.nama_kecamatan,desa.nama_desa,(SELECT username FROM user u WHEre u.user_id=tradisional.user_id) as surveyor FROM tradisional,kecamatan,desa WHERE  kecamatan.id_kec=tradisional.id_kec AND desa.id_desa=tradisional.id_desa AND id='$id'");
            return $query;
        
        } else  if($kategori=='rumahsusun') {
            $query=$this->db->query("SELECT  susun.*,kecamatan.nama_kecamatan,desa.nama_desa,(SELECT username FROM user u WHEre u.user_id=susun.user_id) as surveyor FROM susun,kecamatan,desa WHERE   kecamatan.id_kec=susun.id_kec AND desa.id_desa=susun.id_desa AND id='$id'");
            return $query;

        } else  if($kategori=='rumahkhusus') {
            $query=$this->db->query("SELECT khusus.*,kecamatan.nama_kecamatan,desa.nama_desa,(SELECT username FROM user u WHEre u.user_id=khusus.user_id) as surveyor FROM khusus,kecamatan,desa WHERE   kecamatan.id_kec=khusus.id_kec AND desa.id_desa=khusus.id_desa AND id='$id'");
            return $query;

        } else  if($kategori=='rumahkomersil') {
            $query=$this->db->query("SELECT komersil.*,kecamatan.nama_kecamatan,desa.nama_desa,(SELECT username FROM user u WHEre u.user_id=komersil.user_id) as surveyor FROM komersil,kecamatan,desa WHERE  kecamatan.id_kec=komersil.id_kec AND desa.id_desa=komersil.id_desa AND id='$id'");
            return $query;

        }
            
    }

    function updateVerifikasi($id,$kategori,$userId) 
    {
        $tanggal = date("Y-m-d h:i:s");
        
        if($kategori=='rumahumum') {
            $query=$this->db->query("UPDATE rumah SET verif=1, verifikator_id='$userId',date_update='$tanggal' WHERE id='$id'");
            return $query;

        } else  if($kategori=='rumahtradisional') {
            $query=$this->db->query("UPDATE tradisional SET verif=1, verifikator_id='$userId',date_update='$tanggal' WHERE id='$id'");
            return $query;
        
        } else  if($kategori=='rumahsusun') {
            $query=$this->db->query("UPDATE susun SET verif=1, verifikator_id='$userId',date_update='$tanggal' WHERE id='$id'");
            return $query;

        } else  if($kategori=='rumahkhusus') {
            $query=$this->db->query("UPDATE khusus SET verif=1, verifikator_id='$userId',date_update='$tanggal' WHERE id='$id'");
            return $query;

        } else  if($kategori=='rumahkomersil') {
            $query=$this->db->query("UPDATE komersil SET verif=1, verifikator_id='$userId',date_update='$tanggal' WHERE id='$id'");
            return $query;

        }
    }

    function getTahunList()
    {
        $sql = "
            SELECT DISTINCT tahun FROM (
                SELECT YEAR(date_create) AS tahun FROM rumah WHERE date_create IS NOT NULL AND date_create != '' AND date_create != '0000-00-00 00:00:00'
                UNION
                SELECT YEAR(date_create) AS tahun FROM tradisional WHERE date_create IS NOT NULL AND date_create != '' AND date_create != '0000-00-00 00:00:00'
                UNION
                SELECT YEAR(date_create) AS tahun FROM susun WHERE date_create IS NOT NULL AND date_create != '' AND date_create != '0000-00-00 00:00:00'
                UNION
                SELECT YEAR(date_create) AS tahun FROM khusus WHERE date_create IS NOT NULL AND date_create != '' AND date_create != '0000-00-00 00:00:00'
                UNION
                SELECT YEAR(date_create) AS tahun FROM komersil WHERE date_create IS NOT NULL AND date_create != '' AND date_create != '0000-00-00 00:00:00'
            ) AS t 
            WHERE tahun IS NOT NULL AND tahun >= 2024 
            ORDER BY tahun DESC
        ";
        $records = $this->db->query($sql)->result();

        $years = array();
        if (!empty($records)) {
            foreach ($records as $r) {
                if (!empty($r->tahun) && (int)$r->tahun >= 2024) {
                    $years[] = (int)$r->tahun;
                }
            }
        }

        $currentYear = max((int)date('Y'), 2024);
        for ($y = $currentYear; $y >= 2024; $y--) {
            if (!in_array($y, $years)) {
                $years[] = $y;
            }
        }
        rsort($years);
        return array_values(array_unique($years));
    }

    function getExportDataByTahun($tahun = null)
    {
        $whereRumah = "";
        $whereTrad = "";
        $whereSusun = "";
        $whereKhusus = "";
        $whereKomersil = "";

        if (!empty($tahun) && $tahun != 'all') {
            $tahunEscaped = $this->db->escape_str($tahun);
            $whereRumah = " WHERE (YEAR(date_create) = '$tahunEscaped' OR date_create LIKE '$tahunEscaped%') ";
            $whereTrad = " WHERE (YEAR(date_create) = '$tahunEscaped' OR date_create LIKE '$tahunEscaped%') ";
            $whereSusun = " WHERE (YEAR(date_create) = '$tahunEscaped' OR date_create LIKE '$tahunEscaped%') ";
            $whereKhusus = " WHERE (YEAR(date_create) = '$tahunEscaped' OR date_create LIKE '$tahunEscaped%') ";
            $whereKomersil = " WHERE (YEAR(date_create) = '$tahunEscaped' OR date_create LIKE '$tahunEscaped%') ";
        } else {
            $whereRumah = " WHERE (YEAR(date_create) >= 2024 OR date_create >= '2024-01-01') ";
            $whereTrad = " WHERE (YEAR(date_create) >= 2024 OR date_create >= '2024-01-01') ";
            $whereSusun = " WHERE (YEAR(date_create) >= 2024 OR date_create >= '2024-01-01') ";
            $whereKhusus = " WHERE (YEAR(date_create) >= 2024 OR date_create >= '2024-01-01') ";
            $whereKomersil = " WHERE (YEAR(date_create) >= 2024 OR date_create >= '2024-01-01') ";
        }

        $sql = "
            SELECT 
                k.nama_kecamatan,
                d.nama_desa,
                COUNT(all_rumah.id) AS jumlah_rumah
            FROM (
                SELECT id, id_kec, id_desa, date_create FROM rumah $whereRumah
                UNION ALL
                SELECT id, id_kec, id_desa, date_create FROM tradisional $whereTrad
                UNION ALL
                SELECT id, id_kec, id_desa, date_create FROM susun $whereSusun
                UNION ALL
                SELECT id, id_kec, id_desa, date_create FROM khusus $whereKhusus
                UNION ALL
                SELECT id, id_kec, id_desa, date_create FROM komersil $whereKomersil
            ) AS all_rumah
            JOIN kecamatan k ON k.id_kec = all_rumah.id_kec
            JOIN desa d ON d.id_desa = all_rumah.id_desa
            GROUP BY k.id_kec, d.id_desa, k.nama_kecamatan, d.nama_desa
            ORDER BY k.nama_kecamatan ASC, d.nama_desa ASC
        ";

        return $this->db->query($sql);
    }

}
