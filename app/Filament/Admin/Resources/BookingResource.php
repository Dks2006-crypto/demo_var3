<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\BookingResource\Pages;
use App\Models\Booking;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class BookingResource extends Resource
{
    protected static ?string $model = Booking::class;

    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';

    protected static ?string $modelLabel = 'Бронирование';

    protected static ?string $pluralModelLabel = 'Бронирования';

    protected static ?string $navigationLabel = 'Бронирования';

    public static function form(Form $form): Form
    {
        return $form->schema([]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('user.name')
                    ->label('Имя')
                    ->searchable(),
                Tables\Columns\TextColumn::make('user.last_name')
                    ->label('Фамилия')
                    ->searchable(),
                Tables\Columns\TextColumn::make('contact_phone')
                    ->label('Телефон')
                    ->searchable(),
                Tables\Columns\TextColumn::make('booking_date')
                    ->label('Дата')
                    ->date('d.m.Y')
                    ->sortable(),
                Tables\Columns\TextColumn::make('booking_time')
                    ->label('Время')
                    ->formatStateUsing(fn ($state) => substr($state, 0, 5)),
                Tables\Columns\TextColumn::make('guests_count')
                    ->label('Гостей'),
                Tables\Columns\TextColumn::make('status')
                    ->label('Статус')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'new'       => 'warning',
                        'visited'   => 'success',
                        'cancelled' => 'danger',
                        default     => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'new'       => 'Новое',
                        'visited'   => 'Посещение состоялось',
                        'cancelled' => 'Отменено',
                        default     => $state,
                    }),
                Tables\Columns\TextColumn::make('review')
                    ->label('Отзыв')
                    ->limit(30)
                    ->placeholder('—'),
            ])
            ->defaultSort('booking_date', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Статус')
                    ->options([
                        'new'       => 'Новое',
                        'visited'   => 'Посещение состоялось',
                        'cancelled' => 'Отменено',
                    ]),
            ])
            ->actions([
                Tables\Actions\Action::make('visited')
                    ->label('Посещение состоялось')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->requiresConfirmation()
                    ->action(fn (Booking $record) => $record->update(['status' => 'visited']))
                    ->visible(fn (Booking $record): bool => $record->status === 'new'),

                Tables\Actions\Action::make('cancel')
                    ->label('Отменить')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->action(fn (Booking $record) => $record->update(['status' => 'cancelled']))
                    ->visible(fn (Booking $record): bool => $record->status === 'new'),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBookings::route('/'),
        ];
    }
}
