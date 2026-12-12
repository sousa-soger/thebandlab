<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\ContactSubmissions\ContactSubmissionResource;
use App\Filament\SubmissionEmailDisplay;
use App\Models\ContactSubmission;
use Filament\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class RecentSubmissionsWidget extends TableWidget
{
    protected static bool $isLazy = false;

    protected static ?int $sort = 3;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->heading('Recent enquiries')
            ->description('Latest contact submissions across The Band Lab.')
            ->query(
                ContactSubmission::query()
                    ->with(['lab', 'submissionEmails'])
                    ->latest('created_at')
                    ->latest('id')
                    ->limit(6)
            )
            ->paginated(false)
            ->columns([
                TextColumn::make('name')
                    ->description(fn (ContactSubmission $record): string => $record->email)
                    ->weight('medium'),
                TextColumn::make('subject')
                    ->limit(48),
                TextColumn::make('lab.name')
                    ->label('Lab')
                    ->badge()
                    ->color('gray')
                    ->placeholder('General'),
                TextColumn::make('status')
                    ->badge(),
                SubmissionEmailDisplay::column(),
                TextColumn::make('created_at')
                    ->label('Received')
                    ->since()
                    ->tooltip(fn (ContactSubmission $record): ?string => $record->created_at?->format('d M Y, H:i')),
            ])
            ->headerActions([
                Action::make('viewAll')
                    ->label('View all enquiries')
                    ->url(ContactSubmissionResource::getUrl())
                    ->color('gray')
                    ->icon('heroicon-m-arrow-right'),
            ])
            ->emptyStateHeading('No enquiries yet')
            ->emptyStateDescription('New messages sent through the website contact form will appear here.');
    }
}
