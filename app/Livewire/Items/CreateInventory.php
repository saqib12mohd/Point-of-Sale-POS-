<?php

namespace App\Livewire\Items;

use App\Models\Inventory;
use Filament\Actions\Concerns\InteractsWithActions;
use Filament\Actions\Contracts\HasActions;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Schemas\Schema;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class CreateInventory extends Component implements HasActions, HasSchemas
{
    use InteractsWithActions;
    use InteractsWithSchemas;

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill();
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                
                 Section::make('Create a Inventory')
                ->description('Create a new inventory record in the system.')
                ->columns(2)
                ->schema([
                    Select::make('item_id')
                        ->label('Select Your Item')
                        ->required()
                        ->relationship(name: 'item', titleAttribute: 'name')
                        ->searchable()
                        ->preload()
                        ->noSearchResultsMessage('No item as been found.'),
                    TextInput::make('quantity')
                    ->required(),
                    
                ]),
            ])
            ->statePath('data')
            ->model(Inventory::class);
    }

    public function create(): void
    {
        $data = $this->form->getState();

        $record = Inventory::create($data);

        $this->form->model($record)->saveRelationships();

        Notification::make()
            ->title('Inventory Created!')
            ->success()
            ->body("Inventory has been created Suceessfully")
            ->send();
    }

    public function render(): View
    {
        return view('livewire.items.create-inventory');
    }
}
