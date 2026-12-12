<?php

namespace App\Filament\Resources\ContactSubmissions;

use App\Enums\SubmissionStatus;
use App\Filament\Resources\ContactSubmissions\Pages\ManageContactSubmissions;
use App\Filament\SubmissionEmailDisplay;
use App\Models\ContactSubmission;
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
use Filament\Forms\Components\Select;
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

class ContactSubmissionResource extends Resource
{
    protected static ?string $model = ContactSubmission::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedInbox;

    protected static string|UnitEnum|null $navigationGroup = 'Inbox';

    protected static ?int $navigationSort = 2;

    public static function getNavigationBadge(): ?string
    {
        $count = static::getModel()::where('status', SubmissionStatus::New)->count();

        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Sender details')
                    ->columns(2)
                    ->schema([
                        Select::make('lab_id')
                            ->relationship('lab', 'name'),
                        TextInput::make('name')
                            ->required(),
                        TextInput::make('email')
                            ->label('Email address')
                            ->email()
                            ->required(),
                        TextInput::make('phone')
                            ->tel(),
                    ]),
                Section::make('Message & status')
                    ->columns(2)
                    ->schema([
                        TextInput::make('subject')
                            ->required()
                            ->columnSpanFull(),
                        Textarea::make('message')
                            ->required()
                            ->columnSpanFull(),
                        Select::make('status')
                            ->options(SubmissionStatus::class)
                            ->default('new')
                            ->required(),
                        DateTimePicker::make('consent_at')
                            ->required(),
                    ]),
            ]);
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Sender details')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('name'),
                        TextEntry::make('lab.name')
                            ->label('Lab')
                            ->badge()
                            ->color('gray')
                            ->placeholder('General'),
                        TextEntry::make('email')
                            ->label('Email address')
                            ->copyable(),
                        TextEntry::make('phone')
                            ->placeholder('-')
                            ->copyable(),
                    ]),
                Section::make('Enquiry & delivery')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('subject')
                            ->columnSpanFull(),
                        TextEntry::make('message')
                            ->columnSpanFull(),
                        TextEntry::make('status')
                            ->badge(),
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
                            ->visible(fn (ContactSubmission $record): bool => $record->trashed()),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('name')
                    ->description(fn (ContactSubmission $record): string => $record->email)
                    ->searchable(['name', 'email'])
                    ->weight('medium'),
                TextColumn::make('subject')
                    ->limit(44)
                    ->searchable(),
                TextColumn::make('lab.name')
                    ->label('Lab')
                    ->badge()
                    ->color('gray')
                    ->placeholder('General')
                    ->searchable(),
                TextColumn::make('status')
                    ->badge()
                    ->searchable(),
                SubmissionEmailDisplay::column(),
                TextColumn::make('created_at')
                    ->label('Received')
                    ->since()
                    ->tooltip(fn (ContactSubmission $record): ?string => $record->created_at?->format('d M Y, H:i'))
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
                    ->options(SubmissionStatus::class),
                SelectFilter::make('lab_id')
                    ->label('Lab')
                    ->relationship('lab', 'name'),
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
            ->emptyStateHeading('No enquiries yet')
            ->emptyStateDescription('Messages submitted via the contact and booking forms will appear here.');
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageContactSubmissions::route('/'),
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
