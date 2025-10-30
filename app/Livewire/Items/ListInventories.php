<?php

namespace App\Livewire\Items;

use App\Models\Inventory;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\Concerns\InteractsWithActions;
use Filament\Actions\Contracts\HasActions;
use Filament\Forms\Components\Select;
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

class ListInventories extends Component implements HasActions, HasSchemas, HasTable
{
    use InteractsWithActions;
    use InteractsWithTable;
    use InteractsWithSchemas;

    public function table(Table $table): Table
    {
        return $table
            ->query(fn (): Builder => Inventory::query())
            ->columns([

                TextColumn::make('item.name')
                ->label('Inventory Item')
                ->searchable()
                ->sortable(),
                TextColumn::make('quantity')
                ->label('Quantity')
                ->sortable()
                ->searchable()
                ->badge(),
                TextColumn::make('created_at')
                ->toggleable(isToggledHiddenByDefault: true)
                
            ])
            ->filters([
                //
            ])
            ->headerActions([
                
                 Action::make('create')
                    ->label('Create New Inventory')
                    ->url(fn (): string => route('inventories.create'))
            ])
            ->recordActions([
                
                Action::make('delete')
                    ->requiresConfirmation()
                    ->color('danger')
                    ->action(fn (Inventory $record) => $record->delete())
                    ->successNotification(
                        Notification::make()
                        ->title('Delete Successfully')
                        ->success()
                    ),

                Action::make('edit')
                    ->url(fn (Inventory $record): string => route('inventories.update', $record))
                    

            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    //
                ]),
            ]);
    }

    public function render(): View
    {
        return view('livewire.items.list-inventories');
    }
}
