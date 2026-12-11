<?php

namespace App\Filament\Resources\Paslons\Pages;

use App\Filament\Resources\Paslons\PaslonResource;
use App\Models\Vote;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;

class ListPaslons extends ListRecords
{
    protected static string $resource = PaslonResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Tambah Paslon')
                ->icon('heroicon-o-plus'),
            Action::make('resetSuara')
                ->label('Reset semua suara')
                ->icon('heroicon-o-trash')
                ->color('danger')
                ->requiresConfirmation()
                ->modalHeading('Reset semua suara?')
                ->modalDescription('Semua suara yang sudah diinput (termasuk suara tidak sah) akan dihapus dan tidak bisa dikembalikan.')
                ->modalSubmitActionLabel('Ya, reset')
                ->schema([
                    TextInput::make('konfirmasi')
                        ->label('Ketik RESET untuk melanjutkan')
                        ->required()
                        ->in(['RESET']),
                ])
                ->action(function () {
                    Vote::query()->delete();

                    Notification::make()
                        ->title('Semua suara sudah direset')
                        ->success()
                        ->send();
                }),
        ];
    }
}