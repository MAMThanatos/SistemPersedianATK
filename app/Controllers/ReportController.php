<?php
/**
 * ReportController
 * Menangani tampilan laporan persediaan, cetak laporan, export Excel (.xls), dan export CSV.
 */

require_once __DIR__ . '/../Models/Report.php';

class ReportController
{
    private Report $reportModel;

    public function __construct()
    {
        $this->reportModel = new Report();
    }

    public function index(): void
    {
        RBAC::authorize('reports.view');

        $filters = $this->parseFilters();
        $transactions = $this->reportModel->getTransactionReport(
            $filters['start_date'],
            $filters['end_date'],
            $filters['type'],
            $filters['status']
        );
        $summary = $this->reportModel->getTransactionSummary(
            $filters['start_date'],
            $filters['end_date'],
            $filters['type'],
            $filters['status']
        );
        $stockItems = $this->reportModel->getStockSummary();

        $lowStockCount = 0;
        foreach ($stockItems as $item) {
            if ((int) $item['stock'] <= (int) $item['min_stock']) {
                $lowStockCount++;
            }
        }

        $activePage = 'reports';
        $pageTitle = 'Laporan Persediaan - ' . appConfig('name');

        require __DIR__ . '/../Views/layouts/header.php';
        require __DIR__ . '/../Views/layouts/sidebar.php';
        require __DIR__ . '/../Views/reports/index.php';
        require __DIR__ . '/../Views/layouts/footer.php';
    }

    public function exportExcel(): void
    {
        RBAC::authorize('reports.export');

        $filters = $this->parseFilters();
        $transactions = $this->reportModel->getTransactionReport(
            $filters['start_date'],
            $filters['end_date'],
            $filters['type'],
            $filters['status']
        );
        $summary = $this->reportModel->getTransactionSummary(
            $filters['start_date'],
            $filters['end_date'],
            $filters['type'],
            $filters['status']
        );
        $stockItems = $this->reportModel->getStockSummary();

        $filename = 'laporan_persediaan_' . $filters['start_date'] . '_sd_' . $filters['end_date'] . '.xls';

        header('Content-Type: application/vnd.ms-excel; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Pragma: no-cache');
        header('Expires: 0');

        echo "\xEF\xBB\xBF";
        echo '<html xmlns:x="urn:schemas-microsoft-com:office:excel"><head><meta charset="UTF-8"></head><body>';
        echo '<h3>LAPORAN PERSEDIAAN &amp; TRANSAKSI BARANG ATK &mdash; ' . e(appConfig('name')) . '</h3>';
        echo '<p>Periode: ' . e(formatDate($filters['start_date'])) . ' s/d ' . e(formatDate($filters['end_date'])) .
             ' | Total Transaksi: ' . (int) $summary['total_tx'] .
             ' | Barang Masuk (Approved): ' . (int) $summary['total_in_approved'] .
             ' | Barang Keluar (Approved): ' . (int) $summary['total_out_approved'] . '</p>';

        echo '<h4>1. Riwayat Transaksi</h4>';
        echo '<table border="1" cellspacing="0" cellpadding="5">';
        echo '<tr style="background-color:#0f172a;color:#ffffff;font-weight:bold;">';
        echo '<th>No</th><th>Kode Transaksi</th><th>Tanggal</th><th>Kode Barang</th><th>Nama Barang</th>';
        echo '<th>Kategori</th><th>Jenis</th><th>Jumlah</th><th>Satuan</th><th>Supplier</th>';
        echo '<th>Status</th><th>Petugas Input</th><th>Diproses Oleh</th><th>Keterangan</th>';
        echo '</tr>';

        $no = 1;
        foreach ($transactions as $row) {
            echo '<tr>';
            echo '<td>' . $no++ . '</td>';
            echo '<td>' . e($row['transaction_code']) . '</td>';
            echo '<td>' . e($row['transaction_date']) . '</td>';
            echo '<td>' . e($row['item_code']) . '</td>';
            echo '<td>' . e($row['item_name']) . '</td>';
            echo '<td>' . e($row['category_name']) . '</td>';
            echo '<td>' . ($row['type'] === 'in' ? 'Barang Masuk' : 'Barang Keluar') . '</td>';
            echo '<td>' . (int) $row['quantity'] . '</td>';
            echo '<td>' . e($row['unit_symbol']) . '</td>';
            echo '<td>' . e($row['supplier_name'] ?? '-') . '</td>';
            echo '<td>' . e(strtoupper($row['status'])) . '</td>';
            echo '<td>' . e($row['created_by_name']) . '</td>';
            echo '<td>' . e($row['approved_by_name'] ?? '-') . '</td>';
            echo '<td>' . e($row['note'] ?? '-') . '</td>';
            echo '</tr>';
        }
        echo '</table><br>';

        echo '<h4>2. Posisi Stok Barang Saat Ini</h4>';
        echo '<table border="1" cellspacing="0" cellpadding="5">';
        echo '<tr style="background-color:#0f172a;color:#ffffff;font-weight:bold;">';
        echo '<th>No</th><th>Kode</th><th>Nama Barang</th><th>Kategori</th><th>Lokasi</th><th>Stok Aktual</th><th>Stok Minimum</th><th>Satuan</th><th>Kondisi</th>';
        echo '</tr>';

        $noStock = 1;
        foreach ($stockItems as $item) {
            $isLow = (int) $item['stock'] <= (int) $item['min_stock'];
            echo '<tr>';
            echo '<td>' . $noStock++ . '</td>';
            echo '<td>' . e($item['code']) . '</td>';
            echo '<td>' . e($item['name']) . '</td>';
            echo '<td>' . e($item['category_name']) . '</td>';
            echo '<td>' . e($item['location'] ?: '-') . '</td>';
            echo '<td>' . (int) $item['stock'] . '</td>';
            echo '<td>' . (int) $item['min_stock'] . '</td>';
            echo '<td>' . e($item['unit_symbol']) . '</td>';
            echo '<td>' . ($isLow ? 'Perlu Restock' : 'Aman') . '</td>';
            echo '</tr>';
        }
        echo '</table></body></html>';
        exit;
    }

