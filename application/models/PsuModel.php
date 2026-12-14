<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class PsuModel extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    /**
     * Ringkasan statistik untuk dashboard / header card
     */
    public function getSummaryStats() {
        $totalKec = $this->db->count_all('psu_kecamatan');
        $totalDesa = $this->db->count_all('psu_desa');
        
        $saranaStats = $this->db->query("
            SELECT 
                COUNT(*) AS total_sarana,
                SUM(CASE WHEN jenis_sarana = 'JALAN' THEN 1 ELSE 0 END) AS total_jalan,
                SUM(CASE WHEN jenis_sarana = 'JALAN' THEN panjang_meter ELSE 0 END) AS panjang_jalan,
                SUM(CASE WHEN jenis_sarana = 'JALAN' AND TRIM(status_asset) = 'Aset Pemda' THEN 1 ELSE 0 END) AS jalan_aset_pemda,
                SUM(CASE WHEN jenis_sarana = 'JALAN' AND TRIM(status_asset) = 'Aset Lainnya' THEN 1 ELSE 0 END) AS jalan_aset_lainnya,
                SUM(CASE WHEN jenis_sarana = 'JALAN' AND (TRIM(status_asset) = 'Perencanaan' OR TRIM(status_asset) = 'Rencana') THEN 1 ELSE 0 END) AS jalan_perencanaan,
                SUM(CASE WHEN jenis_sarana = 'DRAINASE' THEN 1 ELSE 0 END) AS total_drainase,
                SUM(CASE WHEN jenis_sarana = 'DRAINASE' THEN panjang_meter ELSE 0 END) AS panjang_drainase,
                SUM(CASE WHEN jenis_sarana = 'DRAINASE' AND TRIM(status_asset) = 'Aset Pemda' THEN 1 ELSE 0 END) AS drainase_aset_pemda,
                SUM(CASE WHEN jenis_sarana = 'DRAINASE' AND TRIM(status_asset) = 'Aset Lainnya' THEN 1 ELSE 0 END) AS drainase_aset_lainnya,
                SUM(CASE WHEN jenis_sarana = 'DRAINASE' AND (TRIM(status_asset) = 'Perencanaan' OR TRIM(status_asset) = 'Rencana') THEN 1 ELSE 0 END) AS drainase_perencanaan,
                SUM(CASE WHEN validasi = 1 THEN 1 ELSE 0 END) AS total_tervalidasi,
                SUM(CASE WHEN validasi = 0 THEN 1 ELSE 0 END) AS total_pending,
                SUM(CASE WHEN kondisi = 'Baik' THEN 1 ELSE 0 END) AS kondisi_baik,
                SUM(CASE WHEN kondisi LIKE '%Rusak%' THEN 1 ELSE 0 END) AS kondisi_rusak
            FROM psu_sarana
        ")->row();

        return [
            'total_kecamatan'      => (int)$totalKec,
            'total_desa'           => (int)$totalDesa,
            'total_sarana'         => (int)($saranaStats->total_sarana ?? 0),
            'total_jalan'          => (int)($saranaStats->total_jalan ?? 0),
            'panjang_jalan'        => (float)($saranaStats->panjang_jalan ?? 0),
            'jalan_aset_pemda'     => (int)($saranaStats->jalan_aset_pemda ?? 0),
            'jalan_aset_lainnya'   => (int)($saranaStats->jalan_aset_lainnya ?? 0),
            'jalan_perencanaan'    => (int)($saranaStats->jalan_perencanaan ?? 0),
            'total_drainase'       => (int)($saranaStats->total_drainase ?? 0),
            'panjang_drainase'     => (float)($saranaStats->panjang_drainase ?? 0),
            'drainase_aset_pemda'  => (int)($saranaStats->drainase_aset_pemda ?? 0),
            'drainase_aset_lainnya'=> (int)($saranaStats->drainase_aset_lainnya ?? 0),
            'drainase_perencanaan' => (int)($saranaStats->drainase_perencanaan ?? 0),
            'total_tervalidasi'    => (int)($saranaStats->total_tervalidasi ?? 0),
            'total_pending'        => (int)($saranaStats->total_pending ?? 0),
            'kondisi_baik'         => (int)($saranaStats->kondisi_baik ?? 0),
            'kondisi_rusak'        => (int)($saranaStats->kondisi_rusak ?? 0),
        ];
    }

    // =========================================================================
    // KECAMATAN
    // =========================================================================

    public function getKecamatanList() {
        $sql = "SELECT k.id, k.id_kec, k.nama_kecamatan, k.polygon_coordinates, k.luas_m2, k.deskripsi, k.created_at,
                       (SELECT COUNT(*) FROM psu_desa d WHERE d.id_kec = k.id_kec) AS total_desa,
                       (SELECT COUNT(*) FROM psu_sarana s 
                        INNER JOIN psu_desa d ON s.desa_id = d.id_desa 
                        WHERE d.id_kec = k.id_kec) AS total_sarana
                FROM psu_kecamatan k
                ORDER BY k.nama_kecamatan ASC";
        return $this->db->query($sql)->result();
    }

    public function getKecamatanById($idKec, $forUpdate = false) {
        $sql = 'SELECT * FROM psu_kecamatan WHERE id_kec = ?';
        return $this->db->query($sql . ($forUpdate ? ' FOR UPDATE' : ''), [$idKec])->row();
    }

    public function getMasterKecamatanList() {
        return $this->db->order_by('nama_kecamatan', 'ASC')->get('kecamatan')->result();
    }

    public function getMasterDesaList($idKec = null, $excludeExisting = false) {
        $this->db->select('d.*')
                 ->from('desa d');

        if (!empty($idKec)) {
            $this->db->where('d.id_kec', (int)$idKec);
        }

        if ($excludeExisting) {
            $subSql = "NOT EXISTS (
                SELECT 1 FROM psu_desa pd 
                WHERE (pd.id_desa = d.id_desa OR LOWER(TRIM(pd.nama_desa)) = LOWER(TRIM(d.nama_desa)))";
            if (!empty($idKec)) {
                $subSql .= " AND (pd.id_kec = " . (int)$idKec . " OR pd.id_kec = 0 OR d.id_kec = 0)";
            }
            $subSql .= ")";
            $this->db->where($subSql, null, false);
        }

        return $this->db->order_by('d.nama_desa', 'ASC')->get()->result();
    }

    public function saveKecamatan($data) {
        $existing = $this->db->where('id_kec', $data['id_kec'])->get('psu_kecamatan')->row();
        if ($existing) {
            return $this->updateKecamatan($data['id_kec'], $data) ? $existing->id : false;
        } else {
            return $this->db->insert('psu_kecamatan', $data) ? $this->db->insert_id() : false;
        }
    }

    public function insertKecamatan($data) {
        return $this->db->insert('psu_kecamatan', $data);
    }

    public function updateKecamatan($idKec, $data) {
        return $this->db->where('id_kec', $idKec)->update('psu_kecamatan', $data);
    }

    public function deleteKecamatan($idKec) {
        $desa = $this->db->query('SELECT id FROM psu_desa WHERE id_kec = ? LIMIT 1 FOR UPDATE', [$idKec])->row();
        if ($desa) {
            return false;
        }
        return $this->db->where('id_kec', $idKec)->delete('psu_kecamatan') && $this->db->affected_rows() === 1;
    }

    // =========================================================================
    // DESA
    // =========================================================================

    public function getDesaList($idKec = null) {
        $sql = "SELECT d.id, d.id_kec, d.nama_kecamatan, d.id_desa, d.nama_desa, d.polygon_coordinates, d.luas_m2, d.deskripsi, d.created_at,
                       (SELECT COUNT(*) FROM psu_sarana s WHERE s.desa_id = d.id_desa) AS total_sarana,
                       (SELECT COUNT(*) FROM psu_sarana s WHERE s.desa_id = d.id_desa AND s.jenis_sarana = 'JALAN') AS total_jalan,
                       (SELECT COUNT(*) FROM psu_sarana s WHERE s.desa_id = d.id_desa AND s.jenis_sarana = 'DRAINASE') AS total_drainase
                FROM psu_desa d ";
        
        if ($idKec !== null && $idKec !== '') {
            $sql .= "WHERE d.id_kec = " . (int)$idKec . " ";
        }
        $sql .= "ORDER BY d.nama_desa ASC";

        return $this->db->query($sql)->result();
    }

    public function getKomersilWithDelineasi($desaId = null) {
        $this->db->select('k.id, k.nama_perumahan, k.alamat, k.id_desa, k.id_kec, k.delineasi')
            ->from('komersil k')
            ->join('psu_desa d', 'd.id_desa = k.id_desa')
            ->where("TRIM(k.delineasi) != ''", null, false)
            ->order_by('k.nama_perumahan', 'ASC');
        if ($desaId !== null) {
            $this->db->where('d.id_desa', (int)$desaId);
        }
        return $this->db->get()->result();
    }

    public function getDesaById($idDesa, $forUpdate = false) {
        $sql = 'SELECT * FROM psu_desa WHERE id_desa = ?';
        return $this->db->query($sql . ($forUpdate ? ' FOR UPDATE' : ''), [$idDesa])->row();
    }

    public function saveDesa($data) {
        $existing = $this->db->where('id_desa', $data['id_desa'])->get('psu_desa')->row();
        if ($existing) {
            return $this->updateDesa($data['id_desa'], $data) ? $existing->id : false;
        } else {
            return $this->db->insert('psu_desa', $data) ? $this->db->insert_id() : false;
        }
    }

    public function insertDesa($data) {
        return $this->db->insert('psu_desa', $data);
    }

    public function updateDesa($id, $data) {
        return $this->db->where('id_desa', $id)->update('psu_desa', $data);
    }

    public function deleteDesa($id) {
        $sarana = $this->db->query('SELECT id FROM psu_sarana WHERE desa_id = ? LIMIT 1 FOR UPDATE', [$id])->row();
        if ($sarana) {
            return false;
        }
        return $this->db->where('id_desa', $id)->delete('psu_desa') && $this->db->affected_rows() === 1;
    }

    // =========================================================================
    // SARANA (JALAN & DRAINASE)
    // =========================================================================

    public function getSaranaList($jenis = null, $idKec = null, $idDesa = null, $kondisi = null) {
        $this->db->select("s.*, 
                           COALESCE(d.nama_desa, '-') AS nama_desa, 
                           COALESCE(d.id_kec, 0) AS id_kec,
                           COALESCE(k.nama_kecamatan, d.nama_kecamatan, '-') AS nama_kecamatan,
                           km.nama_perumahan");
        $this->db->from('psu_sarana s');
        $this->db->join('psu_desa d', 's.desa_id = d.id_desa', 'left');
        $this->db->join('psu_kecamatan k', 'd.id_kec = k.id_kec', 'left');
        $this->db->join('komersil km', 's.komersil_id = km.id', 'left');

        if (!empty($jenis)) {
            $this->db->where('s.jenis_sarana', strtoupper($jenis));
        }

        if (!empty($idKec)) {
            $this->db->where('d.id_kec', (int)$idKec);
        }

        if (!empty($idDesa)) {
            $this->db->where('d.id_desa', (int)$idDesa);
        }

        if (!empty($kondisi)) {
            $this->db->where('s.kondisi', $kondisi);
        }

        $this->db->group_by('s.id');
        $this->db->order_by('s.id', 'DESC');
        return $this->db->get()->result();
    }

    public function getSaranaById($id) {
        $this->db->select("s.*, 
                           COALESCE(d.nama_desa, '-') AS nama_desa, 
                           COALESCE(d.id_kec, 0) AS id_kec,
                           COALESCE(k.nama_kecamatan, d.nama_kecamatan, '-') AS nama_kecamatan,
                           km.nama_perumahan");
        $this->db->from('psu_sarana s');
        $this->db->join('psu_desa d', 's.desa_id = d.id_desa', 'left');
        $this->db->join('psu_kecamatan k', 'd.id_kec = k.id_kec', 'left');
        $this->db->join('komersil km', 's.komersil_id = km.id', 'left');
        $this->db->where('s.id', $id);
        return $this->db->get()->row();
    }

    public function lockSarana($ids) {
        $result = $this->db->query(
            'SELECT * FROM psu_sarana WHERE id IN ? ORDER BY id FOR UPDATE',
            [array_values($ids)]
        );
        if (!$result) {
            throw new RuntimeException('Gagal mengunci data sarana.');
        }
        return array_column($result->result(), null, 'id');
    }

    public function saveSarana($data) {
        if (!empty($data['id'])) {
            $id = $data['id'];
            unset($data['id']);
            return $this->updateSarana($id, $data) ? $id : false;
        } else {
            return $this->db->insert('psu_sarana', $data) ? $this->db->insert_id() : false;
        }
    }

    public function insertSarana($data) {
        return $this->db->insert('psu_sarana', $data);
    }

    public function updateSarana($id, $data) {
        return $this->db->where('id', $id)->update('psu_sarana', $data);
    }

    public function deleteSarana($id) {
        return $this->db->where('sarana_id', $id)->delete('psu_sarana_riwayat')
            && $this->db->where('id', $id)->delete('psu_sarana')
            && $this->db->affected_rows() === 1;
    }

    public function validateSarana($id, $validasi = 1) {
        return $this->db->where('id', $id)->update('psu_sarana', ['validasi' => (int)$validasi]);
    }

    // =========================================================================
    // RIWAYAT PENANGANAN / INTERVENSI SARANA (ROAD/DRAIN LIFECYCLE)
    // =========================================================================

    /**
     * Otomatis membuat data riwayat awal (baseline) jika riwayat masih kosong
     */
    public function autoSeedInitialRiwayat($saranaId) {
        $count = $this->db->where('sarana_id', $saranaId)->count_all_results('psu_sarana_riwayat');
        if ($count === 0) {
            $sarana = $this->getSaranaById($saranaId);
            if ($sarana && (!empty($sarana->tahun_bangun) || !empty($sarana->kondisi_eksisting))) {
                $isBelum = (stripos($sarana->kondisi_eksisting, 'belum') !== false);
                $kegiatan = $isBelum ? 'Kondisi Awal (Belum Dibangun)' : 'Pembangunan Awal';
                $this->db->insert('psu_sarana_riwayat', [
                    'sarana_id'          => $saranaId,
                    'tahun'              => !empty($sarana->tahun_bangun) ? $sarana->tahun_bangun : date('Y', strtotime($sarana->created_at ?: 'now')),
                    'kegiatan'           => $kegiatan,
                    'kondisi_eksisting'  => $sarana->kondisi_eksisting,
                    'jenis_jalan'        => $sarana->jenis_jalan,
                    'ketebalan'          => $sarana->ketebalan ?? '',
                    'tipe_saluran'       => $sarana->tipe_saluran ?? '',
                    'jenis_saluran'      => $sarana->jenis_saluran ?? '',
                    'kondisi'            => $sarana->kondisi,
                    'sumber_dana'        => $sarana->sumber_dana,
                    'status_asset'       => $sarana->status_asset ?? 'Perencanaan',
                    'jumlah_dana'        => $sarana->jumlah_dana ?? 0,
                    'keterangan'         => $sarana->keterangan ?: 'Data awal dari inventarisasi fisik sarana',
                    'foto'               => $sarana->foto,
                    'user_id'            => $sarana->user_id,
                    'created_at'         => $sarana->created_at ?: date('Y-m-d H:i:s')
                ]);
            }
        }
    }

    /**
     * Mengambil seluruh riwayat penanganan untuk sarana tertentu
     */
    public function getRiwayatBySarana($saranaId) {
        $riwayatList = $this->db->select("r.*, 
                                          COALESCE(p.kode_paket, r.kode_paket) as kode_paket,
                                          COALESCE(p.nama_paket, r.nama_paket) as nama_paket,
                                          COALESCE(p.pagu_anggaran, r.total_dana_paket, r.jumlah_dana) as total_dana_paket,
                                          p.nilai_kontrak,
                                          p.nomor_kontrak,
                                          p.tanggal_kontrak,
                                          p.penyedia_jasa,
                                          p.waktu_pelaksanaan,
                                          p.konsultan_pengawas")
                                ->from('psu_sarana_riwayat r')
                                ->join('psu_paket p', '(r.paket_id = p.id OR (r.kode_paket IS NOT NULL AND r.kode_paket = p.kode_paket))', 'left')
                                ->where('r.sarana_id', $saranaId)
                                ->order_by('r.tahun', 'DESC')
                                ->order_by('r.id', 'DESC')
                                ->get()
                                ->result();

        foreach ($riwayatList as $r) {
            $r->related_sarana_list = [];
            if (!empty($r->related_sarana_id)) {
                $ids = array_filter(array_map('intval', explode(',', $r->related_sarana_id)));
                if (!empty($ids)) {
                    $r->related_sarana_list = $this->db->select("s.id, s.nama_sarana, s.jenis_sarana, s.desa_id, s.panjang_meter, s.panjang_penanganan, s.kondisi_eksisting, s.kondisi, s.status_asset, COALESCE(d.nama_desa, '-') as nama_desa")
                                                      ->from('psu_sarana s')
                                                      ->join('psu_desa d', 's.desa_id = d.id_desa', 'left')
                                                      ->where_in('s.id', $ids)
                                                      ->get()
                                                      ->result();
                }
            }
        }

        return $riwayatList;
    }

    /**
     * Mengambil data riwayat perencanaan terbaru untuk sarana tertentu
     */
    public function getLatestRiwayatPerencanaan($saranaId) {
        return $this->db->select("r.*, 
                                  COALESCE(p.kode_paket, r.kode_paket) as kode_paket,
                                  COALESCE(p.nama_paket, r.nama_paket) as nama_paket,
                                  COALESCE(p.pagu_anggaran, r.total_dana_paket, r.jumlah_dana) as total_dana_paket,
                                  p.nilai_kontrak,
                                  p.nomor_kontrak,
                                  p.tanggal_kontrak,
                                  p.penyedia_jasa,
                                  p.waktu_pelaksanaan,
                                  p.konsultan_pengawas")
                        ->from('psu_sarana_riwayat r')
                        ->join('psu_paket p', '(r.paket_id = p.id OR (r.kode_paket IS NOT NULL AND r.kode_paket = p.kode_paket))', 'left')
                        ->where('r.sarana_id', (int)$saranaId)
                        ->group_start()
                            ->where('r.status_asset', 'Perencanaan')
                            ->or_like('r.kegiatan', '[PERENCANAAN]')
                            ->or_like('r.kode_paket', 'RENC-')
                            ->or_where('p.status_tahap', 'perencanaan')
                        ->group_end()
                        ->order_by('r.id', 'DESC')
                        ->limit(1)
                        ->get()
                        ->row();
    }

    /**
     * Menghitung jarak geodesik antar dua titik lat/long (dalam meter) menggunakan formula Haversine
     */
    public static function haversineDistance($lon1, $lat1, $lon2, $lat2) {
        $earthRadius = 6371000; // meters
        $dLat = deg2rad((float)$lat2 - (float)$lat1);
        $dLon = deg2rad((float)$lon2 - (float)$lon1);
        $a = sin($dLat / 2) * sin($dLat / 2) +
             cos(deg2rad((float)$lat1)) * cos(deg2rad((float)$lat2)) *
             sin($dLon / 2) * sin($dLon / 2);
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        return $earthRadius * $c;
    }

    /**
     * Memecah deretan koordinat polyline secara presisi pada meter tertentu (Otomatis Geodesic Split)
     * Format coords: array of [[lon, lat], [lon, lat], ...]
     * Direction: 'pangkal' (mulai dari STA 0) atau 'ujung' (mulai dari STA Akhir mundur)
     */
    public static function splitPolylineGeodesic($coords, $targetMeters, $direction = 'pangkal') {
        if (!is_array($coords) || count($coords) < 2) {
            return [
                'tertangani'        => $coords,
                'sisa'              => $coords,
                'length_tertangani' => (float)$targetMeters,
                'length_sisa'       => 0
            ];
        }

        $targetMeters = (float)$targetMeters;
        $direction = strtolower(trim((string)$direction));

        if ($direction === 'ujung') {
            $revCoords = array_reverse($coords);
            $res = self::splitPolylineGeodesic($revCoords, $targetMeters, 'pangkal');
            return [
                'tertangani'        => array_values(array_reverse($res['tertangani'])),
                'sisa'              => array_values(array_reverse($res['sisa'])),
                'length_tertangani' => $res['length_tertangani'],
                'length_sisa'       => $res['length_sisa']
            ];
        }

        $totalDist = 0;
        $segDists = [];
        $count = count($coords);
        for ($i = 0; $i < $count - 1; $i++) {
            $d = self::haversineDistance($coords[$i][0], $coords[$i][1], $coords[$i + 1][0], $coords[$i + 1][1]);
            $segDists[] = $d;
            $totalDist += $d;
        }

        if ($targetMeters <= 0) {
            return [
                'tertangani'        => [$coords[0]],
                'sisa'              => $coords,
                'length_tertangani' => 0,
                'length_sisa'       => round($totalDist, 1)
            ];
        }

        if ($targetMeters >= $totalDist) {
            return [
                'tertangani'        => $coords,
                'sisa'              => [end($coords)],
                'length_tertangani' => round($totalDist, 1),
                'length_sisa'       => 0
            ];
        }

        $accum = 0;
        for ($i = 0; $i < count($segDists); $i++) {
            $d = $segDists[$i];
            if (($accum + $d) >= $targetMeters) {
                $rem = $targetMeters - $accum;
                $t = $d > 0 ? ($rem / $d) : 0;
                $pA = $coords[$i];
                $pB = $coords[$i + 1];

                $splitLon = (float)$pA[0] + $t * ((float)$pB[0] - (float)$pA[0]);
                $splitLat = (float)$pA[1] + $t * ((float)$pB[1] - (float)$pA[1]);
                $pSplit = [$splitLon, $splitLat];

                // Part 1: from start up to index $i, then $pSplit
                $part1 = array_slice($coords, 0, $i + 1);
                $part1[] = $pSplit;

                // Part 2: $pSplit, then from index $i + 1 to end
                $part2 = [$pSplit];
                $remainingPoints = array_slice($coords, $i + 1);
                foreach ($remainingPoints as $pt) {
                    $part2[] = $pt;
                }

                $len1 = round($targetMeters, 1);
                $len2 = round($totalDist - $targetMeters, 1);

                return [
                    'tertangani'        => array_values($part1),
                    'sisa'              => array_values($part2),
                    'length_tertangani' => $len1,
                    'length_sisa'       => $len2
                ];
            }
            $accum += $d;
        }

        return [
            'tertangani'        => $coords,
            'sisa'              => [end($coords)],
            'length_tertangani' => round($totalDist, 1),
            'length_sisa'       => 0
        ];
    }

    /**
     * Memecah deretan koordinat polyline di bagian tengah (3-segmen split: Sisa Awal, Tertangani Tengah, Sisa Akhir)
     * Format coords: array of [[lon, lat], [lon, lat], ...]
     * $startMeters: titik mulai pengerjaan dari pangkal (STA 0)
     * $targetMeters: panjang fisik yang dikerjakan
     */
    public static function splitPolylineMiddleGeodesic($coords, $startMeters, $targetMeters) {
        if (!is_array($coords) || count($coords) < 2) {
            return [
                'sisa_awal'         => [],
                'tertangani'        => $coords,
                'sisa_akhir'        => [],
                'length_sisa_awal'  => 0,
                'length_tertangani' => (float)$targetMeters,
                'length_sisa_akhir' => 0
            ];
        }

        $totalDist = 0;
        $count = count($coords);
        for ($i = 0; $i < $count - 1; $i++) {
            $totalDist += self::haversineDistance($coords[$i][0], $coords[$i][1], $coords[$i + 1][0], $coords[$i + 1][1]);
        }

        $startMeters = max(0, (float)$startMeters);
        $targetMeters = max(0, (float)$targetMeters);

        // Jika startMeters <= 0.1, sama dengan penanganan dari pangkal (2 segmen)
        if ($startMeters <= 0.1) {
            $res = self::splitPolylineGeodesic($coords, $targetMeters, 'pangkal');
            return [
                'sisa_awal'         => [],
                'tertangani'        => $res['tertangani'],
                'sisa_akhir'        => $res['sisa'],
                'length_sisa_awal'  => 0,
                'length_tertangani' => $res['length_tertangani'],
                'length_sisa_akhir' => $res['length_sisa']
            ];
        }

        // Jika target sampai ujung ruas atau melebihi, sisa akhir = 0 (2 segmen)
        if (($startMeters + $targetMeters) >= ($totalDist - 0.1)) {
            $res = self::splitPolylineGeodesic($coords, $startMeters, 'pangkal');
            return [
                'sisa_awal'         => $res['tertangani'],
                'tertangani'        => $res['sisa'],
                'sisa_akhir'        => [],
                'length_sisa_awal'  => $res['length_tertangani'],
                'length_tertangani' => $res['length_sisa'],
                'length_sisa_akhir' => 0
            ];
        }

        // Kasus 3-Segmen murni (Sisa Awal, Tertangani di Tengah, Sisa Akhir)
        // Tahap 1: Potong di titik startMeters
        $cut1 = self::splitPolylineGeodesic($coords, $startMeters, 'pangkal');
        $sisaAwal = $cut1['tertangani'];
        $restCoords = $cut1['sisa'];

        // Tahap 2: Potong sisa garis di targetMeters
        $cut2 = self::splitPolylineGeodesic($restCoords, $targetMeters, 'pangkal');
        $tertangani = $cut2['tertangani'];
        $sisaAkhir = $cut2['sisa'];

        $lenAwal = round($startMeters, 1);
        $lenTertangani = round($targetMeters, 1);
        $lenAkhir = round(max(0, $totalDist - ($startMeters + $targetMeters)), 1);

        return [
            'sisa_awal'         => array_values($sisaAwal),
            'tertangani'        => array_values($tertangani),
            'sisa_akhir'        => array_values($sisaAkhir),
            'length_sisa_awal'  => $lenAwal,
            'length_tertangani' => $lenTertangani,
            'length_sisa_akhir' => $lenAkhir
        ];
    }

    /**
     * Mengambil daftar kandidat sarana lain dalam desa / kecamatan yang sama untuk relasi 1 paket DPA
     */
    public function getSaranaCandidatesForRelation($saranaId) {
        $sarana = $this->getSaranaById($saranaId);
        if (!$sarana) return [];

        $desaId = (int)($sarana->desa_id ?: 0);
        $idKec = 0;
        if (!empty($sarana->id_kec)) {
            $idKec = (int)$sarana->id_kec;
        } else {
            $desaObj = $this->getDesaById($desaId);
            if ($desaObj) {
                $idKec = (int)$desaObj->id_kec;
            }
        }

        $this->db->select("s.id, s.nama_sarana, s.jenis_sarana, s.rt, s.rw, s.panjang_meter, s.lebar_meter, s.panjang_penanganan, s.lebar_penanganan, s.luas_m2, s.kondisi_eksisting, s.kondisi, s.status_asset, s.kode_paket, s.nama_paket, s.desa_id, s.validasi, s.user_id, s.koordinat_polyline, COALESCE(d.nama_desa, '-') as nama_desa")
                 ->from('psu_sarana s')
                 ->join('psu_desa d', 's.desa_id = d.id_desa', 'left')
                 ->where('s.id !=', (int)$saranaId);

        // Hanya tampilkan sarana dalam desa yang sama
        if ($desaId > 0) {
            $this->db->where('s.desa_id', $desaId);
        } elseif ($idKec > 0) {
            $this->db->where('d.id_kec', $idKec);
        }

        $this->db->order_by('d.nama_desa', 'ASC');
        $this->db->order_by('s.nama_sarana', 'ASC');
        return $this->db->get()->result();
    }

    /**
     * Mengambil data seluruh riwayat yang terikat dalam satu kode paket
     */
    public function getRiwayatByKodePaket($kodePaket) {
        if (empty($kodePaket)) return [];
        $codes = [$kodePaket];
        if (str_starts_with($kodePaket, 'RENC-')) {
            $codes[] = 'PKT-' . substr($kodePaket, 5);
        } elseif (str_starts_with($kodePaket, 'PKT-')) {
            $codes[] = 'RENC-' . substr($kodePaket, 4);
        }
        return $this->db->where_in('kode_paket', $codes)
                        ->order_by('id', 'DESC')
                        ->get('psu_sarana_riwayat')
                        ->result();
    }

    public function lockPaket($paketId = null, $kodePaket = null) {
        if ($paketId) {
            $paket = $this->db->query('SELECT * FROM psu_paket WHERE id = ? FOR UPDATE', [$paketId])->row();
            if ($paket) {
                return $paket;
            }
        }
        return $kodePaket
            ? $this->db->query('SELECT * FROM psu_paket WHERE kode_paket = ? FOR UPDATE', [$kodePaket])->row()
            : null;
    }

    public function getPaketMembersForUpdate($paket) {
        return $this->db->query(
            'SELECT * FROM psu_sarana_riwayat
             WHERE paket_id = ? OR ((paket_id IS NULL OR paket_id = 0) AND kode_paket = ?)
             ORDER BY id DESC FOR UPDATE',
            [$paket->id, $paket->kode_paket]
        )->result();
    }

    public function getCurrentPaketForSarana($saranaId) {
        return $this->db->query(
            'SELECT r.*, p.id AS current_paket_id, p.kode_paket AS current_kode_paket,
                    p.nama_paket AS current_nama_paket, p.status_tahap AS current_tahap
             FROM psu_sarana_riwayat r
             LEFT JOIN psu_paket p ON p.id = r.paket_id
                OR ((r.paket_id IS NULL OR r.paket_id = 0) AND p.kode_paket = r.kode_paket)
             WHERE r.sarana_id = ?
             ORDER BY (p.id IS NOT NULL) DESC, r.id DESC LIMIT 1 FOR UPDATE',
            [$saranaId]
        )->row();
    }

    /**
     * Mengambil 1 data riwayat penanganan berdasarkan id riwayat
     */
    public function getRiwayatById($id, $forUpdate = false) {
        $sql = 'SELECT * FROM psu_sarana_riwayat WHERE id = ?';
        return $this->db->query($sql . ($forUpdate ? ' FOR UPDATE' : ''), [$id])->row();
    }

    /**
     * Menambahkan data riwayat penanganan baru
     */
    public function addRiwayat($data) {
        $this->autoSeedInitialRiwayat($data['sarana_id']);
        return $this->db->insert('psu_sarana_riwayat', $data) ? $this->db->insert_id() : false;
    }

    /**
     * Memperbarui data riwayat penanganan
     */
    public function updateRiwayat($id, $data) {
        return $this->db->where('id', $id)->update('psu_sarana_riwayat', $data);
    }

    /**
     * Mendapatkan riwayat "aktif" yang di-link ke kondisi terkini sarana.
     * Logika:
     *  - Jika ada riwayat REALISASI (status_asset != 'Perencanaan' dan bukan kegiatan perencanaan) → ambil yang id TERBESAR (terbaru)
     *  - Jika hanya ada riwayat PERENCANAAN → ambil yang id TERKECIL (pertama/awal)
     *  - Jika tidak ada riwayat → return null
     */
    public function getActiveRiwayat($saranaId) {
        // Cek apakah ada riwayat realisasi (bukan perencanaan)
        $realisasi = $this->db->select('id')
                              ->from('psu_sarana_riwayat')
                              ->where('sarana_id', (int)$saranaId)
                              ->where('status_asset !=', 'Perencanaan')
                              ->where("(kegiatan NOT LIKE '%[PERENCANAAN]%' OR kegiatan IS NULL)", null, false)
                              ->order_by('id', 'DESC')
                              ->limit(1)
                              ->get()
                              ->row();

        if ($realisasi) {
            // Ada realisasi → ambil riwayat terakhir (terbaru, id terbesar)
            return $this->db->where('id', (int)$realisasi->id)->get('psu_sarana_riwayat')->row();
        }

        // Hanya perencanaan atau awal → ambil riwayat pertama (id terkecil)
        $first = $this->db->select('id')
                          ->from('psu_sarana_riwayat')
                          ->where('sarana_id', (int)$saranaId)
                          ->order_by('id', 'ASC')
                          ->limit(1)
                          ->get()
                          ->row();

        if ($first) {
            return $this->db->where('id', (int)$first->id)->get('psu_sarana_riwayat')->row();
        }

        return null;
    }

    /**
     * Sinkronisasi field kondisi dari sarana ke riwayat aktifnya.
     * Dipanggil setelah edit kondisi sarana agar riwayat yang ter-link juga terupdate.
     */
    public function syncKondisiToActiveRiwayat($saranaId, $kondisiData) {
        $aktif = $this->getActiveRiwayat($saranaId);
        if (!$aktif) return false;

        // Field yang di-sync: hanya field kondisi eksisting (bukan paket/keuangan)
        $updateData = [];
        $allowedFields = ['kondisi_eksisting', 'jenis_jalan', 'ketebalan', 'tipe_saluran', 'jenis_saluran', 'kondisi', 'keterangan'];
        foreach ($allowedFields as $field) {
            if (array_key_exists($field, $kondisiData)) {
                $updateData[$field] = $kondisiData[$field];
            }
        }

        if (!empty($updateData)) {
            return $this->db->where('id', (int)$aktif->id)->update('psu_sarana_riwayat', $updateData);
        }
        return false;
    }

    /**
     * Menghapus 1 data riwayat penanganan
     */
    public function deleteRiwayat($id) {
        return $this->db->where('id', $id)->delete('psu_sarana_riwayat') && $this->db->affected_rows() === 1;
    }

    public function getSaranaByDesa($desaId, $jenis = null) {
        $this->db->select("s.*, 
                           COALESCE(d.nama_desa, '-') AS nama_desa, 
                           COALESCE(d.id_kec, 0) AS id_kec,
                           COALESCE(k.nama_kecamatan, d.nama_kecamatan, '-') AS nama_kecamatan,
                           km.nama_perumahan");
        $this->db->from('psu_sarana s');
        $this->db->join('psu_desa d', 's.desa_id = d.id_desa', 'left');
        $this->db->join('psu_kecamatan k', 'd.id_kec = k.id_kec', 'left');
        $this->db->join('komersil km', 's.komersil_id = km.id', 'left');

        $this->db->where('s.desa_id', (int)$desaId);

        if (!empty($jenis)) {
            $this->db->where('s.jenis_sarana', strtoupper($jenis));
        }

        $this->db->order_by('s.jenis_sarana', 'ASC');
        $this->db->group_by('s.id');
        $this->db->order_by('s.id', 'DESC');
        return $this->db->get()->result();
    }

    public function getSummaryStatsByDesa($desaId) {
        $sql = "
            SELECT 
                COUNT(*) AS total_sarana,
                SUM(CASE WHEN s.jenis_sarana = 'JALAN' THEN 1 ELSE 0 END) AS total_jalan,
                SUM(CASE WHEN s.jenis_sarana = 'JALAN' THEN s.panjang_meter ELSE 0 END) AS panjang_jalan,
                SUM(CASE WHEN s.jenis_sarana = 'JALAN' AND TRIM(s.status_asset) = 'Aset Pemda' THEN 1 ELSE 0 END) AS jalan_aset_pemda,
                SUM(CASE WHEN s.jenis_sarana = 'JALAN' AND TRIM(s.status_asset) = 'Aset Lainnya' THEN 1 ELSE 0 END) AS jalan_aset_lainnya,
                SUM(CASE WHEN s.jenis_sarana = 'JALAN' AND (TRIM(s.status_asset) = 'Perencanaan' OR TRIM(s.status_asset) = 'Rencana') THEN 1 ELSE 0 END) AS jalan_perencanaan,
                SUM(CASE WHEN s.jenis_sarana = 'DRAINASE' THEN 1 ELSE 0 END) AS total_drainase,
                SUM(CASE WHEN s.jenis_sarana = 'DRAINASE' THEN s.panjang_meter ELSE 0 END) AS panjang_drainase,
                SUM(CASE WHEN s.jenis_sarana = 'DRAINASE' AND TRIM(s.status_asset) = 'Aset Pemda' THEN 1 ELSE 0 END) AS drainase_aset_pemda,
                SUM(CASE WHEN s.jenis_sarana = 'DRAINASE' AND TRIM(s.status_asset) = 'Aset Lainnya' THEN 1 ELSE 0 END) AS drainase_aset_lainnya,
                SUM(CASE WHEN s.jenis_sarana = 'DRAINASE' AND (TRIM(s.status_asset) = 'Perencanaan' OR TRIM(s.status_asset) = 'Rencana') THEN 1 ELSE 0 END) AS drainase_perencanaan,
                SUM(CASE WHEN s.validasi = 1 THEN 1 ELSE 0 END) AS total_tervalidasi,
                SUM(CASE WHEN s.validasi = 0 THEN 1 ELSE 0 END) AS total_pending,
                SUM(CASE WHEN s.kondisi = 'Baik' THEN 1 ELSE 0 END) AS kondisi_baik,
                SUM(CASE WHEN s.kondisi LIKE '%Rusak%' THEN 1 ELSE 0 END) AS kondisi_rusak
            FROM psu_sarana s
            LEFT JOIN psu_desa d ON s.desa_id = d.id_desa
            WHERE d.id = " . (int)$desaId . " OR d.id_desa = " . (int)$desaId . " OR s.desa_id = " . (int)$desaId;
        $row = $this->db->query($sql)->row();

        return [
            'total_sarana'         => (int)($row->total_sarana ?? 0),
            'total_jalan'          => (int)($row->total_jalan ?? 0),
            'panjang_jalan'        => (float)($row->panjang_jalan ?? 0),
            'jalan_aset_pemda'     => (int)($row->jalan_aset_pemda ?? 0),
            'jalan_aset_lainnya'   => (int)($row->jalan_aset_lainnya ?? 0),
            'jalan_perencanaan'    => (int)($row->jalan_perencanaan ?? 0),
            'total_drainase'       => (int)($row->total_drainase ?? 0),
            'panjang_drainase'     => (float)($row->panjang_drainase ?? 0),
            'drainase_aset_pemda'  => (int)($row->drainase_aset_pemda ?? 0),
            'drainase_aset_lainnya'=> (int)($row->drainase_aset_lainnya ?? 0),
            'drainase_perencanaan' => (int)($row->drainase_perencanaan ?? 0),
            'total_tervalidasi'    => (int)($row->total_tervalidasi ?? 0),
            'total_pending'        => (int)($row->total_pending ?? 0),
            'kondisi_baik'         => (int)($row->kondisi_baik ?? 0),
            'kondisi_rusak'        => (int)($row->kondisi_rusak ?? 0),
        ];
    }

    // =========================================================================
    // GEOJSON FOR LEAFLET / WEBGIS
    // =========================================================================

    public static function validPsuPolygon($points) {
        require_once __DIR__ . '/../helpers/psu_geometry_helper.php';
        return psuValidPolygon($points);
    }

    public static function psuPolylineType($coords) {
        require_once __DIR__ . '/../helpers/psu_geometry_helper.php';
        return psuPolylineType($coords);
    }

    public function getMapData($idKec = null, $idDesa = null, $jenis = null) {
        // 1. Ambil polygon Kecamatan
        $this->db->select('id_kec, nama_kecamatan, polygon_coordinates, luas_m2')
                 ->where('polygon_coordinates IS NOT NULL', null, false)
                 ->where('polygon_coordinates !=', '');
        if (!empty($idKec)) {
            $this->db->where('id_kec', (int)$idKec);
        }
        $kecQuery = $this->db->get('psu_kecamatan')->result();

        // 2. Ambil polygon Desa
        $this->db->select('d.id, d.id_desa, d.id_kec, d.nama_desa, d.nama_kecamatan, d.polygon_coordinates, d.luas_m2');
        $this->db->where('d.polygon_coordinates IS NOT NULL', null, false);
        $this->db->where('d.polygon_coordinates !=', '');
        if (!empty($idKec)) {
            $this->db->where('d.id_kec', (int)$idKec);
        }
        if (!empty($idDesa)) {
            $this->db->where('d.id_desa', (int)$idDesa);
        }
        $desaQuery = $this->db->get('psu_desa d')->result();

        // 3. Ambil polyline sarana
        $this->db->select("s.*, 
                           COALESCE(d.nama_desa, '-') AS nama_desa, 
                           COALESCE(d.id_kec, 0) AS id_kec,
                           COALESCE(k.nama_kecamatan, d.nama_kecamatan, '-') AS nama_kecamatan,
                           km.nama_perumahan");
        $this->db->from('psu_sarana s');
        $this->db->join('psu_desa d', 's.desa_id = d.id_desa', 'left');
        $this->db->join('psu_kecamatan k', 'd.id_kec = k.id_kec', 'left');
        $this->db->join('komersil km', 's.komersil_id = km.id', 'left');
        $this->db->where('s.koordinat_polyline IS NOT NULL', null, false);
        $this->db->where('s.koordinat_polyline !=', '');

        if (!empty($jenis)) {
            $this->db->where('s.jenis_sarana', strtoupper($jenis));
        }
        if (!empty($idKec)) {
            $this->db->where('d.id_kec', (int)$idKec);
        }
        if (!empty($idDesa)) {
            $this->db->where('s.desa_id', (int)$idDesa);
        }
        $saranaQuery = $this->db->get()->result();

        // Parse coordinates and format as GeoJSON Feature Collections
        $kecFeatures = [];
        foreach ($kecQuery as $k) {
            $coords = json_decode($k->polygon_coordinates, true);
            if (self::validPsuPolygon($coords)) {
                // Ensure polygon ring is closed
                if ($coords[0] !== end($coords)) {
                    $coords[] = $coords[0];
                }
                $kecFeatures[] = [
                    'type' => 'Feature',
                    'geometry' => [
                        'type' => 'Polygon',
                        'coordinates' => [$coords]
                    ],
                    'properties' => [
                        'id_kec' => $k->id_kec,
                        'nama_kecamatan' => $k->nama_kecamatan,
                        'luas_m2' => (float)$k->luas_m2,
                        'layer_type' => 'kecamatan'
                    ]
                ];
            }
        }

        $desaFeatures = [];
        foreach ($desaQuery as $d) {
            $coords = json_decode($d->polygon_coordinates, true);
            if (self::validPsuPolygon($coords)) {
                if ($coords[0] !== end($coords)) {
                    $coords[] = $coords[0];
                }
                $desaFeatures[] = [
                    'type' => 'Feature',
                    'geometry' => [
                        'type' => 'Polygon',
                        'coordinates' => [$coords]
                    ],
                    'properties' => [
                        'id' => $d->id,
                        'id_desa' => $d->id_desa,
                        'id_kec' => $d->id_kec,
                        'nama_desa' => $d->nama_desa,
                        'nama_kecamatan' => $d->nama_kecamatan,
                        'luas_m2' => (float)$d->luas_m2,
                        'layer_type' => 'desa'
                    ]
                ];
            }
        }

        $saranaFeatures = [];
        foreach ($saranaQuery as $s) {
            $coords = json_decode($s->koordinat_polyline, true);
            $geomType = self::psuPolylineType($coords);
            if ($geomType) {

                $fotoList = [];
                if (!empty($s->foto)) {
                    $decoded = json_decode($s->foto, true);
                    if (is_array($decoded)) {
                        foreach ($decoded as $f) {
                            $fotoList[] = base_url('apinew/images/' . ltrim($f, '/'));
                        }
                    } else if (is_string($s->foto)) {
                        $fotoList[] = base_url('apinew/images/' . ltrim($s->foto, '/'));
                    }
                }

                $saranaFeatures[] = [
                    'type' => 'Feature',
                    'geometry' => [
                        'type' => $geomType,
                        'coordinates' => $coords
                    ],
                    'properties' => [
                        'id'               => (int)$s->id,
                        'desa_id'          => (int)$s->desa_id,
                        'jenis_sarana'     => $s->jenis_sarana,
                        'nama_sarana'      => $s->nama_sarana,
                        'rt'               => $s->rt,
                        'rw'               => $s->rw,
                        'panjang_meter'    => (float)$s->panjang_meter,
                        'lebar_meter'      => (float)$s->lebar_meter,
                        'luas_m2'          => (float)$s->luas_m2,
                        'kondisi'          => $s->kondisi,
                        'kondisi_eksisting'=> $s->kondisi_eksisting,
                        'jenis_jalan'      => $s->jenis_jalan,
                        'ketebalan'        => $s->ketebalan ?? '',
                        'tipe_saluran'     => $s->tipe_saluran ?? '',
                        'jenis_saluran'    => $s->jenis_saluran,
                        'tahun_bangun'     => $s->tahun_bangun,
                        'sumber_dana'      => $s->sumber_dana,
                        'jumlah_dana'      => $s->jumlah_dana,
                        'keterangan'       => $s->keterangan,
                        'validasi'         => (int)$s->validasi,
                        'nama_desa'        => $s->nama_desa,
                        'nama_kecamatan'   => $s->nama_kecamatan,
                        'fotos'            => $fotoList,
                        'layer_type'       => strtolower($s->jenis_sarana)
                    ]
                ];
            }
        }

        return [
            'kecamatan' => [
                'type' => 'FeatureCollection',
                'features' => $kecFeatures
            ],
            'desa' => [
                'type' => 'FeatureCollection',
                'features' => $desaFeatures
            ],
            'sarana' => [
                'type' => 'FeatureCollection',
                'features' => $saranaFeatures
            ]
        ];
    }

    // =========================================================================
    // PAKET DPA & KEGIATAN PERKIM (PERENCANAAN & REALISASI PER TAHUN ANGGARAN)
    // =========================================================================

    /**
     * Mengambil daftar paket pekerjaan / kegiatan (Perencanaan & Realisasi) dari psu_paket
     */
    public function getPaketList($filters = []) {
        $this->db->select("p.*, 
                           p.id as paket_id,
                           COALESCE(p.pagu_anggaran, 0) as total_dana_paket,
                           r.id as riwayat_id,
                           r.sarana_id,
                           r.panjang_penanganan,
                           r.lebar_penanganan,
                           r.kondisi as kondisi_lapangan,
                           r.kondisi_eksisting as riwayat_kondisi_eksisting,
                           r.jenis_jalan as riwayat_jenis_jalan,
                           r.jenis_saluran as riwayat_jenis_saluran,
                           COALESCE(NULLIF(r.ketebalan, ''), s.ketebalan, '') as ketebalan,
                           COALESCE(NULLIF(r.tipe_saluran, ''), s.tipe_saluran, NULLIF(r.jenis_saluran, ''), s.jenis_saluran, '') as tipe_saluran,
                           COALESCE(NULLIF(r.jenis_saluran, ''), s.jenis_saluran, '') as jenis_saluran,
                           r.status_asset,
                           r.foto as riwayat_foto,
                           s.nama_sarana, 
                           s.jenis_sarana, 
                           s.desa_id, 
                           s.rt, 
                           s.rw, 
                           s.panjang_meter as panjang_asli, 
                           s.lebar_meter as lebar_asli, 
                           s.koordinat_polyline, 
                           COALESCE(d.nama_desa, '-') as nama_desa, 
                           COALESCE(d.id_kec, 0) as id_kec,
                           COALESCE(k.nama_kecamatan, d.nama_kecamatan, '-') as nama_kecamatan");
        $this->db->from('psu_paket p');
        $this->db->join('psu_sarana_riwayat r', '(r.paket_id = p.id OR (r.kode_paket IS NOT NULL AND r.kode_paket = p.kode_paket))', 'left');
        $this->db->join('psu_sarana s', 'r.sarana_id = s.id', 'left');
        $this->db->join('psu_desa d', 's.desa_id = d.id_desa', 'left');
        $this->db->join('psu_kecamatan k', 'd.id_kec = k.id_kec', 'left');

        if (!empty($filters['tahun'])) {
            $this->db->where('p.tahun', $filters['tahun']);
        }
        if (!empty($filters['sumber_dana'])) {
            $this->db->where('p.sumber_dana', $filters['sumber_dana']);
        }
        if (!empty($filters['status_tahap'])) {
            $this->db->where('p.status_tahap', $filters['status_tahap']);
        }
        if (!empty($filters['id_kec'])) {
            $this->db->where('d.id_kec', (int)$filters['id_kec']);
        }
        if (!empty($filters['id_desa'])) {
            $this->db->where('s.desa_id', (int)$filters['id_desa']);
        }

        $this->db->order_by('p.tahun', 'DESC');
        $this->db->order_by('p.id', 'DESC');
        $rows = $this->db->get()->result();

        $grouped = [];
        foreach ($rows as $row) {
            $pId = $row->paket_id;
            if (!isset($grouped[$pId])) {
                $grouped[$pId] = (object)[
                    'id'                 => (int)$row->paket_id,
                    'paket_id'           => (int)$row->paket_id,
                    'kode_paket'         => $row->kode_paket,
                    'nama_paket'         => $row->nama_paket,
                    'tahun'              => $row->tahun,
                    'kegiatan'           => $row->kegiatan,
                    'sumber_dana'        => $row->sumber_dana,
                    'status_tahap'       => $row->status_tahap,
                    'status_asset'       => ($row->status_tahap === 'perencanaan') ? 'Perencanaan' : 'Aset Pemda',
                    'pagu_anggaran'      => (float)$row->pagu_anggaran,
                    'total_dana_paket'   => (float)$row->pagu_anggaran,
                    'nilai_kontrak'      => (float)$row->nilai_kontrak,
                    'nomor_kontrak'      => $row->nomor_kontrak,
                    'tanggal_kontrak'    => $row->tanggal_kontrak,
                    'penyedia_jasa'      => $row->penyedia_jasa,
                    'waktu_pelaksanaan'  => $row->waktu_pelaksanaan,
                    'konsultan_pengawas' => $row->konsultan_pengawas,
                    'is_multi_aset'      => (int)$row->is_multi_aset,
                    'keterangan'         => $row->keterangan,
                    'items'              => [],
                    'desa_names'         => [],
                    'kecamatan_names'    => [],
                    'total_panjang'      => 0,
                    'total_luas'         => 0,
                    'fotos'              => [],
                    'jenis_sarana_list'  => [],
                    'lebar_list'         => [],
                    'ketebalan_list'     => [],
                    'tipe_saluran_list'  => [],
                    'jenis_sarana'       => 'JALAN',
                    'display_lebar'      => '-',
                    'display_ketebalan'  => '-',
                    'display_tipe_saluran' => '-'
                ];
            }

            if (!empty($row->sarana_id)) {
                $p = (float)($row->panjang_penanganan > 0 ? $row->panjang_penanganan : $row->panjang_asli);
                $l = (float)($row->lebar_penanganan > 0 ? $row->lebar_penanganan : $row->lebar_asli);
                $luas = round($p * $l, 2);

                $grouped[$pId]->total_panjang += $p;
                $grouped[$pId]->total_luas    += $luas;

                if (!empty($row->jenis_sarana)) {
                    $jsUpper = strtoupper(trim($row->jenis_sarana));
                    if (!in_array($jsUpper, $grouped[$pId]->jenis_sarana_list)) {
                        $grouped[$pId]->jenis_sarana_list[] = $jsUpper;
                    }
                }
                if ($l > 0) {
                    $lStr = number_format($l, 1, ',', '.');
                    if (!in_array($lStr, $grouped[$pId]->lebar_list)) {
                        $grouped[$pId]->lebar_list[] = $lStr;
                    }
                }
                $tebalRaw = trim($row->ketebalan ?? '');
                if ($tebalRaw !== '' && $tebalRaw !== '-') {
                    if (is_numeric($tebalRaw)) {
                        $tebalRaw .= ' cm';
                    }
                    if (!in_array($tebalRaw, $grouped[$pId]->ketebalan_list)) {
                        $grouped[$pId]->ketebalan_list[] = $tebalRaw;
                    }
                }
                $tipeSalRaw = trim($row->tipe_saluran ?? '');
                if (empty($tipeSalRaw) || $tipeSalRaw === '-') {
                    $tipeSalRaw = trim($row->riwayat_jenis_saluran ?? ($row->jenis_saluran ?? ''));
                }
                if (empty($tipeSalRaw) || $tipeSalRaw === '-') {
                    $tipeSalRaw = trim($row->riwayat_kondisi_eksisting ?? '');
                }
                if ($tipeSalRaw !== '' && $tipeSalRaw !== '-' && strtolower($tipeSalRaw) !== 'terbangun') {
                    if (!in_array($tipeSalRaw, $grouped[$pId]->tipe_saluran_list)) {
                        $grouped[$pId]->tipe_saluran_list[] = $tipeSalRaw;
                    }
                }

                if (!empty($row->nama_desa) && $row->nama_desa !== '-' && !in_array($row->nama_desa, $grouped[$pId]->desa_names)) {
                    $grouped[$pId]->desa_names[] = $row->nama_desa;
                }
                if (!empty($row->nama_kecamatan) && $row->nama_kecamatan !== '-' && !in_array($row->nama_kecamatan, $grouped[$pId]->kecamatan_names)) {
                    $grouped[$pId]->kecamatan_names[] = $row->nama_kecamatan;
                }

                if (!empty($row->riwayat_foto)) {
                    $dec = json_decode($row->riwayat_foto, true);
                    if (is_array($dec)) {
                        $grouped[$pId]->fotos = array_values(array_unique(array_merge($grouped[$pId]->fotos, $dec)));
                    } elseif (is_string($row->riwayat_foto)) {
                        if (!in_array($row->riwayat_foto, $grouped[$pId]->fotos)) {
                            $grouped[$pId]->fotos[] = $row->riwayat_foto;
                        }
                    }
                }

                $grouped[$pId]->items[] = $row;
            }
        }

        // Tentukan atribut ringkasan sarana & volume fisik untuk setiap paket
        foreach ($grouped as $pId => $pkg) {
            if (in_array('DRAINASE', $pkg->jenis_sarana_list)) {
                $pkg->jenis_sarana = 'DRAINASE';
            } elseif (in_array('JALAN', $pkg->jenis_sarana_list)) {
                $pkg->jenis_sarana = 'JALAN';
            } else {
                $checkText = strtolower(($pkg->kegiatan ?? '') . ' ' . ($pkg->nama_paket ?? ''));
                if (strpos($checkText, 'drainase') !== false || strpos($checkText, 'saluran') !== false || strpos($checkText, 'parit') !== false || strpos($checkText, 'gorong') !== false) {
                    $pkg->jenis_sarana = 'DRAINASE';
                } else {
                    $pkg->jenis_sarana = 'JALAN';
                }
            }

            $pkg->display_lebar = !empty($pkg->lebar_list) ? (implode(' / ', $pkg->lebar_list) . ' m') : '-';
            $pkg->display_ketebalan = !empty($pkg->ketebalan_list) ? implode(' / ', $pkg->ketebalan_list) : '-';
            $pkg->display_tipe_saluran = !empty($pkg->tipe_saluran_list) ? implode(' / ', $pkg->tipe_saluran_list) : '-';
        }

        // =========================================================================
        // SIKLUS HIDUP KEGIATAN: Perencanaan yang SUDAH Terealisasi
        //  1. Paket perencanaan yang sudah memiliki realisasi tidak dimunculkan lagi
        //     sebagai baris perencanaan terpisah (mencegah duplikasi data usulan).
        //  2. Data pagu & informasi perencanaan awal disematkan ke dalam paket realisasinya.
        // =========================================================================

        // Perencanaan dan realisasi menggunakan bagian kode yang sama.
        $realizedRows = $this->db->select('p.kode_paket, r.sarana_id')
            ->from('psu_paket p')
            ->join('psu_sarana_riwayat r', '(r.paket_id = p.id OR r.kode_paket = p.kode_paket)')
            ->where('p.status_tahap', 'realisasi')
            ->like('p.kode_paket', 'PKT-', 'after')
            ->get()->result();
        $realizedAssetsByPlan = [];
        foreach ($realizedRows as $row) {
            $realizedAssetsByPlan['RENC-' . strtoupper(substr($row->kode_paket, 4))][(int)$row->sarana_id] = true;
        }

        // C. Cari data perencanaan awal untuk paket realisasi di $grouped
        foreach ($grouped as $pId => $pkg) {
            if ($pkg->status_tahap === 'realisasi') {
                $planObj = null;

                // Cari dari pasangan RENC-
                if (!empty($pkg->kode_paket) && str_starts_with($pkg->kode_paket, 'PKT-')) {
                    $rencKey = 'RENC-' . substr($pkg->kode_paket, 4);
                    // Cek jika ada di $grouped
                    foreach ($grouped as $otherPkg) {
                        if ($otherPkg->kode_paket === $rencKey && $otherPkg->status_tahap === 'perencanaan'
                            && array_intersect(array_column($otherPkg->items, 'sarana_id'), array_column($pkg->items, 'sarana_id'))) {
                            $planObj = (object)[
                                'kode_paket'    => $otherPkg->kode_paket,
                                'nama_paket'    => $otherPkg->nama_paket,
                                'tahun'         => $otherPkg->tahun,
                                'pagu_anggaran' => (float)$otherPkg->pagu_anggaran,
                                'kegiatan'      => $otherPkg->kegiatan,
                                'sumber_dana'   => $otherPkg->sumber_dana,
                                'total_panjang' => (float)$otherPkg->total_panjang,
                                'total_luas'    => (float)$otherPkg->total_luas,
                            ];
                            break;
                        }
                    }
                    if (!$planObj) {
                        $rencDb = $pkg->items ? $this->db->select('p.*')->from('psu_paket p')
                            ->join('psu_sarana_riwayat r', '(r.paket_id = p.id OR r.kode_paket = p.kode_paket)')
                            ->where('p.kode_paket', $rencKey)
                            ->where('p.status_tahap', 'perencanaan')
                            ->where_in('r.sarana_id', array_unique(array_column($pkg->items, 'sarana_id')))
                            ->limit(1)->get()->row() : null;
                        if ($rencDb) {
                            $planObj = (object)[
                                'kode_paket'    => $rencDb->kode_paket,
                                'nama_paket'    => $rencDb->nama_paket,
                                'tahun'         => $rencDb->tahun,
                                'pagu_anggaran' => (float)$rencDb->pagu_anggaran,
                                'kegiatan'      => $rencDb->kegiatan,
                                'sumber_dana'   => $rencDb->sumber_dana,
                                'total_panjang' => 0,
                                'total_luas'    => 0,
                            ];
                        }
                    }
                }

                $pkg->perencanaan_awal = $planObj;
            }
        }

        $finalGrouped = [];
        foreach ($grouped as $pkg) {
            $realizedAssets = $realizedAssetsByPlan[strtoupper($pkg->kode_paket)] ?? [];
            if ($pkg->status_tahap === 'perencanaan' && $pkg->items && $realizedAssets) {
                $assetIds = array_column($pkg->items, 'sarana_id');
                if (!array_diff($assetIds, array_keys($realizedAssets))) {
                    continue;
                }
            }
            $finalGrouped[] = $pkg;
        }

        return $finalGrouped;
    }

    /**
     * Mengambil detail lengkap 1 paket beserta seluruh koordinat sarana untuk peta
     */
    public function getPaketDetail($kodeOrId) {
        if (empty($kodeOrId)) return null;

        $this->db->from('psu_paket');
        if (is_numeric($kodeOrId)) {
            $this->db->where('id', (int)$kodeOrId);
        } else {
            $this->db->where('kode_paket', $kodeOrId);
        }
        $paket = $this->db->get()->row();

        if (!$paket) {
            // Cek jika fallback ke psu_sarana_riwayat
            $riw = $this->db->where('kode_paket', $kodeOrId)->get('psu_sarana_riwayat')->row();
            if ($riw && !empty($riw->paket_id)) {
                $paket = $this->db->where('id', $riw->paket_id)->get('psu_paket')->row();
            }
            if (!$paket && $riw) {
                // Sintesis objek paket dari data riwayat jika entitas psu_paket belum ada
                $isPlanRiw = ($riw->status_asset === 'Perencanaan' || stripos($riw->kegiatan, 'perencanaan') !== false);
                $paguRiw = (float)($riw->total_dana_paket > 0 ? $riw->total_dana_paket : $riw->jumlah_dana);
                $paket = (object)[
                    'id'                 => 0,
                    'kode_paket'         => $riw->kode_paket ?: $kodeOrId,
                    'nama_paket'         => $riw->nama_paket ?: ($isPlanRiw ? 'Usulan Perencanaan' : 'Pekerjaan Fisik Lapangan'),
                    'tahun'              => $riw->tahun,
                    'kegiatan'           => $riw->kegiatan,
                    'sumber_dana'        => $riw->sumber_dana,
                    'status_tahap'       => $isPlanRiw ? 'perencanaan' : 'realisasi',
                    'pagu_anggaran'      => $paguRiw,
                    'nilai_kontrak'      => !$isPlanRiw ? $paguRiw : 0,
                    'nomor_kontrak'      => null,
                    'tanggal_kontrak'    => null,
                    'penyedia_jasa'      => null,
                    'waktu_pelaksanaan'  => null,
                    'konsultan_pengawas' => null,
                    'is_multi_aset'      => 0,
                    'keterangan'         => null
                ];
            }
        }

        if (!$paket) return null;

        $items = $this->db->select("r.*, 
                                   s.nama_sarana, 
                                   s.jenis_sarana, 
                                   s.desa_id, 
                                   s.rt, 
                                   s.rw, 
                                   s.panjang_meter as panjang_asli, 
                                   s.lebar_meter as lebar_asli, 
                                   COALESCE(NULLIF(r.ketebalan, ''), s.ketebalan, '') as ketebalan,
                                   COALESCE(NULLIF(r.tipe_saluran, ''), s.tipe_saluran, NULLIF(r.jenis_saluran, ''), s.jenis_saluran, '') as tipe_saluran,
                                   COALESCE(NULLIF(r.jenis_saluran, ''), s.jenis_saluran, '') as jenis_saluran,
                                   s.koordinat_polyline, 
                                   COALESCE(d.nama_desa, '-') as nama_desa, 
                                   COALESCE(d.id_kec, 0) as id_kec,
                                   COALESCE(k.nama_kecamatan, d.nama_kecamatan, '-') as nama_kecamatan")
                          ->from('psu_sarana_riwayat r')
                          ->join('psu_sarana s', 'r.sarana_id = s.id', 'left')
                          ->join('psu_desa d', 's.desa_id = d.id_desa', 'left')
                          ->join('psu_kecamatan k', 'd.id_kec = k.id_kec', 'left')
                          ->where('(r.paket_id = ' . (int)$paket->id . ' OR r.kode_paket = ' . $this->db->escape($paket->kode_paket) . ')', null, false)
                          ->order_by('r.id', 'ASC')
                          ->get()
                          ->result();

        $pairedCode = null;
        if (!empty($paket->kode_paket)) {
            if (str_starts_with($paket->kode_paket, 'RENC-')) {
                $pairedCode = 'PKT-' . substr($paket->kode_paket, 5);
            } elseif (str_starts_with($paket->kode_paket, 'PKT-')) {
                $pairedCode = 'RENC-' . substr($paket->kode_paket, 4);
            }
        }

        $pairedExists = false;
        if ($pairedCode && $items) {
            $pairedStage = $paket->status_tahap === 'perencanaan' ? 'realisasi' : 'perencanaan';
            $pairedExists = $this->db->from('psu_paket p')
                ->join('psu_sarana_riwayat r', '(r.paket_id = p.id OR r.kode_paket = p.kode_paket)')
                ->where('p.kode_paket', $pairedCode)
                ->where('p.status_tahap', $pairedStage)
                ->where_in('r.sarana_id', array_unique(array_column($items, 'sarana_id')))
                ->count_all_results() > 0;
        }

        $totalP = 0;
        $totalL = 0;
        $allFotos = [];
        $desaArr = [];
        $kecArr = [];

        foreach ($items as $it) {
            $p = (float)($it->panjang_penanganan > 0 ? $it->panjang_penanganan : $it->panjang_asli);
            $l = (float)($it->lebar_penanganan > 0 ? $it->lebar_penanganan : $it->lebar_asli);
            $totalP += $p;
            $totalL += round($p * $l, 2);

            if (!empty($it->nama_desa) && $it->nama_desa !== '-' && !in_array($it->nama_desa, $desaArr)) {
                $desaArr[] = $it->nama_desa;
            }
            if (!empty($it->nama_kecamatan) && $it->nama_kecamatan !== '-' && !in_array($it->nama_kecamatan, $kecArr)) {
                $kecArr[] = $it->nama_kecamatan;
            }
            if (!empty($it->foto)) {
                $dec = json_decode($it->foto, true);
                if (is_array($dec)) $allFotos = array_merge($allFotos, $dec);
                elseif (is_string($it->foto)) $allFotos[] = $it->foto;
            }
        }

        // Cari data perencanaan awal jika paket ini adalah Realisasi
        $planObj = null;
        if ($paket->status_tahap === 'realisasi') {
            if ($pairedExists && str_starts_with($pairedCode, 'RENC-')) {
                $rencDb = $this->db->where('kode_paket', $pairedCode)->get('psu_paket')->row();
                if ($rencDb) {
                    $planObj = (object)[
                        'kode_paket'    => $rencDb->kode_paket,
                        'nama_paket'    => $rencDb->nama_paket,
                        'tahun'         => $rencDb->tahun,
                        'pagu_anggaran' => (float)$rencDb->pagu_anggaran,
                        'kegiatan'      => $rencDb->kegiatan,
                        'sumber_dana'   => $rencDb->sumber_dana,
                    ];
                }
            }

        }

        $jsList = [];
        $lebarList = [];
        $tebalList = [];
        $tipeSalList = [];
        foreach ($items as $it) {
            if (!empty($it->jenis_sarana)) {
                $jsUpper = strtoupper(trim($it->jenis_sarana));
                if (!in_array($jsUpper, $jsList)) $jsList[] = $jsUpper;
            }
            $l = (float)($it->lebar_penanganan > 0 ? $it->lebar_penanganan : $it->lebar_asli);
            if ($l > 0) {
                $lStr = number_format($l, 1, ',', '.');
                if (!in_array($lStr, $lebarList)) $lebarList[] = $lStr;
            }
            $t = trim($it->ketebalan ?? '');
            if ($t !== '' && $t !== '-') {
                if (is_numeric($t)) $t .= ' cm';
                if (!in_array($t, $tebalList)) $tebalList[] = $t;
            }
            $ts = trim($it->tipe_saluran ?? '');
            if (empty($ts) || $ts === '-') $ts = trim($it->jenis_saluran ?? '');
            if (empty($ts) || $ts === '-') $ts = trim($it->kondisi_eksisting ?? '');
            if ($ts !== '' && $ts !== '-' && strtolower($ts) !== 'terbangun') {
                if (!in_array($ts, $tipeSalList)) $tipeSalList[] = $ts;
            }
        }
        $primaryJs = in_array('DRAINASE', $jsList) ? 'DRAINASE' : (in_array('JALAN', $jsList) ? 'JALAN' : ((stripos(($paket->kegiatan ?? '') . ' ' . ($paket->nama_paket ?? ''), 'drainase') !== false) ? 'DRAINASE' : 'JALAN'));

        return (object)[
            'id'                 => (int)$paket->id,
            'paket_id'           => (int)$paket->id,
            'kode_paket'         => $paket->kode_paket,
            'paired_code'        => $pairedCode,
            'paired_exists'      => $pairedExists,
            'perencanaan_awal'   => $planObj,
            'nama_paket'         => $paket->nama_paket,
            'tahun'              => $paket->tahun,
            'kegiatan'           => $paket->kegiatan,
            'sumber_dana'        => $paket->sumber_dana,
            'status_tahap'       => $paket->status_tahap,
            'status_asset'       => ($paket->status_tahap === 'perencanaan') ? 'Perencanaan' : 'Aset Pemda',
            'pagu_anggaran'      => (float)$paket->pagu_anggaran,
            'total_dana_paket'   => (float)$paket->pagu_anggaran,
            'nilai_kontrak'      => (float)$paket->nilai_kontrak,
            'nomor_kontrak'      => $paket->nomor_kontrak,
            'tanggal_kontrak'    => $paket->tanggal_kontrak,
            'penyedia_jasa'      => $paket->penyedia_jasa,
            'waktu_pelaksanaan'  => $paket->waktu_pelaksanaan,
            'konsultan_pengawas' => $paket->konsultan_pengawas,
            'is_multi_aset'      => (int)$paket->is_multi_aset,
            'keterangan'         => $paket->keterangan,
            'total_panjang'      => $totalP,
            'total_luas'         => $totalL,
            'jenis_sarana'       => $primaryJs,
            'display_lebar'      => !empty($lebarList) ? implode(' / ', $lebarList) . ' m' : '-',
            'display_ketebalan'  => !empty($tebalList) ? implode(' / ', $tebalList) : '-',
            'display_tipe_saluran' => !empty($tipeSalList) ? implode(' / ', $tipeSalList) : '-',
            'desa_names'         => $desaArr,
            'kecamatan_names'    => $kecArr,
            'fotos'              => array_values(array_unique($allFotos)),
            'items'              => $items
        ];
    }

    /**
     * Mengambil ringkasan statistik paket pekerjaan untuk dashboard kartu atas
     */
    public function getPaketSummaryStats($filters = []) {
        $all = $this->getPaketList($filters);

        $totPaket = count($all);
        $totPlan = 0;
        $totReal = 0;
        $danaPlan = 0;
        $danaReal = 0;
        $panjangPlan = 0;
        $panjangReal = 0;

        foreach ($all as $p) {
            if ($p->status_tahap === 'perencanaan') {
                $totPlan++;
                $danaPlan += (float)$p->total_dana_paket;
                $panjangPlan += (float)$p->total_panjang;
            } else {
                $totReal++;
                $danaReal += (float)$p->total_dana_paket;
                $panjangReal += (float)$p->total_panjang;
            }
        }

        $tahunRows = $this->db->select('DISTINCT(tahun) as thn')->from('psu_paket')->where('tahun IS NOT NULL')->where('tahun !=', '')->order_by('tahun', 'DESC')->get()->result();
        $tahunList = array_map(function($r) { return $r->thn; }, $tahunRows);

        $danaRows = $this->db->select('DISTINCT(sumber_dana) as sd')->from('psu_paket')->where('sumber_dana IS NOT NULL')->where('sumber_dana !=', '')->order_by('sumber_dana', 'ASC')->get()->result();
        $danaList = array_map(function($r) { return $r->sd; }, $danaRows);

        return (object)[
            'total_paket'        => $totPaket,
            'total_perencanaan'  => $totPlan,
            'total_realisasi'    => $totReal,
            'dana_perencanaan'   => $danaPlan,
            'dana_realisasi'     => $danaReal,
            'panjang_perencanaan'=> $panjangPlan,
            'panjang_realisasi'  => $panjangReal,
            'tahun_list'         => $tahunList,
            'sumber_dana_list'   => $danaList
        ];
    }

    /**
     * Mengambil daftar sarana (Jalan & Drainase) untuk pilihan multi-sarana pada form Tambah Paket.
     */
    public function getSaranaListForPaket() {
        return $this->db
            ->select('s.id, s.jenis_sarana, s.nama_sarana, s.panjang_meter, s.jumlah_dana, s.sumber_dana, d.nama_desa, k.nama_kecamatan')
            ->from('psu_sarana s')
            ->join('desa d', 's.desa_id = d.id_desa', 'left')
            ->join('kecamatan k', 'd.id_kec = k.id_kec', 'left')
            ->order_by('k.nama_kecamatan', 'ASC')
            ->order_by('d.nama_desa', 'ASC')
            ->order_by('s.nama_sarana', 'ASC')
            ->get()
            ->result();
    }
}
