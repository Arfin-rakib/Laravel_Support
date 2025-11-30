<?php

namespace App\Filament\Resources\Articles;

use App\Filament\Resources\Articles\Pages\CreateArticle;
use App\Filament\Resources\Articles\Pages\EditArticle;
use App\Filament\Resources\Articles\Pages\CreateResource;
use App\Filament\Resources\Articles\Pages\ListArticles;
use App\Models\Article;
use App\Models\Category;
use BackedEnum;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;


class ArticleResource extends Resource
{
    protected static ?string $model = Article::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'ArticleResource';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                TextInput::make('title')
                    ->required()
                    ->placeholder('Enter article title'),
                Select::make('category_id')
                    ->label('Category')
                    ->options(Category::all()->pluck('name', 'id')),
                TextInput::make('author')
                    ->placeholder('Enter author name'),
                FileUpload::make('image')
                    ->disk('public')
                    ->image(),
                RichEditor::make('content')
                    ->columnSpan(2)
                    ->placeholder('Start Writing...'),
                Select::make('status')
                    ->options([
                        1 => 'Active',
                        0 => 'Inactive',
                    ])
                    ->default(1),

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image')
                    ->disk('public')
                    ->width(100)
                    ->circular(),
                TextColumn::make('title')->label('Title')->sortable()->searchable(),
                TextColumn::make('author'),
                TextColumn::make('status')
                        ->label('Status')
                        ->formatStateUsing(fn ($state) => $state == 1 ? 'Active' : 'Inactive')
                        ->sortable(),
                TextColumn::make('Edit')->label('Actions')
                        ->getStateUsing(
                            fn (Article $record): string => 'Edit'
                        )->url(
                            fn (Article $record): string => ArticleResource::getUrl('edit', ['record' => $record])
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
            'index' => ListArticles::route('/'),
            'create' => CreateArticle::route('/create'),
            'edit' => EditArticle::route('/{record}/edit'),
        ];
    }
}
