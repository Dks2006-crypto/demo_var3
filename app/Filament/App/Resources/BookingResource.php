<?php

namespace App\Filament\App\Resources;

use App\Filament\App\Resources\BookingResource\Pages;
use App\Models\Booking;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class BookingResource extends Resource
{
    protected static ?string $model = Booking::class;

    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';

    protected static ?string $modelLabel = 'Бронирование';

    protected static ?string $pluralModelLabel = 'Мои бронирования';

    protected static ?string $navigationLabel = 'Мои бронирования';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\DatePicker::make('booking_date')
                    ->label('Дата')
                    ->required()
                    ->native(false)
                    ->minDate(now()->toDateString())
                    ->displayFormat('d.m.Y'),
                Forms\Components\TimePicker::make('booking_time')
                    ->label('Время')
                    ->required()
                    ->seconds(false),
                Forms\Components\Select::make('guests_count')
                    ->label('Количество гостей')
                    ->options(array_combine(range(1, 10), range(1, 10)))
                    ->required(),
                Forms\Components\TextInput::make('contact_phone')
                    ->label('Контактный телефон')
                    ->required()
                    ->mask('+7(999)-999-99-99')
                    ->placeholder('+7(999)-999-99-99'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('booking_date')
                    ->label('Дата')
                    ->date('d.m.Y')
                    ->sortable(),
                Tables\Columns\TextColumn::make('booking_time')
                    ->label('Время')
                    ->formatStateUsing(fn ($state) => substr($state, 0, 5)),
                Tables\Columns\TextColumn::make('guests_count')
                    ->label('Гостей'),
                Tables\Columns\TextColumn::make('contact_phone')
                    ->label('Телефон')
                    ->toggleable(),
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
            ->actions([
                Tables\Actions\Action::make('leave_review')
                    ->label('Оставить отзыв')
                    ->icon('heroicon-o-chat-bubble-left')
                    ->color('primary')
                    ->form([
                        Forms\Components\Textarea::make('review')
                            ->label('Отзыв')
                            ->required()
                            ->rows(4),
                    ])
                    ->action(fn (Booking $record, array $data) => $record->update([
                        'review' => $data['review'],
                    ]))
                    ->visible(fn (Booking $record): bool => $record->status === 'visited' && empty($record->review)),
            ]);
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->where('user_id', auth()->id());
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListBookings::route('/'),
            'create' => Pages\CreateBooking::route('/create'),
        ];
    }
}
