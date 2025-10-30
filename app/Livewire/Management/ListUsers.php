<?php

namespace App\Livewire\Management;

use App\Models\User;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\Concerns\InteractsWithActions;
use Filament\Actions\Contracts\HasActions;
use Filament\Notifications\Notification;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Component;

class ListUsers extends Component implements HasActions, HasSchemas, HasTable
{
    use InteractsWithActions;
    use InteractsWithTable;
    use InteractsWithSchemas;

    public function table(Table $table): Table
    {
        return $table
            ->query(fn (): Builder => User::query())
            ->columns([
                
                TextColumn::make('name')
                ->label('User Name')
                ->searchable()
                ->sortable(),
                TextColumn::make('email')
                ->label('User Email')
                ->searchable(),
                TextColumn::make('role')
                ->label('User Role')
                ->searchable()
                ->badge(),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                
                 Action::make('create')
                    ->label('Create New User')
                    ->url(fn (): string => route('users.create'))
            ])
            ->recordActions([
                
                 Action::make('delete')
                    ->requiresConfirmation()
                    ->color('danger')
                    ->action(fn (User $record) => $record->delete())
                    ->successNotification(
                        Notification::make()
                        ->title('Delete Successfully')
                        ->success()
                    ),
                Action::make('edit')
                    ->url(fn (User $record): string => route('users.update', $record))

            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    //
                ]),
            ]);
    }

    public function render(): View
    {
        return view('livewire.management.list-users');
    }
}
