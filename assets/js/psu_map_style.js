/**
 * PSU Permukiman WebGIS Styling Helper
 * Diselaraskan 100% dengan source code Android Perkim (PsuSaranaModel.java)
 * Mengatur warna garis polyline berdasarkan tipe sarana & perkerasan/konstruksi,
 * serta gradasi warna yang memudar seiring semakin buruknya kondisi fisik.
 */

(function (global) {
    'use strict';

    /**
     * Helper standardisasi sub-jenis sarana (jenis jalan / jenis saluran lengkap)
     * Mampu menerima objek sarana langsung, string, atau null
     *
     * @param {Object|string} p Objek properties sarana atau string sub-jenis
     * @returns {string} Label sub jenis sarana (misal: "Beton Konvensional (S1)" atau "Segi Enam (Segi 6)")
     */
    function getPsuSubJenis(p) {
        if (!p) return '';
        if (typeof p === 'string') return p.trim();

        var isJalan = (String(p.jenis_sarana || '').toUpperCase() === 'JALAN');
        if (isJalan) {
            return String(p.jenis_jalan || '').trim();
        }

        var jns = String(p.jenis_saluran || '').trim();
        var tipe = String(p.tipe_saluran || '').trim();
        if (jns && tipe && jns.toLowerCase() !== tipe.toLowerCase()) {
            return jns + ' (' + tipe + ')';
        }
        return jns || tipe || '';
    }

    /**
     * Mendapatkan style polyline Leaflet untuk sarana PSU (Jalan & Drainase)
     * Mendukung overloading: getPsuLineStyle(p) dengan objek properties langsung,
     * atau getPsuLineStyle(jenisSarana, kondisiEksisting, subJenis, kondisi, statusAsset)
     *
     * @param {string|Object} jenisSarana 'JALAN', 'DRAINASE', atau objek properties sarana
     * @param {string} [kondisiEksisting] misal: 'Aspal', 'Beton', 'Paving blok', 'Terbangun', 'Belum ada', dll.
     * @param {string} [subJenis] jenis_jalan atau jenis_saluran lengkap
     * @param {string} [kondisi] 'Baik', 'Rusak Ringan', 'Rusak Sedang', 'Rusak Berat'
     * @param {string} [statusAsset] 'Aset Pemda', 'Perencanaan', 'Aset Lainnya', dll.
     * @returns {Object} { color: string, dashArray: string|null, weight: number, opacity: number, level: number, isDashed: boolean, isPerencanaan: boolean }
     */
    function getPsuLineStyle(jenisSarana, kondisiEksisting, subJenis, kondisi, statusAsset) {
        // Overload: getPsuLineStyle(p)
        if (typeof jenisSarana === 'object' && jenisSarana !== null) {
            var p = jenisSarana;
            jenisSarana = p.jenis_sarana;
            kondisiEksisting = p.kondisi_eksisting;
            subJenis = getPsuSubJenis(p);
            kondisi = p.kondisi;
            statusAsset = statusAsset || p.status_asset;
        }

        if (typeof subJenis === 'object' && subJenis !== null) {
            subJenis = getPsuSubJenis(subJenis);
        }

        var isDrain = String(jenisSarana || '').toUpperCase() === 'DRAINASE';
        var eks = String(kondisiEksisting || '').toLowerCase().trim();
        var kond = String(kondisi || '').toLowerCase().trim();
        var sub = String(subJenis || '').toLowerCase().trim();

        // 1. Cek Belum Ada (Rencana) / Tanah Murni
        if (eks) {
            if (eks.indexOf('belum') !== -1) {
                return {
                    color: isDrain ? '#38BDF8' : '#8B5CF6',
                    dashArray: '8, 8',
                    weight: isDrain ? 4 : 5,
                    opacity: 0.85,
                    level: 0,
                    isDashed: true
                };
            }
            if (eks.indexOf('tanah') !== -1 && eks.indexOf('paving') === -1 && eks.indexOf('beton') === -1 && eks.indexOf('aspal') === -1) {
                return {
                    color: '#78350F',
                    dashArray: null,
                    weight: isDrain ? 4 : 5,
                    opacity: 0.9,
                    level: 0,
                    isDashed: false
                };
            }
        }

        // 2. Tingkat Kondisi (0 = Baik, 1 = Rusak Ringan / Sedimentasi, 2 = Rusak Sedang, 3 = Rusak Berat)
        var level = 0;
        if (kond) {
            if (kond.indexOf('berat') !== -1) {
                level = 3;
            } else if (kond.indexOf('sedang') !== -1) {
                level = 2;
            } else if (kond.indexOf('ringan') !== -1 || kond.indexOf('sedimen') !== -1) {
                level = 1;
            } else if (kond.indexOf('tanah') !== -1) {
                return {
                    color: '#78350F',
                    dashArray: null,
                    weight: isDrain ? 4 : 5,
                    opacity: 0.9,
                    level: 0,
                    isDashed: false
                };
            } else if (kond.indexOf('belum') !== -1 || kond.indexOf('rencana') !== -1) {
                return {
                    color: isDrain ? '#38BDF8' : '#8B5CF6',
                    dashArray: '8, 8',
                    weight: isDrain ? 4 : 5,
                    opacity: 0.85,
                    level: 0,
                    isDashed: true
                };
            }
        }

        var colorHex = '#1D4ED8';
        var isDashed = false;

        if (isDrain) {
            // DRAINASE berdasarkan Jenis Saluran:
            // 1. Pasangan Batu / Mortar -> Kuning (semakin rusak semakin memudar)
            // 2. Beton Konvensional -> Hijau (semakin rusak semakin memudar)
            // 3. U-Ditch / Beton Precast -> Cyan / Biru Laut (semakin rusak semakin memudar)
            // 4. Gorong-gorong (Buis Beton) -> Merah Rose (semakin rusak semakin memudar)
            // 5. Box Culvert -> Magenta / Fuchsia (semakin rusak semakin memudar)
            // 6. Saluran Tanah -> Cokelat
            var combinedDrain = (sub + ' ' + eks).toLowerCase();

            if (combinedDrain.indexOf('pasangan batu') !== -1 || combinedDrain.indexOf('mortar') !== -1 || combinedDrain.indexOf('batu') !== -1) {
                switch (level) {
                    case 0: colorHex = '#B45309'; break; // Baik: Amber / Kuning Emas Pekat
                    case 1: colorHex = '#F59E0B'; break; // Rusak Ringan: Kuning Amber
                    case 2: colorHex = '#FBBF24'; break; // Rusak Sedang: Kuning Muda
                    default: colorHex = '#FDE047'; break; // Rusak Berat: Kuning Pudar
                }
            } else if (combinedDrain.indexOf('beton konvensional') !== -1 || (combinedDrain.indexOf('beton') !== -1 && combinedDrain.indexOf('precast') === -1 && combinedDrain.indexOf('u-ditch') === -1 && combinedDrain.indexOf('buis') === -1 && combinedDrain.indexOf('gorong') === -1) || /\b(s1|s2|s3|s4)\b/i.test(combinedDrain)) {
                switch (level) {
                    case 0: colorHex = '#047857'; break; // Baik: Hijau Tua Pekat
                    case 1: colorHex = '#10B981'; break; // Rusak Ringan: Hijau Emerald
                    case 2: colorHex = '#34D399'; break; // Rusak Sedang: Hijau Muda
                    default: colorHex = '#86EFAC'; break; // Rusak Berat: Hijau Pudar
                }
            } else if (combinedDrain.indexOf('u-ditch') !== -1 || combinedDrain.indexOf('precast') !== -1) {
                switch (level) {
                    case 0: colorHex = '#0E7490'; break; // Baik: Cyan Pekat
                    case 1: colorHex = '#06B6D4'; break; // Rusak Ringan: Cyan Cerah
                    case 2: colorHex = '#38BDF8'; break; // Rusak Sedang: Cyan Muda
                    default: colorHex = '#7DD3FC'; break; // Rusak Berat: Cyan Pudar
                }
            } else if (combinedDrain.indexOf('gorong') !== -1 || combinedDrain.indexOf('buis') !== -1) {
                switch (level) {
                    case 0: colorHex = '#BE123C'; break; // Baik: Rose Pekat
                    case 1: colorHex = '#F43F5E'; break; // Rusak Ringan: Rose Cerah
                    case 2: colorHex = '#FB7185'; break; // Rusak Sedang: Rose Muda
                    default: colorHex = '#FECDD3'; break; // Rusak Berat: Rose Pudar
                }
            } else if (combinedDrain.indexOf('box') !== -1 || combinedDrain.indexOf('culvert') !== -1) {
                switch (level) {
                    case 0: colorHex = '#86198F'; break; // Baik: Fuchsia Pekat
                    case 1: colorHex = '#C026D3'; break; // Rusak Ringan: Fuchsia Cerah
                    case 2: colorHex = '#E879F9'; break; // Rusak Sedang: Fuchsia Muda
                    default: colorHex = '#F5D0FE'; break; // Rusak Berat: Fuchsia Pudar
                }
            } else if (combinedDrain.indexOf('tanah') !== -1) {
                switch (level) {
                    case 0: colorHex = '#78350F'; break;
                    case 1: colorHex = '#92400E'; break;
                    case 2: colorHex = '#B45309'; break;
                    default: colorHex = '#D97706'; break;
                }
            } else {
                // Default drainase terbangun (Pasangan Batu)
                switch (level) {
                    case 0: colorHex = '#B45309'; break;
                    case 1: colorHex = '#F59E0B'; break;
                    case 2: colorHex = '#FBBF24'; break;
                    default: colorHex = '#FDE047'; break;
                }
            }
        } else {
            // JALAN berdasarkan Jenis Konstruksi:
            // 1. Beton -> Ungu (semakin rusak semakin memudar)
            // 2. Paving block -> Oranye (semakin rusak semakin memudar)
            // 3. Makadam / Kerikil / Telford -> Slate
            // 4. Tanah -> Cokelat
            // 5. Aspal -> Biru (semakin rusak semakin memudar)
            var combinedJalan = (eks + ' ' + sub).toLowerCase();

            if (combinedJalan.indexOf('beton') !== -1 || combinedJalan.indexOf('fc ') !== -1 || combinedJalan.indexOf('k-2') !== -1 || combinedJalan.indexOf('k-3') !== -1 || combinedJalan.indexOf('ready mix') !== -1) {
                switch (level) {
                    case 0: colorHex = '#6D28D9'; break; // Baik: Ungu Pekat
                    case 1: colorHex = '#8B5CF6'; break; // Rusak Ringan: Ungu Sedang
                    case 2: colorHex = '#A78BFA'; break; // Rusak Sedang: Ungu Muda
                    default: colorHex = '#C4B5FD'; break; // Rusak Berat: Ungu Pudar
                }
            } else if (combinedJalan.indexOf('paving') !== -1 || combinedJalan.indexOf('bata') !== -1 || combinedJalan.indexOf('segi') !== -1 || combinedJJIndex(combinedJalan)) {
                switch (level) {
                    case 0: colorHex = '#C2410C'; break; // Baik: Oranye Bata Pekat
                    case 1: colorHex = '#EA580C'; break; // Rusak Ringan: Oranye Cerah
                    case 2: colorHex = '#FB923C'; break; // Rusak Sedang: Oranye Muda
                    default: colorHex = '#FDBA74'; break; // Rusak Berat: Oranye Pudar
                }
            } else if (combinedJalan.indexOf('tanah') !== -1 || combinedJalan.indexOf('belum') !== -1) {
                switch (level) {
                    case 0: colorHex = '#78350F'; break;
                    case 1: colorHex = '#92400E'; break;
                    case 2: colorHex = '#B45309'; break;
                    default: colorHex = '#D97706'; break;
                }
            } else if (combinedJalan.indexOf('makadam') !== -1 || combinedJalan.indexOf('telford') !== -1 || combinedJalan.indexOf('kerikil') !== -1 || combinedJalan.indexOf('sirtu') !== -1) {
                switch (level) {
                    case 0: colorHex = '#334155'; break; // Baik: Slate Pekat
                    case 1: colorHex = '#64748B'; break; // Rusak Ringan: Slate Sedang
                    case 2: colorHex = '#94A3B8'; break; // Rusak Sedang: Slate Muda
                    default: colorHex = '#CBD5E1'; break; // Rusak Berat: Slate Pudar
                }
            } else {
                // Aspal (Default Jalan)
                switch (level) {
                    case 0: colorHex = '#1D4ED8'; break; // Baik: Biru Pekat
                    case 1: colorHex = '#3B82F6'; break; // Rusak Ringan: Biru Sedang
                    case 2: colorHex = '#60A5FA'; break; // Rusak Sedang: Biru Muda
                    default: colorHex = '#93C5FD'; break; // Rusak Berat: Biru Pudar
                }
            }
        }

        var stLower = String(statusAsset || '').toLowerCase().trim();
        var isPerencanaan = (stLower === 'perencanaan' || stLower === 'rencana');
        var dashPattern = isDashed ? '8, 8' : (isPerencanaan ? '6, 6' : null);

        return {
            color: colorHex,
            dashArray: dashPattern,
            weight: isDrain ? 4 : 5,
            opacity: isPerencanaan ? 0.85 : 0.9,
            level: level,
            isDashed: isDashed || isPerencanaan,
            isPerencanaan: isPerencanaan
        };
    }

    /**
     * Deskripsi teks warna sarana persis seperti Android PsuSaranaModel.getColorDescription()
     */
    function getPsuColorDescription(jenisSarana, kondisiEksisting, subJenis, kondisi, statusAsset) {
        if (typeof jenisSarana === 'object' && jenisSarana !== null) {
            var p = jenisSarana;
            jenisSarana = p.jenis_sarana;
            kondisiEksisting = p.kondisi_eksisting;
            subJenis = getPsuSubJenis(p);
            kondisi = p.kondisi;
            statusAsset = statusAsset || p.status_asset;
        }

        if (typeof subJenis === 'object' && subJenis !== null) {
            subJenis = getPsuSubJenis(subJenis);
        }

        var isDrain = String(jenisSarana || '').toUpperCase() === 'DRAINASE';
        var eks = String(kondisiEksisting || '').toLowerCase().trim();
        var kond = String(kondisi || '').toLowerCase().trim();
        var sub = String(subJenis || '').toLowerCase().trim();

        if (eks) {
            if (eks.indexOf('belum') !== -1) {
                return isDrain ? 'Garis Biru Muda Putus-putus (Belum Ada Drainase)'
                               : 'Garis Cokelat Putus-putus (Belum Ada Jalan / Tanah)';
            }
            if (eks.indexOf('tanah') !== -1 && eks.indexOf('paving') === -1 && eks.indexOf('beton') === -1 && eks.indexOf('aspal') === -1) {
                return 'Garis Cokelat Solid (' + (isDrain ? 'Saluran Tanah' : 'Jalan Tanah') + ')';
            }
        }

        var level = 0;
        var isSedimen = (kond.indexOf('sedimen') !== -1);
        if (kond.indexOf('berat') !== -1) level = 3;
        else if (kond.indexOf('sedang') !== -1) level = 2;
        else if (kond.indexOf('ringan') !== -1 || isSedimen) level = 1;

        var levelText = (isSedimen) ? 'Sedimentasi' :
                        (level === 0) ? 'Kondisi Baik' :
                        (level === 1) ? 'Rusak Ringan' :
                        (level === 2) ? 'Rusak Sedang' : 'Rusak Berat';

        var shadeText = (level === 0) ? 'Pekat' :
                        (level === 1) ? 'Cerah' :
                        (level === 2) ? 'Muda' : 'Pudar';

        var res = '';
        if (isDrain) {
            var combined = (sub + ' ' + eks).toLowerCase();
            if (combined.indexOf('pasangan batu') !== -1 || combined.indexOf('mortar') !== -1 || combined.indexOf('batu') !== -1) {
                res = 'Garis Kuning ' + shadeText + ' (Pasangan Batu - ' + levelText + ')';
            } else if (combined.indexOf('beton konvensional') !== -1 || (combined.indexOf('beton') !== -1 && combined.indexOf('precast') === -1 && combined.indexOf('u-ditch') === -1 && combined.indexOf('buis') === -1 && combined.indexOf('gorong') === -1) || /\b(s1|s2|s3|s4)\b/i.test(combined)) {
                res = 'Garis Hijau ' + shadeText + ' (Beton Konvensional - ' + levelText + ')';
            } else if (combined.indexOf('u-ditch') !== -1 || combined.indexOf('precast') !== -1) {
                res = 'Garis Cyan ' + shadeText + ' (U-Ditch / Precast - ' + levelText + ')';
            } else if (combined.indexOf('gorong') !== -1 || combined.indexOf('buis') !== -1) {
                res = 'Garis Merah Rose ' + shadeText + ' (Gorong-gorong - ' + levelText + ')';
            } else if (combined.indexOf('box') !== -1 || combined.indexOf('culvert') !== -1) {
                res = 'Garis Magenta ' + shadeText + ' (Box Culvert - ' + levelText + ')';
            } else if (combined.indexOf('tanah') !== -1) {
                res = 'Garis Cokelat Solid (Saluran Tanah)';
            } else {
                res = 'Garis Kuning ' + shadeText + ' (Drainase - ' + levelText + ')';
            }
        } else {
            var combinedJ = (eks + ' ' + sub).toLowerCase();
            if (combinedJ.indexOf('beton') !== -1 || combinedJ.indexOf('fc ') !== -1 || combinedJ.indexOf('k-2') !== -1 || combinedJ.indexOf('k-3') !== -1 || combinedJ.indexOf('ready mix') !== -1) {
                res = 'Garis Ungu ' + shadeText + ' (Beton - ' + levelText + ')';
            } else if (combinedJ.indexOf('paving') !== -1 || combinedJ.indexOf('bata') !== -1 || combinedJ.indexOf('segi') !== -1 || combinedJJIndex(combinedJ)) {
                res = 'Garis Oranye ' + shadeText + ' (Paving Block - ' + levelText + ')';
            } else if (combinedJ.indexOf('tanah') !== -1 || combinedJ.indexOf('belum') !== -1) {
                res = 'Garis Cokelat Solid (Jalan Tanah)';
            } else if (combinedJ.indexOf('makadam') !== -1 || combinedJ.indexOf('telford') !== -1 || combinedJ.indexOf('kerikil') !== -1 || combinedJ.indexOf('sirtu') !== -1) {
                res = 'Garis Slate ' + shadeText + ' (Makadam / Kerikil - ' + levelText + ')';
            } else {
                res = 'Garis Biru ' + shadeText + ' (Aspal - ' + levelText + ')';
            }
        }

        var stLower = String(statusAsset || '').toLowerCase().trim();
        var isPerencanaan = (stLower === 'perencanaan' || stLower === 'rencana');
        return res + (isPerencanaan ? ' [Tahap Perencanaan]' : '');
    }

    function combinedJJIndex(str) {
        return str.indexOf('trihex') !== -1 || str.indexOf('cacing') !== -1;
    }

    /**
     * Helper badge kondisi warna & label (mirip Android getKondisiBadgeColor & getKondisiTextColor)
     */
    function getPsuBadgeStyle(kondisiEksisting, kondisi) {
        if (typeof kondisiEksisting === 'object' && kondisiEksisting !== null) {
            var p = kondisiEksisting;
            kondisiEksisting = p.kondisi_eksisting;
            kondisi = p.kondisi;
        }

        var eks = String(kondisiEksisting || '').toLowerCase().trim();
        var k = String(kondisi || 'Baik').toLowerCase().trim();

        if (eks) {
            if (eks.indexOf('belum') !== -1) return { bg: '#EDE9FE', text: '#7C3AED', label: 'Belum Ada / Rencana' };
            if (eks.indexOf('tanah') !== -1) return { bg: '#FEF3C7', text: '#92400E', label: 'Tanah' };
        }

        if (k.indexOf('berat') !== -1) return { bg: '#FEE2E2', text: '#DC2626', label: 'Rusak Berat' };
        if (k.indexOf('sedang') !== -1) return { bg: '#FFEDD5', text: '#EA580C', label: 'Rusak Sedang' };
        if (k.indexOf('sedimen') !== -1) return { bg: '#FEF3C7', text: '#B45309', label: 'Sedimentasi' };
        if (k.indexOf('ringan') !== -1) return { bg: '#FEF3C7', text: '#D97706', label: 'Rusak Ringan' };
        if (k.indexOf('rencana') !== -1 || k.indexOf('belum') !== -1) return { bg: '#EDE9FE', text: '#7C3AED', label: 'Belum Ada / Rencana' };
        return { bg: '#DCFCE7', text: '#16A34A', label: 'Baik' };
    }

    /**
     * Konversi koordinat GeoJSON (single polyline atau multi-segment polyline)
     * menjadi format LatLng yang siap dirender oleh Leaflet L.polyline()
     * Format output:
     * - Single segment: [[lat, lng], [lat, lng], ...]
     * - Multi segment: [[[lat, lng], ...], [[lat, lng], ...]]
     */
    function parsePsuCoordsToLatLngs(raw) {
        if (!raw) return [];
        var coords = raw;
        if (typeof raw === 'string') {
            try { coords = JSON.parse(raw); } catch(e) { return []; }
        }
        if (!Array.isArray(coords) || coords.length === 0) return [];

        // Cek apakah multi-segment: elemen pertamanya adalah Array of Array
        // Contoh single: [[lng, lat], [lng, lat]] -> coords[0] adalah [lng, lat], coords[0][0] adalah Number
        // Contoh multi:  [[[lng, lat], ...], [[lng, lat], ...]] -> coords[0][0] adalah Array
        if (Array.isArray(coords[0]) && Array.isArray(coords[0][0])) {
            return coords.map(function(seg) {
                if (!Array.isArray(seg)) return [];
                return seg.map(function(c) {
                    return [c[1], c[0]]; // [lng, lat] -> [lat, lng]
                });
            });
        } else {
            // Single segment
            return coords.map(function(c) {
                return [c[1], c[0]]; // [lng, lat] -> [lat, lng]
            });
        }
    }

    /**
     * Meratakan koordinat (baik single maupun multi-segment) menjadi array 1 dimensi titik [[lng, lat], [lng, lat], ...]
     * Sangat berguna untuk kalkulasi jarak, split polyline, dan penentuan titik STA Awal/Akhir.
     */
    function flattenPsuCoords(raw) {
        if (!raw) return [];
        var coords = raw;
        if (typeof raw === 'string') {
            try { coords = JSON.parse(raw); } catch(e) { return []; }
        }
        if (!Array.isArray(coords) || coords.length === 0) return [];

        // Multi-segment: ratakan semua segmen
        if (Array.isArray(coords[0]) && Array.isArray(coords[0][0])) {
            var flat = [];
            coords.forEach(function(seg) {
                if (Array.isArray(seg)) {
                    seg.forEach(function(pt) {
                        if (Array.isArray(pt) && pt.length >= 2) {
                            flat.push([pt[0], pt[1]]);
                        }
                    });
                }
            });
            return flat;
        }

        return coords;
    }

    /**
     * Mengambil array dari segmen-segmen polyline.
     * Jika single segment: return [[[lng,lat], [lng,lat], ...]] (panjang array = 1)
     * Jika multi segment: return [[[lng,lat],...], [[lng,lat],...]] (panjang array >= 2)
     */
    function getPsuSegments(raw) {
        if (!raw) return [];
        var coords = raw;
        if (typeof raw === 'string') {
            try { coords = JSON.parse(raw); } catch(e) { return []; }
        }
        if (!Array.isArray(coords) || coords.length === 0) return [];
        if (Array.isArray(coords[0]) && Array.isArray(coords[0][0])) {
            return coords;
        } else {
            return [coords];
        }
    }

    /**
     * Menghitung panjang satu segmen polyline dalam meter secara geodesik (haversine)
     */
    function calcPsuSegmentLength(coords) {
        if (!Array.isArray(coords) || coords.length < 2) return 0;
        var R = 6371000;
        var total = 0;
        for (var i = 0; i < coords.length - 1; i++) {
            var p1 = coords[i];
            var p2 = coords[i + 1];
            if (Array.isArray(p1) && Array.isArray(p2) && p1.length >= 2 && p2.length >= 2) {
                var dLat = (p2[1] - p1[1]) * Math.PI / 180;
                var dLon = (p2[0] - p1[0]) * Math.PI / 180;
                var a = Math.sin(dLat / 2) * Math.sin(dLat / 2) +
                        Math.cos(p1[1] * Math.PI / 180) * Math.cos(p2[1] * Math.PI / 180) *
                        Math.sin(dLon / 2) * Math.sin(dLon / 2);
                total += R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
            }
        }
        return Math.round(total * 10) / 10;
    }

    // Expose directly to window and global
    if (typeof window !== 'undefined') {
        window.getPsuLineStyle = getPsuLineStyle;
        window.getPsuColorDescription = getPsuColorDescription;
        window.getPsuBadgeStyle = getPsuBadgeStyle;
        window.getPsuSubJenis = getPsuSubJenis;
        window.parsePsuCoordsToLatLngs = parsePsuCoordsToLatLngs;
        window.flattenPsuCoords = flattenPsuCoords;
        window.getPsuSegments = getPsuSegments;
        window.calcPsuSegmentLength = calcPsuSegmentLength;
    }
    if (typeof global !== 'undefined') {
        global.getPsuLineStyle = getPsuLineStyle;
        global.getPsuColorDescription = getPsuColorDescription;
        global.getPsuBadgeStyle = getPsuBadgeStyle;
        global.getPsuSubJenis = getPsuSubJenis;
        global.parsePsuCoordsToLatLngs = parsePsuCoordsToLatLngs;
        global.flattenPsuCoords = flattenPsuCoords;
        global.getPsuSegments = getPsuSegments;
        global.calcPsuSegmentLength = calcPsuSegmentLength;
    }

    // Inject ultra-compact pagination styling for DataTables safely
    try {
        if (typeof document !== 'undefined' && document.head && !document.getElementById('psu-compact-pagination-style')) {
            var styleEl = document.createElement('style');
            styleEl.id = 'psu-compact-pagination-style';
            styleEl.textContent = '\
                .dataTables_wrapper .dataTables_paginate { margin: 4px 0 !important; }\
                .dataTables_wrapper .dataTables_paginate ul.pagination { margin: 2px 0 !important; display: inline-flex !important; align-items: center !important; justify-content: flex-end !important; gap: 2px !important; list-style: none !important; padding: 0 !important; }\
                .dataTables_wrapper .dataTables_paginate ul.pagination .page-item, .dataTables_wrapper .dataTables_paginate ul.pagination li { margin: 0 !important; padding: 0 !important; }\
                .dataTables_wrapper .dataTables_paginate ul.pagination .page-item .page-link,\
                .dataTables_wrapper .dataTables_paginate ul.pagination > li > a,\
                .dataTables_wrapper .dataTables_paginate ul.pagination > li:first-child > a,\
                .dataTables_wrapper .dataTables_paginate ul.pagination > li:last-child > a,\
                .dataTables_wrapper .dataTables_paginate ul.pagination > li > span,\
                .dataTables_wrapper .dataTables_paginate .paginate_button {\
                    min-width: 22px !important; width: auto !important; height: 22px !important; padding: 0 4px !important;\
                    font-size: 10px !important; font-weight: 600 !important; line-height: 20px !important; text-align: center !important;\
                    border-radius: 4px !important; margin: 0 1px !important; display: inline-flex !important; align-items: center !important; justify-content: center !important;\
                    color: #475569 !important; border: 1px solid #cbd5e1 !important; background: #ffffff !important; box-shadow: none !important;\
                }\
                .dataTables_wrapper .dataTables_paginate ul.pagination .page-item:not(.active):not(.disabled) .page-link:hover,\
                .dataTables_wrapper .dataTables_paginate ul.pagination > li:not(.active):not(.disabled) > a:hover,\
                .dataTables_wrapper .dataTables_paginate .paginate_button:hover {\
                    background: #f1f5f9 !important; border-color: #94a3b8 !important; color: #0f172a !important;\
                }\
                .dataTables_wrapper .dataTables_paginate ul.pagination .page-item.active .page-link,\
                .dataTables_wrapper .dataTables_paginate ul.pagination > li.active > a,\
                .dataTables_wrapper .dataTables_paginate .paginate_button.current {\
                    background: #2563eb !important; border-color: #2563eb !important; color: #ffffff !important; font-weight: 700 !important;\
                }\
                .dataTables_wrapper .dataTables_paginate ul.pagination .page-item.disabled .page-link,\
                .dataTables_wrapper .dataTables_paginate ul.pagination > li.disabled > a,\
                .dataTables_wrapper .dataTables_paginate .paginate_button.disabled {\
                    color: #cbd5e1 !important; background: #f8fafc !important; border-color: #e2e8f0 !important; cursor: not-allowed !important; opacity: 0.55 !important;\
                }\
                .dataTables_wrapper .dataTables_paginate ul.pagination .page-item.previous .page-link,\
                .dataTables_wrapper .dataTables_paginate ul.pagination .page-item.next .page-link {\
                    font-size: 10px !important; padding: 0 4px !important; min-width: 22px !important;\
                }\
                .dataTables_wrapper .dataTables_paginate ul.pagination .page-item.previous .page-link i,\
                .dataTables_wrapper .dataTables_paginate ul.pagination .page-item.next .page-link i {\
                    font-size: 10px !important; line-height: 1 !important;\
                }\
                .dataTables_wrapper .dataTables_paginate .dataTables_info { font-size: 10.5px !important; color: #64748b !important; padding-top: 6px !important; }\
            ';
            document.head.appendChild(styleEl);
        }
    } catch(e) {}

    // Auto-add Fullscreen button to every Leaflet map on PSU pages
    if (typeof L !== 'undefined' && L.Map && L.Control) {
        L.Map.addInitHook(function() {
            var map = this;
            map.setMaxZoom(22);
            var googleSatDefault = L.tileLayer('https://{s}.google.com/vt/lyrs=s&x={x}&y={y}&z={z}', {
                maxZoom: 22,
                maxNativeZoom: 20,
                subdomains: ['mt0', 'mt1', 'mt2', 'mt3']
            }).addTo(map);
            var initDone = false;
            setTimeout(function() { initDone = true; }, 500);
            map.on('layeradd', function(ev) {
                var lyr = ev.layer;
                if (lyr && typeof L.TileLayer !== 'undefined' && lyr instanceof L.TileLayer) {
                    if (!lyr.options.maxNativeZoom && lyr.options.maxZoom && lyr.options.maxZoom < 22) {
                        lyr.options.maxNativeZoom = lyr.options.maxZoom;
                    }
                    lyr.options.maxZoom = 22;
                    if (!initDone && lyr !== googleSatDefault) {
                        setTimeout(function() {
                            if (map.hasLayer(lyr) && map.hasLayer(googleSatDefault)) {
                                map.removeLayer(lyr);
                            }
                        }, 0);
                    }
                }
            });
            if (map._psuFullscreenAdded) return;
            map._psuFullscreenAdded = true;
            var FullscreenCtrl = L.Control.extend({
                options: { position: 'topleft' },
                onAdd: function() {
                    var container = L.DomUtil.create('div', 'leaflet-bar leaflet-control');
                    var btn = L.DomUtil.create('a', '', container);
                    btn.href = '#';
                    btn.title = 'Layar Penuh';
                    btn.innerHTML = '<i class="la la-expand" style="font-size:16px;line-height:30px;"></i>';
                    L.DomEvent.disableClickPropagation(container);
                    L.DomEvent.on(btn, 'click', function(e) {
                        L.DomEvent.preventDefault(e);
                        var el = map.getContainer();
                        if (!document.fullscreenElement) {
                            if (el.requestFullscreen) el.requestFullscreen();
                            else if (el.webkitRequestFullscreen) el.webkitRequestFullscreen();
                        } else {
                            if (document.exitFullscreen) document.exitFullscreen();
                            else if (document.webkitExitFullscreen) document.webkitExitFullscreen();
                        }
                    });
                    document.addEventListener('fullscreenchange', function() {
                        var isFs = (document.fullscreenElement === map.getContainer());
                        btn.innerHTML = isFs
                            ? '<i class="la la-compress" style="font-size:16px;line-height:30px;"></i>'
                            : '<i class="la la-expand" style="font-size:16px;line-height:30px;"></i>';
                        btn.title = isFs ? 'Keluar Layar Penuh' : 'Layar Penuh';
                        setTimeout(function() { map.invalidateSize(); }, 200);
                    });
                    return container;
                }
            });
            map.addControl(new FullscreenCtrl());
        });
    }

})(typeof window !== 'undefined' ? window : (typeof global !== 'undefined' ? global : this));
