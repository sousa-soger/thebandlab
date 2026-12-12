<?php

namespace App\Filament\Resources\InKindDonations;

use App\Filament\Resources\InKindDonations\Pages\ManageInKindDonations;
use App\Filament\SubmissionEmailDisplay;
use App\Models\InKindDonation;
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
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use UnitEnum;

class InKindDonationResource extends Resource
{
    protected static ?string $model = InKindDonation::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedGift;

    protected static string|UnitEnum|null $navigationGroup = 'Inbox';

    protected static ?int $navigationSort = 4;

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
            'reviewing' => 'info',
            'accepted', 'completed', 'resolved' => 'success',
            'declined', 'rejected' => 'danger',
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
                Section::make('Offer & status')
                    ->columns(2)
                    ->schema([
                        TextInput::make('donation_type')
                            ->required(),
                        TextInput::make('status')
                            ->required()
                            ->default('pending'),
                        Textarea::make('description')
                            ->required()
                            ->columnSpanFull(),
                        Textarea::make('remarks')
                            ->columnSpanFull(),
                        DateTimePicker::make('consent_at')
                            ->required(),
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
                Section::make('Offer & delivery')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('donation_type')
                            ->badge()
                            ->color('gray'),
                        TextEntry::make('status')
                            ->badge()
                            ->color(fn (?string $state): string => self::statusColor($state)),
                        TextEntry::make('description')
                            ->columnSpanFull(),
                        TextEntry::make('remarks')
                            ->placeholder('-')
                            ->columnSpanFull(),
                        TextEntry::make('consent_at')
                            ->dateTime(),
                        SubmissionEmailDisplay::details(),
                        TextEntry::make('created_at')
                            ->dateTime()
                            ->placeholder('-'),
                        TextEntry::make('updated_at')
                            ->dateTime()
                            ->placeholder('-'),
                        TextEntry::make('deleted_at')
                            ->dateTime()
                            ->visible(fn (InKindDonation $record): bool => $record->trashed()),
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
                    ->formatStateUsing(fn (InKindDonation $record): string => trim(($record->salutation ? $record->salutation.' ' : '').$record->first_name.' '.$record->last_name))
                    ->description(fn (InKindDonation $record): string => $record->email)
                    ->searchable(['first_name', 'last_name', 'email'])
                    ->weight('medium'),
                TextColumn::make('donation_type')
                    ->label('Type')
                    ->badge()
                    ->color('gray')
                    ->searchable(),
                TextColumn::make('organisation')
                    ->placeholder('-')
                    ->searchable(),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (?string $state): string => self::statusColor($state))
                    ->searchable(),
                SubmissionEmailDisplay::column(),
                TextColumn::make('created_at')
                    ->label('Received')
                    ->since()
                    ->tooltip(fn (InKindDonation $record): ?string => $record->created_at?->format('d M Y, H:i'))
                    ->sortable(),
                TextColumn::make('phone')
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
                        'reviewing' => 'Reviewing',
                        'accepted' => 'Accepted',
                        'declined' => 'Declined',
                    ]),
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
            ->emptyStateHeading('No in-kind donations yet')
            ->emptyStateDescription('Instrument and equipment offers submitted via the support page will appear here.');
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageInKindDonations::route('/'),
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
