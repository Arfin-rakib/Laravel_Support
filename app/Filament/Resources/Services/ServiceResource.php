<?php

namespace App\Filament\Resources\Services;

use App\Filament\Resources\Services\Pages\CreateService;
use App\Filament\Resources\Services\Pages\EditService;
use App\Filament\Resources\Services\Pages\ListServices;
use App\Filament\Resources\Services\Schemas\ServiceForm;
use App\Filament\Resources\Services\Tables\ServicesTable;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Tables\Columns\TextColumn;
use App\Models\Service;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ServiceResource extends Resource
    {
        protected static ?string $model = Service::class;

        protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

        protected static ?string $recordTitleAttribute = 'ServiceResource';

        public static function form(Schema $schema): Schema
        {
            
            return $schema
            ->schema([
                TextInput::make('title')
                    ->required()
                    ->placeholder('Enter Service Title'),

                TextInput::make('icon')
                    ->label('Icon Class')
                    ->placeholder('Enter Icon Class e.g. fas fa-user'),
                TextInput::make('short_desc')
                    ->label('Short Description')
                    ->maxLength(255)
                    ->placeholder('Enter Short Description'),
                RichEditor::make('description')
                    ->label('Description')
                    ->columnSpan(2)
                    ->placeholder('Start Writing...'),
                Select::make('status')
                    ->options([
                        1 => 'Active',
                        0 => 'Inactive',
                    ])
                    ->default(1)
                    ->required(),
                ]);
        }
        public static function table(Table $table): Table
        {
            return $table
                ->columns([
                    TextColumn::make('title')->label('Title')->searchable()->sortable(),
                    TextColumn::make('short_desc')->label('Short Description')->limit(50),
                    TextColumn::make('status')
                        ->label('Status')
                        ->formatStateUsing(fn ($state) => $state == 1 ? 'Active' : 'Inactive')
                        ->sortable(),
                    TextColumn::make('Edit')->label('Actions')
                        ->getStateUsing(
                            fn (Service $record): string => 'Edit'
                        )->url(
                            fn (Service $record): string => ServiceResource::getUrl('edit', ['record' => $record])
                        )->openUrlInNewTab(false),
                ])
                ->filters([
                    //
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
                'index' => ListServices::route('/'),
                'create' => CreateService::route('/create'),
                'edit' => EditService::route('/{record}/edit'),
            
            ];
        }
    }