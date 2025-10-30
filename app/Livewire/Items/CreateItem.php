<?php

namespace App\Livewire\Items;

use App\Models\Item;
use Filament\Actions\Concerns\InteractsWithActions;
use Filament\Actions\Contracts\HasActions;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ToggleButtons;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Schemas\Schema;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class CreateItem extends Component implements HasActions, HasSchemas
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
                

                Section::make('Create a Item')
                ->description('Create a new item record in the system.')
                ->columns(2)
                ->schema([
                    TextInput::make('name')
                        ->required()
                        ->label('Item Name'),
                    TextInput::make('sku')
                        ->required()
                        ->unique(),
                    TextInput::make('price')
                        ->prefix('$')
                        ->required()
                        ->numeric(),
                    ToggleButtons::make('status')
                        ->label('Is This Item Active ?')
                        ->default('active')
                        ->options([
                            'active' => 'Active',
                            'inactive' => 'InActive',
                        ])->grouped(),
                ]),
            ])
            ->statePath('data')
            ->model(Item::class);
    }

    public function create(): void
    {
        $data = $this->form->getState();

        $record = Item::create($data);

        $this->form->model($record)->saveRelationships();

        Notification::make()
            ->title('Item Created!')
            ->success()
            ->body("Item has been created Suceessfully")
            ->send();
    }

    public function render(): View
    {
        return view('livewire.items.create-item');
    }
}
