<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function transactions(Request $request): View
    {
        $query = Payment::with(['user', 'package', 'method'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }
        if ($request->filled('from')) {
            $query->whereDate('created_at', '>=', $request->input('from'));
        }
        if ($request->filled('to')) {
            $query->whereDate('created_at', '<=', $request->input('to'));
        }

        $payments = $query->paginate(20)->withQueryString();

        $summary = [
            'total_verified' => Payment::where('status', 'verified')->sum('amount'),
            'count_verified' => Payment::where('status', 'verified')->count(),
            'count_pending' => Payment::where('status', 'pending')->count(),
            'count_rejected' => Payment::where('status', 'rejected')->count(),
        ];

        return view('admin.reports.transactions', [
            'payments' => $payments,
            'summary' => $summary,
            'filters' => $request->only(['status', 'from', 'to']),
        ]);
    }

    public function exportTransactions(Request $request): \Symfony\Component\HttpFoundation\StreamedResponse
    {
        $query = Payment::with(['user', 'package', 'method'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }
        if ($request->filled('from')) {
            $query->whereDate('created_at', '>=', $request->input('from'));
        }
        if ($request->filled('to')) {
            $query->whereDate('created_at', '<=', $request->input('to'));
        }

        $payments = $query->get();

        return response()->streamDownload(function () use ($payments) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Reference', 'Customer', 'Email', 'Paket', 'Metode', 'Jumlah', 'Status', 'Dibuat', 'Diverifikasi']);
            foreach ($payments as $p) {
                fputcsv($out, [
                    $p->reference,
                    $p->user->name ?? '-',
                    $p->user->email ?? '-',
                    $p->package->name ?? '-',
                    $p->method->name ?? '-',
                    $p->amount,
                    $p->status,
                    $p->created_at?->format('Y-m-d H:i'),
                    $p->verified_at?->format('Y-m-d H:i'),
                ]);
            }
            fclose($out);
        }, 'transactions.csv');
    }
}