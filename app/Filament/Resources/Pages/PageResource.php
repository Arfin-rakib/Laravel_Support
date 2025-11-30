<?php

namespace App\Filament\Resources\Pages;

use App\Filament\Resources\Pages\Pages\CreatePage;
use App\Filament\Resources\Pages\Pages\EditPage;
use App\Filament\Resources\Pages\Pages\ListPages;
use App\Filament\Resources\Pages\Schemas\PageForm;
use App\Models\Page;
use BackedEnum;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PageResource extends Resource
{
    protected static ?string $model = Page::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'PageResource';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                TextInput::make('title')->required()->placeholder('Enter title'),
                FileUpload::make('image')
                    ->disk('public')
                    ->directory('pages'),
                RichEditor::make('content')->placeholder('Enter content')->columnspan(2),
                Select::make('status')
                    ->options([
                        0 => 'Inactive',
                        1 => 'Active',
                    ]),
            ]);

    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')->label('Title')->searchable()->sortable(),
                TextColumn::make('status')
                    ->label('Status')
                    ->formatStateUsing(fn ($state) => $state == 1 ? 'Active' : 'Inactive')
                    ->sortable(),
                TextColumn::make('Edit')->label('Actions')
                    ->getStateUsing(
                        fn (Page $record): string => 'Edit'
                    )->url(
                        fn (Page $record): string => PageResource::getUrl('edit', ['record' => $record])
                    )->openUrlInNewTab(false),
            ]);
    }

    public static function edit(Page $record): EditPage
    {
        return EditPage::make()
            ->record($record)
            ->form(PageForm::getSchema());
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
            'index' => ListPages::route('/'),
            'create' => CreatePage::route('/create'),
            'edit' => EditPage::route('/{record}/edit'),
        ];
    }
}
