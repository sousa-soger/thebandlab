<?php

namespace App\Filament;

use App\Models\SubmissionEmail;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Database\Eloquent\Model;

class SubmissionEmailDisplay
{
    public static function column(): TextColumn
    {
        return TextColumn::make('submissionEmails.status')
            ->label('Email Status')
            ->state(fn (Model $record) => $record->submissionEmails->all())
            ->formatStateUsing(fn (SubmissionEmail $state) => $state->audience.' · '.$state->status->getLabel())
            ->color(fn (SubmissionEmail $state) => $state->status->getColor())
            ->badge()
            ->listWithLineBreaks()
            ->placeholder('Not tracked');
    }

    public static function details(): RepeatableEntry
    {
        return RepeatableEntry::make('submissionEmails')
            ->label('Email Status')
            ->columnSpanFull()
            ->columns(2)
            ->schema([
                TextEntry::make('recipient')->label(fn (SubmissionEmail $record) => $record->audience.' email'),
                TextEntry::make('status')->badge(),
                TextEntry::make('updated_at')->label('Last update')->dateTime(),
                TextEntry::make('message_id')->label('Message ID')->copyable()->visible(fn (SubmissionEmail $record) => filled($record->message_id)),
                TextEntry::make('reason')->label('Failure reason')->visible(fn (SubmissionEmail $record) => filled($record->reason)),
                TextEntry::make('fallback_logged')->label('Fallback')->formatStateUsing(fn () => 'Saved to Laravel log')
                    ->visible(fn (SubmissionEmail $record) => $record->fallback_logged),
            ]);
    }
}
