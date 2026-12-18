/**
 * SPK PRIORITY PROCUREMENT - Centralized Mock Data Store
 * All modules share this consistent dataset. Changes persist in sessionStorage during prototype demo.
 */
window.SPK_DATA = {
    appInfo: {
        name: 'SPK PRIORITY PROCUREMENT',
        subtitle: 'Sistem Pendukung Keputusan Prioritas Pengadaan Sparepart Berbasis SAP',
        period: 'Desember 2026',
        plantDefault: 'PLT-101 (Plant Karawang)',
        lastSapSync: '18 Des 2026, 08:15 WIB',
        decimals: 4,
        thresholds: { high: 0.1200, medium: 0.0600 }
    },

    spareparts: [
        { id: 1, code: 'MAT-10004521', name: 'Bearing SKF 6308-2RS1', category: 'Mechanical', spec: 'Deep Groove Ball Bearing 40x90x23mm', unit: 'PCS', plant: 'PLT-101', location: 'WH-A01-R02', minStock: 20, maxStock: 80, currentStock: 6, qiStock: 2, blockedStock: 0, transitStock: 5, price: 485000, leadTimeDays: 14, status: 'Aktif', criticality: 5, demand: 24, frequency: 12, leadTimeScore: 4, downtimeRisk: 5 },
        { id: 2, code: 'MAT-10004522', name: 'Mechanical Seal Burgmann MG12', category: 'Seal & Gasket', spec: 'Shaft 45mm SiC/SiC Viton', unit: 'SET', plant: 'PLT-101', location: 'WH-A02-R05', minStock: 10, maxStock: 35, currentStock: 3, qiStock: 0, blockedStock: 1, transitStock: 0, price: 2450000, leadTimeDays: 21, status: 'Aktif', criticality: 5, demand: 12, frequency: 8, leadTimeScore: 5, downtimeRisk: 5 },
        { id: 3, code: 'MAT-10004523', name: 'Hydraulic Pump Rexroth A10VSO', category: 'Hydraulic', spec: 'Axial Piston Pump 45cc/rev 280bar', unit: 'UNIT', plant: 'PLT-101', location: 'WH-B01-R01', minStock: 2, maxStock: 6, currentStock: 1, qiStock: 0, blockedStock: 0, transitStock: 0, price: 18500000, leadTimeDays: 30, status: 'Aktif', criticality: 5, demand: 3, frequency: 3, leadTimeScore: 5, downtimeRisk: 5 },
        { id: 4, code: 'MAT-10004524', name: 'Conveyor Belt Dunlop EP400', category: 'Conveyor', spec: 'Width 800mm 4-Ply Heat Resistant', unit: 'MTR', plant: 'PLT-102', location: 'WH-C01-R04', minStock: 50, maxStock: 200, currentStock: 25, qiStock: 0, blockedStock: 0, transitStock: 20, price: 920000, leadTimeDays: 18, status: 'Aktif', criticality: 4, demand: 60, frequency: 6, leadTimeScore: 4, downtimeRisk: 4 },
        { id: 5, code: 'MAT-10004525', name: 'Filter Oil Donaldson P551808', category: 'Filtration', spec: 'Spin-On Lube Filter 15 Micron', unit: 'PCS', plant: 'PLT-101', location: 'WH-A03-R01', minStock: 30, maxStock: 120, currentStock: 18, qiStock: 4, blockedStock: 0, transitStock: 10, price: 215000, leadTimeDays: 7, status: 'Aktif', criticality: 3, demand: 35, frequency: 15, leadTimeScore: 2, downtimeRisk: 3 },
        { id: 6, code: 'MAT-10004526', name: 'Motor Coupling Fenner HRC150', category: 'Mechanical', spec: 'Flexible Jaw Coupling Bore 42mm', unit: 'SET', plant: 'PLT-101', location: 'WH-A01-R08', minStock: 8, maxStock: 24, currentStock: 4, qiStock: 0, blockedStock: 0, transitStock: 0, price: 1350000, leadTimeDays: 12, status: 'Aktif', criticality: 4, demand: 10, frequency: 7, leadTimeScore: 3, downtimeRisk: 4 },
        { id: 7, code: 'MAT-10004527', name: 'Control Valve Fisher EZ 2"', category: 'Valve & Piping', spec: 'Globe Control Valve ANSI 300', unit: 'UNIT', plant: 'PLT-102', location: 'WH-B02-R03', minStock: 3, maxStock: 8, currentStock: 2, qiStock: 0, blockedStock: 0, transitStock: 1, price: 14200000, leadTimeDays: 28, status: 'Aktif', criticality: 5, demand: 4, frequency: 4, leadTimeScore: 5, downtimeRisk: 5 },
        { id: 8, code: 'MAT-10004528', name: 'Gasket Spiral Wound 4" ANSI 300', category: 'Seal & Gasket', spec: 'SS316L / Graphite Inner Ring', unit: 'PCS', plant: 'PLT-101', location: 'WH-A02-R09', minStock: 40, maxStock: 150, currentStock: 55, qiStock: 0, blockedStock: 0, transitStock: 0, price: 145000, leadTimeDays: 5, status: 'Aktif', criticality: 3, demand: 30, frequency: 10, leadTimeScore: 2, downtimeRisk: 3 },
        { id: 9, code: 'MAT-10004529', name: 'Helical Gearbox SEW R87', category: 'Mechanical', spec: 'Ratio 1:25.4 7.5kW Foot Mount', unit: 'UNIT', plant: 'PLT-101', location: 'WH-B01-R06', minStock: 2, maxStock: 5, currentStock: 1, qiStock: 0, blockedStock: 0, transitStock: 0, price: 22800000, leadTimeDays: 35, status: 'Aktif', criticality: 5, demand: 2, frequency: 2, leadTimeScore: 5, downtimeRisk: 5 },
        { id: 10, code: 'MAT-10004530', name: 'Proximity Sensor Omron E2E', category: 'Electrical', spec: 'M18 Inductive PNP NO 8mm 24VDC', unit: 'PCS', plant: 'PLT-102', location: 'WH-D01-R02', minStock: 15, maxStock: 60, currentStock: 7, qiStock: 2, blockedStock: 0, transitStock: 0, price: 380000, leadTimeDays: 10, status: 'Aktif', criticality: 4, demand: 16, frequency: 11, leadTimeScore: 3, downtimeRisk: 4 },
        { id: 11, code: 'MAT-10004531', name: 'V-Belt Gates B-68', category: 'Mechanical', spec: 'Classical Wrapped V-Belt 1778mm', unit: 'PCS', plant: 'PLT-101', location: 'WH-A04-R01', minStock: 25, maxStock: 100, currentStock: 32, qiStock: 0, blockedStock: 0, transitStock: 0, price: 165000, leadTimeDays: 5, status: 'Aktif', criticality: 2, demand: 20, frequency: 9, leadTimeScore: 1, downtimeRisk: 2 },
        { id: 12, code: 'MAT-10004532', name: 'Solenoid Valve SMC VQ2101', category: 'Pneumatic', spec: '5-Port Pilot Operated 24VDC', unit: 'PCS', plant: 'PLT-101', location: 'WH-D02-R04', minStock: 12, maxStock: 40, currentStock: 5, qiStock: 0, blockedStock: 0, transitStock: 4, price: 890000, leadTimeDays: 14, status: 'Aktif', criticality: 4, demand: 14, frequency: 8, leadTimeScore: 4, downtimeRisk: 4 },
        { id: 13, code: 'MAT-10004533', name: 'Pressure Transmitter Rosemount 3051', category: 'Instrumentation', spec: '0-25 Bar 4-20mA HART', unit: 'UNIT', plant: 'PLT-102', location: 'WH-D03-R01', minStock: 3, maxStock: 10, currentStock: 4, qiStock: 0, blockedStock: 0, transitStock: 0, price: 11500000, leadTimeDays: 25, status: 'Aktif', criticality: 4, demand: 3, frequency: 2, leadTimeScore: 4, downtimeRisk: 4 },
        { id: 14, code: 'MAT-10004534', name: 'Chain Roller Tsubaki RS80', category: 'Conveyor', spec: 'Single Strand Pitch 25.4mm', unit: 'BOX', plant: 'PLT-102', location: 'WH-C02-R02', minStock: 10, maxStock: 30, currentStock: 12, qiStock: 0, blockedStock: 0, transitStock: 0, price: 1750000, leadTimeDays: 12, status: 'Aktif', criticality: 3, demand: 8, frequency: 5, leadTimeScore: 3, downtimeRisk: 3 },
        { id: 15, code: 'MAT-10004535', name: 'Air Filter Element Atlas Copco', category: 'Filtration', spec: '1613-7408-00 Compressor Intake', unit: 'PCS', plant: 'PLT-101', location: 'WH-A03-R05', minStock: 8, maxStock: 24, currentStock: 9, qiStock: 0, blockedStock: 0, transitStock: 0, price: 780000, leadTimeDays: 9, status: 'Aktif', criticality: 3, demand: 8, frequency: 4, leadTimeScore: 2, downtimeRisk: 3 },
        { id: 16, code: 'MAT-10004536', name: 'Safety Relief Valve Crosby JLT', category: 'Valve & Piping', spec: 'Set Pressure 12 Bar 1.5"x2"', unit: 'UNIT', plant: 'PLT-101', location: 'WH-B02-R07', minStock: 2, maxStock: 6, currentStock: 3, qiStock: 0, blockedStock: 0, transitStock: 0, price: 9600000, leadTimeDays: 21, status: 'Aktif', criticality: 5, demand: 2, frequency: 1, leadTimeScore: 4, downtimeRisk: 5 },
        { id: 17, code: 'MAT-10004537', name: 'PLC Power Supply Siemens S7-1500', category: 'Electrical', spec: 'PM 1507 24V/8A Regulated', unit: 'UNIT', plant: 'PLT-101', location: 'WH-D01-R08', minStock: 2, maxStock: 5, currentStock: 2, qiStock: 0, blockedStock: 0, transitStock: 0, price: 6400000, leadTimeDays: 18, status: 'Aktif', criticality: 5, demand: 2, frequency: 2, leadTimeScore: 4, downtimeRisk: 5 },
        { id: 18, code: 'MAT-10004538', name: 'Ball Valve Kitz 2" SS316', category: 'Valve & Piping', spec: 'Full Bore Flanged JIS 10K', unit: 'PCS', plant: 'PLT-102', location: 'WH-B02-R01', minStock: 6, maxStock: 20, currentStock: 8, qiStock: 0, blockedStock: 0, transitStock: 0, price: 2150000, leadTimeDays: 7, status: 'Aktif', criticality: 3, demand: 5, frequency: 4, leadTimeScore: 2, downtimeRisk: 3 },
        { id: 19, code: 'MAT-10004539', name: 'O-Ring Viton Kit 30x4mm', category: 'Seal & Gasket', spec: 'FKM 75 Shore A High Temp', unit: 'SET', plant: 'PLT-101', location: 'WH-A02-R12', minStock: 20, maxStock: 80, currentStock: 28, qiStock: 0, blockedStock: 0, transitStock: 0, price: 120000, leadTimeDays: 4, status: 'Nonaktif', criticality: 2, demand: 10, frequency: 6, leadTimeScore: 1, downtimeRisk: 2 },
        { id: 20, code: 'MAT-10004540', name: 'Centrifugal Impeller Grundfos CR32', category: 'Mechanical', spec: 'SS316L Multi-Stage Impeller', unit: 'PCS', plant: 'PLT-102', location: 'WH-B01-R09', minStock: 4, maxStock: 12, currentStock: 2, qiStock: 0, blockedStock: 0, transitStock: 0, price: 4200000, leadTimeDays: 16, status: 'Aktif', criticality: 4, demand: 5, frequency: 4, leadTimeScore: 4, downtimeRisk: 4 }
    ],

    criteria: [
        { code: 'C1', name: 'Tingkat Kekritisan Sparepart', desc: 'Dampak komponen terhadap kontinuitas lini produksi utama (Skala 1-5).', type: 'benefit', unit: 'Skor (1-5)', weight: 20, status: 'Aktif' },
        { code: 'C2', name: 'Tingkat Kebutuhan / Permintaan', desc: 'Jumlah rata-rata permintaan material per bulan dari departemen maintenance.', type: 'benefit', unit: 'Unit/Bln', weight: 15, status: 'Aktif' },
        { code: 'C3', name: 'Frekuensi Penggunaan', desc: 'Seberapa sering sparepart diambil/digunakan dalam transaksi GI SAP.', type: 'benefit', unit: 'Kali/Bln', weight: 15, status: 'Aktif' },
        { code: 'C4', name: 'Skor Urgensi Lead Time', desc: 'Tingkat urgensi akibat lamanya waktu tunggu pengadaan vendor (1=Cepat, 5=Sangat Lama).', type: 'benefit', unit: 'Skor (1-5)', weight: 15, status: 'Aktif' },
        { code: 'C5', name: 'Ketersediaan Stok Saat Ini', desc: 'Jumlah stok unrestricted di gudang SAP. Semakin rendah stok semakin prioritas.', type: 'cost', unit: 'Unit', weight: 15, status: 'Aktif' },
        { code: 'C6', name: 'Biaya / Harga Pengadaan', desc: 'Estimasi harga satuan dalam Juta IDR. Semakin rendah biaya semakin efisien.', type: 'cost', unit: 'Juta IDR', weight: 10, status: 'Aktif' },
        { code: 'C7', name: 'Risiko Downtime Mesin', desc: 'Potensi kerugian akibat mesin berhenti beroperasi jika stok habis (Skala 1-5).', type: 'benefit', unit: 'Skor (1-5)', weight: 10, status: 'Aktif' }
    ],

    // 12 Alternatives selected for December 2026 MOORA evaluation
    alternatives: [
        { altCode: 'ALT-01', materialCode: 'MAT-10004521', period: 'Desember 2026', plant: 'PLT-101', neededQty: 25, status: 'Siap Evaluasi' },
        { altCode: 'ALT-02', materialCode: 'MAT-10004522', period: 'Desember 2026', plant: 'PLT-101', neededQty: 12, status: 'Siap Evaluasi' },
        { altCode: 'ALT-03', materialCode: 'MAT-10004523', period: 'Desember 2026', plant: 'PLT-101', neededQty: 2, status: 'Siap Evaluasi' },
        { altCode: 'ALT-04', materialCode: 'MAT-10004524', period: 'Desember 2026', plant: 'PLT-102', neededQty: 50, status: 'Siap Evaluasi' },
        { altCode: 'ALT-05', materialCode: 'MAT-10004525', period: 'Desember 2026', plant: 'PLT-101', neededQty: 30, status: 'Siap Evaluasi' },
        { altCode: 'ALT-06', materialCode: 'MAT-10004526', period: 'Desember 2026', plant: 'PLT-101', neededQty: 8, status: 'Siap Evaluasi' },
        { altCode: 'ALT-07', materialCode: 'MAT-10004527', period: 'Desember 2026', plant: 'PLT-102', neededQty: 3, status: 'Siap Evaluasi' },
        { altCode: 'ALT-08', materialCode: 'MAT-10004529', period: 'Desember 2026', plant: 'PLT-101', neededQty: 2, status: 'Siap Evaluasi' },
        { altCode: 'ALT-09', materialCode: 'MAT-10004530', period: 'Desember 2026', plant: 'PLT-102', neededQty: 15, status: 'Siap Evaluasi' },
        { altCode: 'ALT-10', materialCode: 'MAT-10004532', period: 'Desember 2026', plant: 'PLT-101', neededQty: 10, status: 'Siap Evaluasi' },
        { altCode: 'ALT-11', materialCode: 'MAT-10004533', period: 'Desember 2026', plant: 'PLT-102', neededQty: 3, status: 'Siap Evaluasi' },
        { altCode: 'ALT-12', materialCode: 'MAT-10004540', period: 'Desember 2026', plant: 'PLT-102', neededQty: 4, status: 'Siap Evaluasi' }
    ],

    sapConsumption: [
        { docNo: '4900018201', date: '2026-12-16', code: 'MAT-10004521', name: 'Bearing SKF 6308-2RS1', mvt: '261 (GI Order)', qty: 4, unit: 'PCS', plant: 'PLT-101', loc: 'WH-A01-R02' },
        { docNo: '4900018202', date: '2026-12-15', code: 'MAT-10004522', name: 'Mechanical Seal Burgmann MG12', mvt: '261 (GI Order)', qty: 2, unit: 'SET', plant: 'PLT-101', loc: 'WH-A02-R05' },
        { docNo: '4900018203', date: '2026-12-14', code: 'MAT-10004525', name: 'Filter Oil Donaldson P551808', mvt: '201 (GI Cost Ctr)', qty: 8, unit: 'PCS', plant: 'PLT-101', loc: 'WH-A03-R01' },
        { docNo: '4900018204', date: '2026-12-12', code: 'MAT-10004524', name: 'Conveyor Belt Dunlop EP400', mvt: '261 (GI Order)', qty: 15, unit: 'MTR', plant: 'PLT-102', loc: 'WH-C01-R04' },
        { docNo: '4900018205', date: '2026-12-10', code: 'MAT-10004530', name: 'Proximity Sensor Omron E2E', mvt: '261 (GI Order)', qty: 3, unit: 'PCS', plant: 'PLT-102', loc: 'WH-D01-R02' },
        { docNo: '4900018206', date: '2026-12-08', code: 'MAT-10004532', name: 'Solenoid Valve SMC VQ2101', mvt: '261 (GI Order)', qty: 2, unit: 'PCS', plant: 'PLT-101', loc: 'WH-D02-R04' },
        { docNo: '4900018207', date: '2026-12-05', code: 'MAT-10004526', name: 'Motor Coupling Fenner HRC150', mvt: '201 (GI Cost Ctr)', qty: 2, unit: 'SET', plant: 'PLT-101', loc: 'WH-A01-R08' },
        { docNo: '4900018208', date: '2026-12-03', code: 'MAT-10004523', name: 'Hydraulic Pump Rexroth A10VSO', mvt: '261 (GI Order)', qty: 1, unit: 'UNIT', plant: 'PLT-101', loc: 'WH-B01-R01' }
    ],

    sapPurchasing: [
        { poNo: '4500091201', vendor: 'PT SKF Industrial Indonesia', code: 'MAT-10004521', name: 'Bearing SKF 6308-2RS1', poDate: '2026-11-28', delivDate: '2026-12-12', ordQty: 20, recQty: 15, netPrice: 485000, currency: 'IDR', status: 'Partial Delivery' },
        { poNo: '4500091202', vendor: 'PT EagleBurgmann Indonesia', code: 'MAT-10004522', name: 'Mechanical Seal Burgmann MG12', poDate: '2026-11-15', delivDate: '2026-12-06', ordQty: 10, recQty: 10, netPrice: 2450000, currency: 'IDR', status: 'Completed' },
        { poNo: '4500091203', vendor: 'PT Bosch Rexroth Indonesia', code: 'MAT-10004523', name: 'Hydraulic Pump Rexroth A10VSO', poDate: '2026-12-01', delivDate: '2026-12-31', ordQty: 2, recQty: 0, netPrice: 18500000, currency: 'IDR', status: 'Open PO' },
        { poNo: '4500091204', vendor: 'PT Dunlop Conveyor Belt', code: 'MAT-10004524', name: 'Conveyor Belt Dunlop EP400', poDate: '2026-11-20', delivDate: '2026-12-08', ordQty: 50, recQty: 30, netPrice: 920000, currency: 'IDR', status: 'Partial Delivery' },
        { poNo: '4500091205', vendor: 'PT Donaldson Filtration', code: 'MAT-10004525', name: 'Filter Oil Donaldson P551808', poDate: '2026-12-05', delivDate: '2026-12-12', ordQty: 40, recQty: 40, netPrice: 215000, currency: 'IDR', status: 'Completed' },
        { poNo: '4500091206', vendor: 'PT Emerson Process Mgmt', code: 'MAT-10004527', name: 'Control Valve Fisher EZ 2"', poDate: '2026-11-10', delivDate: '2026-12-08', ordQty: 2, recQty: 2, netPrice: 14200000, currency: 'IDR', status: 'Completed' }
    ],

    procurements: [
        { id: 'PR-2026-1201', date: '2026-12-17', itemsCount: 3, totalBudget: 61525000, requester: 'Andi Rahmat', plant: 'PLT-101', status: 'Menunggu Persetujuan', notes: 'Pengadaan prioritas tinggi hasil MOORA Des 2026' },
        { id: 'PR-2026-1202', date: '2026-12-14', itemsCount: 2, totalBudget: 48600000, requester: 'Budi Santoso', plant: 'PLT-102', status: 'Disetujui', notes: 'Kebutuhan maintenance lini conveyor & valve' },
        { id: 'PR-2026-1108', date: '2026-11-25', itemsCount: 4, totalBudget: 29450000, requester: 'Andi Rahmat', plant: 'PLT-101', status: 'Selesai', notes: 'Pengadaan rutin November 2026' },
        { id: 'PR-2026-1203', date: '2026-12-18', itemsCount: 2, totalBudget: 14550000, requester: 'Siti Aminah', plant: 'PLT-101', status: 'Draft', notes: 'Draft pengajuan filter & solenoid' }
    ],

    notifications: [
        { id: 1, type: 'danger', title: 'Stok Kritis: Bearing SKF 6308-2RS1', desc: 'Stok tersisa 6 PCS (Min: 20 PCS)', time: '10 menit lalu' },
        { id: 2, type: 'danger', title: 'Stok Kritis: Mechanical Seal MG12', desc: 'Stok tersisa 3 SET (Min: 10 SET)', time: '25 menit lalu' },
        { id: 3, type: 'info', title: 'Perhitungan MOORA Selesai', desc: '12 alternatif periode Des 2026 telah diranking', time: '1 jam lalu' },
        { id: 4, type: 'success', title: 'Sinkronisasi SAP Berhasil', desc: '20 Material Master & Stock Overview diperbarui', time: '2 jam lalu' }
    ],

    activities: [
        { time: '18 Des 2026, 08:40', user: 'Andi Rahmat', module: 'Analisis MOORA', action: 'Menjalankan perhitungan MOORA periode Desember 2026 (12 alternatif)' },
        { time: '18 Des 2026, 08:15', user: 'SAP System', module: 'Data SAP', action: 'Sinkronisasi otomatis Material Master & Stock Overview' },
        { time: '17 Des 2026, 16:20', user: 'Andi Rahmat', module: 'Pengadaan', action: 'Membuat pengajuan PR-2026-1201 (3 item, Rp 61.525.000)' },
        { time: '16 Des 2026, 11:05', user: 'Budi Santoso', module: 'Bobot Kriteria', action: 'Memverifikasi bobot kriteria C1-C7 (Total 100%)' },
        { time: '15 Des 2026, 09:30', user: 'Siti Aminah', module: 'Master Data', action: 'Memperbarui minimum stock MAT-10004521 menjadi 20 PCS' }
    ]
};
