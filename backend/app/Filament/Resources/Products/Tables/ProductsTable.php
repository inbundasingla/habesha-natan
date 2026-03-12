<?php

namespace App\Filament\Resources\Products\Tables;

use App\Jobs\ImportProductsJob;
use App\Models\Import;
use App\Services\ProductImportService;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class ProductsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->headerActions([
                Action::make('export')
                    ->label('Export CSV')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->url(route('admin.export.products'))
                    ->openUrlInNewTab(true),
                Action::make('import')
                    ->label('Import CSV')
                    ->icon('heroicon-o-arrow-up-tray')
                    ->modalHeading('Import products from CSV')
                    ->modalDescription('Upload a CSV with columns: sku (or artikelcode), name (or omschrijving), quantity (or aantal), cost_price (or stukprijs). EAN optional.')
                    ->form([
                        FileUpload::make('file')
                            ->label('CSV file')
                            ->acceptedFileTypes(['text/csv', 'text/x-csv', 'application/csv', 'application/x-csv', 'text/plain'])
                            ->required()
                            ->storeFiles(false)
                            ->maxSize(10240),
                        Toggle::make('update')
                            ->label('Update existing products')
                            ->helperText('Update existing products by SKU and add quantity to stock.')
                            ->default(false),
                        Toggle::make('background')
                            ->label('Process in background')
                            ->helperText('For large files (500+ rows). Import runs via queue; run queue:work to process.')
                            ->default(false),
                    ])
                    ->action(function (array $data, ProductImportService $import): void {
                        $file = $data['file'];
                        if (! $file instanceof TemporaryUploadedFile) {
                            Notification::make()
                                ->title('Invalid file')
                                ->danger()
                                ->send();

                            return;
                        }

                        $useBackground = (bool) ($data['background'] ?? false);

                        if ($useBackground) {
                            $storedPath = 'imports/'.uniqid('import-', true).'.csv';
                            $contents = file_get_contents($file->getRealPath());
                            Storage::put($storedPath, $contents !== false ? $contents : '');
                            $absolutePath = Storage::path($storedPath);

                            $importRecord = Import::create([
                                'file_path' => $absolutePath,
                                'status' => Import::STATUS_PENDING,
                                'created_by' => Auth::id(),
                                'supplier_name' => 'Proms Beauty Supply V.O.F.',
                                'markup' => 1.5,
                                'update_existing' => (bool) ($data['update'] ?? false),
                            ]);

                            ImportProductsJob::dispatch($importRecord);

                            Notification::make()
                                ->title('Import queued')
                                ->body("Import #{$importRecord->id} queued. Run queue:work to process.")
                                ->success()
                                ->send();

                            return;
                        }

                        $result = $import->importFromCsv(
                            $file->getRealPath(),
                            'Proms Beauty Supply V.O.F.',
                            1.5,
                            (bool) ($data['update'] ?? false)
                        );

                        if ($result['errors'] !== [] && $result['created'] === 0 && $result['updated'] === 0) {
                            Notification::make()
                                ->title('Import failed')
                                ->body(implode("\n", $result['errors']))
                                ->danger()
                                ->send();

                            return;
                        }

                        $msg = "Created: {$result['created']} | Updated: {$result['updated']} | Skipped: {$result['skipped']}";
                        if ($result['errors'] !== []) {
                            $msg .= "\n".implode('; ', array_slice($result['errors'], 0, 3));
                            if (count($result['errors']) > 3) {
                                $msg .= ' ...';
                            }
                        }

                        Notification::make()
                            ->title('Import completed')
                            ->body($msg)
                            ->success()
                            ->send();
                    }),
            ])
            ->columns([
                TextColumn::make('name')
                    ->searchable(),
                TextColumn::make('sku')
                    ->label('SKU')
                    ->searchable(),
                TextColumn::make('supplier.name')
                    ->searchable(),
                TextColumn::make('cost_price')
                    ->money('eur')
                    ->sortable(),
                TextColumn::make('selling_price')
                    ->money('eur')
                    ->sortable(),
                TextColumn::make('stock_quantity')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('low_stock_threshold')
                    ->numeric()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('deleted_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                TrashedFilter::make(),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
                Action::make('downloadQr')
                    ->label('Download QR')
                    ->icon('heroicon-o-qr-code')
                    ->url(fn ($record) => route('admin.product.qr.download', $record))
                    ->openUrlInNewTab(false),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ]);
    }
}
