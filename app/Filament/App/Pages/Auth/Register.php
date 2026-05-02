<?php

namespace App\Filament\App\Pages\Auth;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Pages\Auth\Register as BaseRegister;

class Register extends BaseRegister
{
    public function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('login')
                    ->label('Логин')
                    ->required()
                    ->minLength(6)
                    ->unique('users', 'login')
                    ->rules(['regex:/^[а-яёА-ЯЁ]+$/u'])
                    ->validationMessages([
                        'regex' => 'Логин должен содержать только русские буквы.',
                        'min'   => 'Логин должен быть не короче 6 символов.',
                    ])
                    ->autofocus(),
                TextInput::make('name')
                    ->label('Имя')
                    ->required()
                    ->maxLength(255),
                TextInput::make('last_name')
                    ->label('Фамилия')
                    ->required()
                    ->maxLength(255),
                TextInput::make('phone')
                    ->label('Телефон')
                    ->required()
                    ->mask('+7(999)-999-99-99')
                    ->placeholder('+7(999)-999-99-99'),
                TextInput::make('email')
                    ->label('Электронная почта')
                    ->required()
                    ->email()
                    ->unique('users', 'email')
                    ->maxLength(255),
                $this->getPasswordFormComponent()
                    ->label('Пароль')
                    ->minLength(6),
                $this->getPasswordConfirmationFormComponent()
                    ->label('Подтверждение пароля'),
            ])
            ->statePath('data');
    }
}
