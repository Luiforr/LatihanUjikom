<?php

// namespace App\Http\Controllers;

// use Illuminate\Http\Request;
// use App\Models\ProductTransaction;
// use Barryvdh\DomPDF\Facade\Pdf;
// use Illuminate\Database\Eloquent\Builder;

// class ReportController extends Controller
// {
//     public function generate(Request $request)
//     {

//         $records = ProductTransaction::query()
//             ->when($request->query('from'), function (Builder $query, $date) {
//                 return $query->whereDate('created_at', '>=', $date);
//             })
//             ->when($request->query('until'), function (Builder $query, $date) {
//                 return $query->whereDate('created_at', '<=', $date);
//             })
//             ->get();

//         $pdf = Pdf::loadView('pdf.report', [
//             'records' => $records,
//             'fromDate' => $request->query('from'),
//             'untilDate' => $request->query('until')  
//         ]);

//         return $pdf->download('laporan-transaksi.pdf');
//     }
// }