    public function exportCsv(): void
    {
        RBAC::authorize('reports.export');

        $filters = $this->parseFilters();
        $transactions = $this->reportModel->getTransactionReport(
            $filters['start_date'],
            $filters['end_date'],
            $filters['type'],
            $filters['status']
        );

        $filename = 'laporan_persediaan_' . $filters['start_date'] . '_sd_' . $filters['end_date'] . '.csv';

        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Pragma: no-cache');
        header('Expires: 0');

        $output = fopen('php://output', 'w');
        // UTF-8 BOM agar karakter terbaca rapi saat dibuka di Microsoft Excel
        fwrite($output, "\xEF\xBB\xBF");

        fputcsv($output, [
            'No',
            'Kode Transaksi',
            'Tanggal',
            'Kode Barang',
            'Nama Barang',
            'Kategori',
            'Jenis',
            'Jumlah',
            'Satuan',
            'Supplier',
            'Status',
            'Petugas Input',
            'Diproses Oleh',
            'Keterangan',
        ]);

        $no = 1;
        foreach ($transactions as $row) {
            fputcsv($output, [
                $no++,
                $this->safeCsvCell($row['transaction_code']),
                $row['transaction_date'],
                $this->safeCsvCell($row['item_code']),
                $this->safeCsvCell($row['item_name']),
                $this->safeCsvCell($row['category_name']),
                $row['type'] === 'in' ? 'Barang Masuk' : 'Barang Keluar',
                (int) $row['quantity'],
                $this->safeCsvCell($row['unit_symbol']),
                $this->safeCsvCell($row['supplier_name'] ?? '-'),
                strtoupper($row['status']),
                $this->safeCsvCell($row['created_by_name']),
                $this->safeCsvCell($row['approved_by_name'] ?? '-'),
                $this->safeCsvCell($row['note'] ?? '-'),
            ]);
        }

        fclose($output);
        exit;
    }

    private function parseFilters(): array
    {
        $defaultStart = date('Y-m-d', strtotime('-30 days'));
        $defaultEnd = date('Y-m-d');

        $startDate = trim((string) ($_GET['start_date'] ?? $defaultStart));
        $endDate = trim((string) ($_GET['end_date'] ?? $defaultEnd));
        $type = trim((string) ($_GET['type'] ?? ''));
        $status = trim((string) ($_GET['status'] ?? ''));

        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $startDate)) {
            $startDate = $defaultStart;
        }
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $endDate)) {
            $endDate = $defaultEnd;
        }
        if ($startDate > $endDate) {
            [$startDate, $endDate] = [$endDate, $startDate];
        }
        if (!in_array($type, ['in', 'out'], true)) {
            $type = '';
        }
        if (!in_array($status, ['pending', 'approved', 'rejected'], true)) {
            $status = '';
        }

        return [
            'start_date' => $startDate,
            'end_date'   => $endDate,
            'type'       => $type,
            'status'     => $status,
        ];
    }

    private function safeCsvCell(string $value): string
    {
        if ($value !== '' && in_array($value[0], ['=', '+', '-', '@'], true)) {
            return "'" . $value;
        }
        return $value;
    }
}
