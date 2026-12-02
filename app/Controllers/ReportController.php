<?php
/**
 * ReportController
 * Menangani tampilan laporan persediaan, cetak laporan, dan export CSV.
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
