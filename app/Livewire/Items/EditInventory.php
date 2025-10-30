<?php

namespace App\Livewire\Items;

use App\Models\Inventory;
use Filament\Actions\Concerns\InteractsWithActions;
use Filament\Actions\Contracts\HasActions;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ToggleButtons;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Schemas\Schema;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class EditInventory extends Component implements HasActions, HasSchemas
{
    use InteractsWithActions;
    use InteractsWithSchemas;

    public Inventory $record;

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill($this->record->attributesToArray());
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                

                Section::make('Edit the Inventory')
                ->description('Update the Inventory details as you wish!!')
                ->columns(2)
                ->schema([
                    Select::make('item_id')
                        ->label('Select Your Item')
                        ->relationship(name: 'item', titleAttribute: 'name')
                        ->searchable()
                        ->preload()
                        ->noSearchResultsMessage('No item as been found.'),
                    TextInput::make('quantity'),
                    
                ]),

            ])
            ->statePath('data')
            ->model($this->record);
    }

    public function save(): void
    {
        $data = $this->form->getState();

        $this->record->update($data);

         Notification::make()
            ->title('Inventory Updated!')
            ->success()
            ->body("Inventory {$this->record->item->name} has been updated Suceessfully")
            ->send();
    }

    public function render(): View
    {
        return view('livewire.items.edit-inventory');
    }
}
