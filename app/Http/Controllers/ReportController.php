<?php

namespace App\Http\Controllers;

use App\Models\FacilityType;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        if (! $request->user()->can('report.view')) {
            abort(403, 'Anda tidak memiliki hak akses ke modul laporan.');
        }

        $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->toDateString());
        $endDate   = $request->input('end_date', Carbon::now()->endOfMonth()->toDateString());
        $status    = $request->input('status');
        $priority  = $request->input('priority');
        $facility  = $request->input('facility_type_id');

        $query = Ticket::with(['user', 'building', 'room', 'facilityType', 'latestAssignment.technician'])
            ->whereBetween('reported_at', [
                Carbon::parse($startDate)->startOfDay(),
                Carbon::parse($endDate)->endOfDay(),
            ]);

        if ($status) {
            $query->where('status', $status);
        }

        if ($priority) {
            $query->where('priority', $priority);
        }

        if ($facility) {
            $query->where('facility_type_id', $facility);
        }

        $tickets = $query->latest('reported_at')->get();

        // Summary stats
        $stats = [
            'total'      => $tickets->count(),
            'pending'    => $tickets->where('status', Ticket::STATUS_PENDING)->count(),
            'processing' => $tickets->where('status', Ticket::STATUS_PROCESSING)->count(),
            'completed'  => $tickets->where('status', Ticket::STATUS_COMPLETED)->count(),
            'rejected'   => $tickets->where('status', Ticket::STATUS_REJECTED)->count(),
        ];

        // Status recap
        $recapStatus = $tickets->groupBy('status')->map->count();

        // Priority recap
        $recapPriority = $tickets->groupBy('priority')->map->count();

        // Facility recap
        $recapFacility = $tickets->groupBy(fn ($t) => $t->facilityType?->name ?? 'Lainnya')->map->count();

        $facilityTypes = FacilityType::orderBy('name')->get();

        return view('pages.reports.index', compact(
            'tickets',
            'stats',
            'recapStatus',
            'recapPriority',
            'recapFacility',
            'facilityTypes',
            'startDate',
            'endDate',
            'status',
            'priority',
            'facility'
        ));
    }

    /**
     * Export reports to Excel (.xlsx) using PhpSpreadsheet.
     */
    public function exportExcel(Request $request): StreamedResponse
    {
        if (! $request->user()->can('report.export')) {
            abort(403, 'Anda tidak memiliki hak akses untuk mengunduh laporan.');
        }
        $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->toDateString());
        $endDate   = $request->input('end_date', Carbon::now()->endOfMonth()->toDateString());
        $status    = $request->input('status');
        $priority  = $request->input('priority');
        $facility  = $request->input('facility_type_id');

        $query = Ticket::with(['user', 'building', 'room', 'facilityType', 'latestAssignment.technician'])
            ->whereBetween('reported_at', [
                Carbon::parse($startDate)->startOfDay(),
                Carbon::parse($endDate)->endOfDay(),
            ]);

        if ($status) {
            $query->where('status', $status);
        }

        if ($priority) {
            $query->where('priority', $priority);
        }

        if ($facility) {
            $query->where('facility_type_id', $facility);
        }

        $tickets = $query->latest('reported_at')->get();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Laporan Pengaduan');

        // Title Header
        $sheet->setCellValue('A1', 'LAPORAN PENGADUAN SARANA DAN PRASARANA (SIPASRA)');
        $sheet->setCellValue('A2', "Periode: {$startDate} s/d {$endDate}");
        $sheet->mergeCells('A1:I1');
        $sheet->mergeCells('A2:I2');

        $sheet->getStyle('A1:A2')->getFont()->setBold(true)->setSize(13);
        $sheet->getStyle('A1:A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Table Header
        $headers = [
            'A4' => 'No',
            'B4' => 'Nomor Tiket',
            'C4' => 'Pelapor',
            'D4' => 'Lokasi / Ruangan',
            'E4' => 'Fasilitas',
            'F4' => 'Prioritas',
            'G4' => 'Status',
            'H4' => 'Teknisi',
            'I4' => 'Tanggal Lapor',
        ];

        foreach ($headers as $cell => $text) {
            $sheet->setCellValue($cell, $text);
        }

        $sheet->getStyle('A4:I4')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '009EF7'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ]);

        $row = 5;
        $no = 1;
        foreach ($tickets as $ticket) {
            $sheet->setCellValue('A' . $row, $no++);
            $sheet->setCellValue('B' . $row, $ticket->ticket_number);
            $sheet->setCellValue('C' . $row, $ticket->user?->name ?? '-');
            $sheet->setCellValue('D' . $row, ($ticket->building?->name ?? '-') . ' - ' . ($ticket->room?->name ?? '-'));
            $sheet->setCellValue('E' . $row, $ticket->facilityType?->name ?? '-');
            $sheet->setCellValue('F' . $row, $ticket->priority);
            $sheet->setCellValue('G' . $row, $ticket->status);
            $sheet->setCellValue('H' . $row, $ticket->latestAssignment?->technician?->name ?? '-');
            $sheet->setCellValue('I' . $row, $ticket->reported_at?->format('d/m/Y H:i') ?? '-');
            $row++;
        }

        // Borders
        $sheet->getStyle('A4:I' . ($row - 1))->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

        // Auto column sizing
        foreach (range('A', 'I') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $filename = 'Laporan_SIPASRA_' . date('Ymd_His') . '.xlsx';

        return new StreamedResponse(function () use ($spreadsheet) {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
        }, 200, [
            'Content-Type'        => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Cache-Control'       => 'max-age=0',
        ]);
    }

    /**
     * Printable view for PDF generation or direct printing.
     */
    public function print(Request $request): View
    {
        if (! $request->user()->can('report.export')) {
            abort(403, 'Anda tidak memiliki hak akses untuk mencetak laporan.');
        }
        $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->toDateString());
        $endDate   = $request->input('end_date', Carbon::now()->endOfMonth()->toDateString());
        $status    = $request->input('status');
        $priority  = $request->input('priority');
        $facility  = $request->input('facility_type_id');

        $query = Ticket::with(['user', 'building', 'room', 'facilityType', 'latestAssignment.technician'])
            ->whereBetween('reported_at', [
                Carbon::parse($startDate)->startOfDay(),
                Carbon::parse($endDate)->endOfDay(),
            ]);

        if ($status) {
            $query->where('status', $status);
        }

        if ($priority) {
            $query->where('priority', $priority);
        }

        if ($facility) {
            $query->where('facility_type_id', $facility);
        }

        $tickets = $query->latest('reported_at')->get();

        $stats = [
            'total'      => $tickets->count(),
            'pending'    => $tickets->where('status', Ticket::STATUS_PENDING)->count(),
            'processing' => $tickets->where('status', Ticket::STATUS_PROCESSING)->count(),
            'completed'  => $tickets->where('status', Ticket::STATUS_COMPLETED)->count(),
            'rejected'   => $tickets->where('status', Ticket::STATUS_REJECTED)->count(),
        ];

        return view('pages.reports.print', compact('tickets', 'stats', 'startDate', 'endDate'));
    }
}
