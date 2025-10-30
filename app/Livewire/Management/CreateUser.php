<?php

namespace App\Livewire\Management;

use App\Models\User;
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



class CreateUser extends Component implements HasActions, HasSchemas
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
                
                 Section::make('Create a User')
                ->description('Create a new User record in the system.')
                ->columns(2)
                ->schema([
                    TextInput::make('name')
                        ->required()
                        ->label('Enter User Name'),
                    TextInput::make('email')
                        ->required()
                        ->unique(),
                    Select::make('role')
                        ->required()
                        ->options([
                            'cashier' => 'Cashier',
                            'admin' => 'Admin',
                            'other' => 'Other',
                        ]),
                    TextInput::make('password')
                        ->required()
                        ->password()
                        ->revealable(),
                    
                ]),
            ])
            ->statePath('data')
            ->model(User::class);
    }

    public function create(): void
    {
        $data = $this->form->getState();

        $record = User::create($data);

        $this->form->model($record)->saveRelationships();

        Notification::make()
            ->title('User Created!')
            ->success()
            ->body("User has been created Suceessfully")
            ->send();
    }

    public function render(): View
    {
        return view('livewire.management.create-user');
    }
}
