<?php

namespace App\Filament\Resources\Donations;

use App\Filament\Resources\Donations\Pages\ManageDonations;
use App\Models\Donation;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use UnitEnum;

class DonationResource extends Resource
{
    protected static ?string $model = Donation::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedHeart;

    protected static string|UnitEnum|null $navigationGroup = 'Inbox';

    protected static ?int $navigationSort = 3;

    public static function getNavigationBadge(): ?string
    {
        $count = static::getModel()::where('status', 'pending')->count();

        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }

    private static function statusColor(?string $status): string
    {
        return match (strtolower((string) $status)) {
            'pending' => 'warning',
            'verified', 'completed', 'approved', 'resolved' => 'success',
            'rejected', 'cancelled', 'failed' => 'danger',
            default => 'gray',
        };
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Donor details')
                    ->columns(2)
                    ->schema([
                        TextInput::make('salutation'),
                        TextInput::make('organisation'),
                        TextInput::make('first_name')
                            ->required(),
                        TextInput::make('last_name')
                            ->required(),
                        TextInput::make('email')
                            ->label('Email address')
                            ->email()
                            ->required(),
                        TextInput::make('phone')
                            ->tel()
                            ->required(),
                    ]),
                Section::make('Address')
                    ->columns(2)
                    ->schema([
                        Textarea::make('address')
                            ->required()
                            ->columnSpanFull(),
                        TextInput::make('postcode')
                            ->required(),
                        TextInput::make('city')
                            ->required(),
                        TextInput::make('state')
                            ->required(),
                        TextInput::make('country')
                            ->required(),
                    ]),
                Section::make('Contribution & receipt')
                    ->columns(2)
                    ->schema([
                        TextInput::make('amount')
                            ->required()
                            ->numeric()
                            ->prefix('RM'),
                        TextInput::make('transfer_method')
                            ->required(),
                        TextInput::make('status')
                            ->required()
                            ->default('pending'),
                        TextInput::make('receipt_number'),
                        TextInput::make('proof_path'),
                        DateTimePicker::make('consent_at')
                            ->required(),
                        Toggle::make('is_anonymous')
                            ->required(),
                        Toggle::make('receipt_requested')
                            ->required(),
                        Textarea::make('remarks')
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Donor details')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('salutation')
                            ->placeholder('-'),
                        TextEntry::make('organisation')
                            ->placeholder('-'),
                        TextEntry::make('first_name'),
                        TextEntry::make('last_name'),
                        TextEntry::make('email')
                            ->label('Email address')
                            ->copyable(),
                        TextEntry::make('phone')
                            ->copyable(),
                    ]),
                Section::make('Address')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('address')
                            ->columnSpanFull(),
                        TextEntry::make('postcode'),
                        TextEntry::make('city'),
                        TextEntry::make('state'),
                        TextEntry::make('country'),
                    ]),
                Section::make('Contribution & status')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('amount')
                            ->formatStateUsing(fn ($state): string => 'RM '.number_format((float) $state, 2)),
                        TextEntry::make('transfer_method')
                            ->badge()
                            ->color('gray'),
                        TextEntry::make('status')
                            ->badge()
                            ->color(fn (?string $state): string => self::statusColor($state)),
                        TextEntry::make('receipt_number')
                            ->placeholder('-')
                            ->copyable(),
                        IconEntry::make('is_anonymous')
                            ->boolean(),
                        IconEntry::make('receipt_requested')
                            ->boolean(),
                        TextEntry::make('proof_path')
                            ->placeholder('-'),
                        TextEntry::make('consent_at')
                            ->dateTime(),
                        TextEntry::make('remarks')
                            ->placeholder('-')
                            ->columnSpanFull(),
                        TextEntry::make('created_at')
                            ->dateTime()
                            ->placeholder('-'),
                        TextEntry::make('updated_at')
                            ->dateTime()
                            ->placeholder('-'),
                        TextEntry::make('deleted_at')
                            ->dateTime()
                            ->visible(fn (Donation $record): bool => $record->trashed()),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('first_name')
                    ->label('Donor')
                    ->formatStateUsing(fn (Donation $record): string => trim(($record->salutation ? $record->salutation.' ' : '').$record->first_name.' '.$record->last_name))
                    ->description(fn (Donation $record): string => $record->email)
                    ->searchable(['first_name', 'last_name', 'email'])
                    ->weight('medium'),
                TextColumn::make('amount')
                    ->formatStateUsing(fn ($state): string => 'RM '.number_format((float) $state, 2))
                    ->sortable()
                    ->weight('semibold'),
                TextColumn::make('transfer_method')
                    ->label('Method')
                    ->badge()
                    ->color('gray')
                    ->searchable(),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (?string $state): string => self::statusColor($state))
                    ->searchable(),
                IconColumn::make('receipt_requested')
                    ->label('Receipt')
                    ->boolean(),
                IconColumn::make('is_anonymous')
                    ->label('Anon')
                    ->boolean()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('receipt_number')
                    ->placeholder('-')
                    ->searchable(),
                TextColumn::make('created_at')
                    ->label('Received')
                    ->since()
                    ->tooltip(fn (Donation $record): ?string => $record->created_at?->format('d M Y, H:i'))
                    ->sortable(),
                TextColumn::make('phone')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('organisation')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('city')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('state')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('country')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('postcode')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('proof_path')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('consent_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('deleted_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'verified' => 'Verified',
                        'completed' => 'Completed',
                        'rejected' => 'Rejected',
                    ]),
                TernaryFilter::make('receipt_requested')
                    ->label('Receipt requested'),
                TrashedFilter::make(),
            ])
            ->recordActions([
                ViewAction::make()->slideOver(),
                EditAction::make()->slideOver(),
                DeleteAction::make(),
                ForceDeleteAction::make(),
                RestoreAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ])
            ->emptyStateHeading('No donations yet')
            ->emptyStateDescription('Monetary donations and bank transfer pledges will appear here.');
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageDonations::route('/'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
