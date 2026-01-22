<?php

namespace App\Filament\Resources\ProductTransactionResource\Pages;

use App\Filament\Resources\ProductTransactionResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Barryvdh\DomPDF\Facade\Pdf;
use Filament\Actions\Action;

class ListProductTransactions extends ListRecords
{
    protected static string $resource = ProductTransactionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
            //membuat action print
            Action::make('print_pdf')
                    ->label('Print')
                    //buat function untuk mengabil data filter table dengan livewire
                    ->action(function ($livewire) {
                        // Get record setelah filter
                        $records = $livewire->getFilteredTableQuery()->get();
                        $filters = data_get($livewire, 'tableFilters',[]);
                        $fromDate = data_get($filters, 'created_at.from');
                        $untilDate = data_get($filters, 'created_at.until');
                        //kirim data ke view pdf report
                        $pdf = Pdf::loadView('pdf.report', [
                            'records' => $records,
                            'fromDate' => $fromDate,
                            'untilDate' => $untilDate,
                        ]);
                        //unduh laporan
                        return response()->streamDownload(fn () => print($pdf->output()), 'report.pdf');
                    })
        ];
    }
}
