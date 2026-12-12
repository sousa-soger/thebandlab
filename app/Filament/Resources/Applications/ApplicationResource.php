<?php

namespace App\Filament\Resources\Applications;

use App\Enums\SubmissionStatus;
use App\Filament\Resources\Applications\Pages\ManageApplications;
use App\Filament\SubmissionEmailDisplay;
use App\Models\Application;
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
use Filament\Forms\Components\DatePicker;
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

class ApplicationResource extends Resource
{
    protected static ?string $model = Application::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedAcademicCap;

    protected static string|UnitEnum|null $navigationGroup = 'Inbox';

    protected static ?int $navigationSort = 1;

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
                Section::make('Applicant')
                    ->columns(2)
                    ->schema([
                        Select::make('lab_id')
                            ->relationship('lab', 'name'),
                        TextInput::make('application_type')
                            ->required(),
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
                        DatePicker::make('date_of_birth'),
                        TextInput::make('instrument_or_role'),
                    ]),
                Section::make('Background & review')
                    ->columns(2)
                    ->schema([
                        Textarea::make('experience')
                            ->columnSpanFull(),
                        Textarea::make('payload')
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
                Section::make('Applicant')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('first_name'),
                        TextEntry::make('last_name'),
                        TextEntry::make('email')
                            ->label('Email address')
                            ->copyable(),
                        TextEntry::make('phone')
                            ->copyable(),
                        TextEntry::make('lab.name')
                            ->label('Lab')
                            ->badge()
                            ->color('gray')
                            ->placeholder('-'),
                        TextEntry::make('application_type')
                            ->badge()
                            ->color('gray'),
                        TextEntry::make('instrument_or_role')
                            ->placeholder('-'),
                        TextEntry::make('date_of_birth')
                            ->date()
                            ->placeholder('-'),
                    ]),
                Section::make('Background & status')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('experience')
                            ->placeholder('-')
                            ->columnSpanFull(),
                        TextEntry::make('payload')
                            ->placeholder('-')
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
                            ->visible(fn (Application $record): bool => $record->trashed()),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('first_name')
                    ->label('Applicant')
                    ->formatStateUsing(fn (Application $record): string => trim($record->first_name.' '.$record->last_name))
                    ->description(fn (Application $record): string => $record->email)
                    ->searchable(['first_name', 'last_name', 'email'])
                    ->weight('medium'),
                TextColumn::make('lab.name')
                    ->label('Lab')
                    ->badge()
                    ->color('gray')
                    ->searchable(),
                TextColumn::make('application_type')
                    ->label('Type')
                    ->badge()
                    ->color('gray')
                    ->searchable(),
                TextColumn::make('instrument_or_role')
                    ->label('Instrument / role')
                    ->placeholder('-')
                    ->searchable(),
                TextColumn::make('status')
                    ->badge()
                    ->searchable(),
                SubmissionEmailDisplay::column(),
                TextColumn::make('created_at')
                    ->label('Submitted')
                    ->since()
                    ->tooltip(fn (Application $record): ?string => $record->created_at?->format('d M Y, H:i'))
                    ->sortable(),
                TextColumn::make('phone')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('date_of_birth')
                    ->date()
                    ->sortable()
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
            ->emptyStateHeading('No applications yet')
            ->emptyStateDescription('Programme applications submitted on the website will appear here.');
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageApplications::route('/'),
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
