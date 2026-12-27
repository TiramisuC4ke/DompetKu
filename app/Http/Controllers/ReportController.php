<?php

namespace App\Http\Controllers;

use App\Services\FinanceSummary;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class ReportController extends Controller
{
    public function __construct(private FinanceSummary $summary) {}

    public function index(Request $request): View
    {
        return view('reports.index', $this->data($request));
    }

    public function pdf(Request $request): Response
    {
        $data = $this->data($request);
        $data['transactions'] = $request->user()->transactions()->inMonth($data['month'])
            ->with(['category', 'wallet'])->orderBy('date')->orderBy('id')->get();

        return Pdf::loadView('pdf.report', $data)->setPaper('a4')
            ->download('Laporan-DompetKu-'.$data['month']->format('Y-m').'.pdf');
    }

    private function data(Request $request): array
    {
        $user = $request->user();
        $month = month_from($request->query('bulan'));
        $report = $this->summary->categoryReport($user, $month);

        return [
            'user' => $user,
            'month' => $month,
            'isCurrent' => $month->isSameMonth(CarbonImmutable::now()),
            'totals' => $this->summary->totals($user, $month),
            'report' => $report,
            // Kategori dengan kenaikan rupiah terbesar, untuk kalimat ringkasan.
            'highlight' => $report['rows']->where('change', '>', 0)->sortByDesc(fn ($row) => $row->amount - $row->previous)->first(),
            'trend' => $this->summary->trend($user, $month),
        ];
    }
}
