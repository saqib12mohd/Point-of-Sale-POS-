<?php

namespace App\Livewire\Customer;

use App\Models\Customer;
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

class ListCustomers extends Component implements HasActions, HasSchemas, HasTable
{
    use InteractsWithActions;
    use InteractsWithTable;
    use InteractsWithSchemas;

    public function table(Table $table): Table
    {
        return $table
            ->query(fn (): Builder => Customer::query())
            ->columns([
                
                TextColumn::make('name')
                ->label('Customer Name')
                ->searchable()
                ->sortable(),
                TextColumn::make('email')
                ->label('Customer Email')
                ->sortable(),
                TextColumn::make('phone')
                ->label('Customer Contact Number')

                
            ])
            ->filters([
                //
            ])
            ->headerActions([
                
                 Action::make('create')
                    ->label('Create New Customer')
                    ->url(fn (): string => route('customers.create'))
            ])
            ->recordActions([
                

                 Action::make('delete')
                    ->requiresConfirmation()
                    ->color('danger')
                    ->action(fn (Customer $record) => $record->delete())
                    ->successNotification(
                        Notification::make()
                        ->title('Delete Successfully')
                        ->success()
                    ),
                Action::make('edit')
                    ->url(fn (Customer $record): string => route('customers.update', $record))
                    

            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    //
                ]),
            ]);
    }

    public function render(): View
    {
        return view('livewire.customer.list-customers');
    }
}
