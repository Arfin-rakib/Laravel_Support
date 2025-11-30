<?php

namespace App\Filament\Resources\Faqs;

use App\Filament\Resources\Faqs\Pages\CreateFaq;
use App\Filament\Resources\Faqs\Pages\EditFaq;
use App\Filament\Resources\Faqs\Pages\ListFaqs;
use App\Filament\Resources\Faqs\Schemas\FaqForm;
use App\Filament\Resources\Faqs\Tables\FaqsTable;
use App\Models\Faq;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Tables\Columns\TextColumn;

class FaqResource extends Resource
{
    protected static ?string $model = Faq::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'FaqResource';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                TextInput::make('question')
                    ->label('Question')
                    ->placeholder('Enter the frequently asked question here')
                    ->required(),
                RichEditor::make('answer')
                    ->label('Answer')
                    ->placeholder('Enter the answer to the question here')
                    ->columnSpan(2)
                    ->required(),
                Select::make('status')
                    ->label('Status')
                    ->options([
                        1 => 'Active',
                        0 => 'Inactive'
                    ])->required(),
            ]);

    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('question')->label('Question')->searchable()->sortable(),
                TextColumn::make('status')
                        ->label('Status')
                        ->formatStateUsing(fn ($state) => $state == 1 ? 'Active' : 'Inactive')
                        ->sortable(),
                    TextColumn::make('Edit')->label('Actions')
                        ->getStateUsing(
                            fn (Faq $record): string => 'Edit'
                        )->url(
                            fn (Faq $record): string => FaqResource::getUrl('edit', ['record' => $record])
                        )->openUrlInNewTab(false),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListFaqs::route('/'),
            'create' => CreateFaq::route('/create'),
            'edit' => EditFaq::route('/{record}/edit'),
        ];
    }
}
