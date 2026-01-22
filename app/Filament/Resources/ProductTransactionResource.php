<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductTransactionResource\Pages;
use App\Filament\Resources\ProductTransactionResource\RelationManagers;
use App\Models\ProductTransaction;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Filters\Filter;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Tables\Columns\BooleanColumn;
use Filament\Tables\Columns\TextColumn;
use Barryvdh\DomPDF\Facade\Pdf;
use Filament\Tables\Actions\Action;




use function Laravel\Prompts\select;

class ProductTransactionResource extends Resource
{
    protected static ?string $model = ProductTransaction::class;

    protected static ?string $navigationIcon = 'heroicon-o-shopping-cart';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                //input form nama
                TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                //input form phone
                TextInput::make('phone')
                    ->required()
                    ->tel()
                    ->numeric(),
                //input form email
                TextInput::make('email')
                    ->label('Email Address')
                    ->email('email')
                    ->required(),
                //input form city
                TextInput::make('city')
                    ->required(),
                //input form kode pos
                TextInput::make('post_code')
                    ->required(),
                //input form 
                FileUpload::make('proof')
                    ->required(),
                //select form produk, set produk
                Select::make('produk_id')
                    ->label('Produk')
                    ->relationship('produk', 'name')
                    ->required()
                    ->reactive()
                    ->afterStateUpdated(fn (callable $set) => $set('produk_size', null)),
                //select size after input produk, get produk 
                Select::make('produk_size')
                    ->label('Size')
                    ->required()
                    ->options(function (callable $get) {
                        $produkId = $get('produk_id');
                        if (! $produkId) {
                                return [];
                            }
                        return \App\Models\ProdukSize::where('produk_id', $produkId)
                    ->pluck('size', 'id');
                    })
                    ->disabled(fn (callable $get) => ! $get('produk_id'))
                    ->reactive(),
                //input alamat
                TextInput::make('address')
                    ->required()
                    ->label('Alamat'),
                //input jumlah pemesanan
                TextInput::make('quantity')
                    ->numeric()
                    ->label('jumlah')
                    ->required(),
                Toggle::make('is_paid')
                    ->label('Status bayar')
                    ->required(),
                Select::make('promo_code_id')
                    ->relationship('promoCode','code'),
            ]);
    }


    
    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                //menampilkan sesuai dengan column
                TextColumn::make('name')
                    ->label('Nama')
                    ->searchable(),
                TextColumn::make('phone')
                    ->label("Nomor")
                    ->searchable(),
                TextColumn::make('email')
                    ->label('Email Address')
                    ->searchable(),
                TextColumn::make('booking_trx_id')
                    ->label("ID Transaksi")
                    ->searchable(),
                TextColumn::make('created_at')
                    ->label('Created At')
                    ->timezone('Indonesia/Jakarta'),
                TextColumn::make('promoCode.discount_amount')
                    ->label('Diskon')
                    ->money('IDR')
                    //jika tidak ada code maka akan menampilkan no code bukan null / kosong
                    ->getStateUsing(fn ($record) => $record->promoCode?->discount_amount ?? 'No Code'),
                TextColumn::make("grand_total_amount")
                    ->label("Total")
                    ->money('IDR'),
                BooleanColumn::make('is_paid')
                    ->label('Status'),
            ])
            ->filters([
                //membuat filter dari tanggal berapa ke berapa
                Filter::make('created_at')
                    ->form([
                        //filter dari tanggal
                        DatePicker::make('from'),
                        //filter sampai tanggal
                        DatePicker::make('until'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when($data['from'], fn ($q, $date) => $q->whereDate('created_at', '>=', $date))
                            ->when($data['until'], fn ($q, $date) => $q->whereDate('created_at', '<=', $date));
                    })
                    
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProductTransactions::route('/'),
            'create' => Pages\CreateProductTransaction::route('/create'),
            'edit' => Pages\EditProductTransaction::route('/{record}/edit'),
        ];
    }
}
