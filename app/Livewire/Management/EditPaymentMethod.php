<?php

namespace App\Livewire\Management;

use App\Models\PaymentMethod;
use Filament\Actions\Concerns\InteractsWithActions;
use Filament\Actions\Contracts\HasActions;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Schemas\Schema;
use Illuminate\Contracts\View\View;
use Livewire\Component;

use function Laravel\Prompts\textarea;

class EditPaymentMethod extends Component implements HasActions, HasSchemas
{
    use InteractsWithActions;
    use InteractsWithSchemas;

    public PaymentMethod $record;

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill($this->record->attributesToArray());
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                
                Section::make('Edit the Payment Method')
                ->description('Update the Payment Method details as you wish!!')
                ->columns(2)
                ->schema([
                    TextInput::make('name')
                        ->label('Enter Payment Method Name'),
                    Textarea::make('description')
                    ->unique(),
                    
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
            ->title('Payment Method Updated!')
            ->success()
            ->body("Payment Method {$this->record->name} has been updated Suceessfully")
            ->send();
                    
    }

    public function render(): View
    {
        return view('livewire.management.edit-payment-method');
    }
}
