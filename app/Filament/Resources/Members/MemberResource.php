<?php

namespace App\Filament\Resources\Members;

use App\Filament\Resources\Members\Pages\CreateMember;
use App\Filament\Resources\Members\Pages\EditMember;
use App\Filament\Resources\Members\Pages\ListMembers;
use App\Models\Member;
use BackedEnum;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class MemberResource extends Resource
{
    protected static ?string $model = Member::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'MemberResource';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                TextInput::make('name')->required()->placeholder('Enter Name'),
                TextInput::make('designation')->required()->placeholder('Designation'),
                TextInput::make('fb_url')->url()->label('Facebook URL')->placeholder('Facebook URL'),
                TextInput::make('in_url')->url()->label('Instagram URL')->placeholder('Instagram URL'),
                TextInput::make('tw_url')->url()->label('Twitter URL')->placeholder('Twitter URL'),
                FileUpload::make('image')
                    ->disk('public')
                    ->image(),
                Select::make('status')->options([
                    1 => 'Active',
                    0 => 'Inactive',
                ])->required()->placeholder('Select Status'),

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
                TextColumn::make('name')->label('Name')->sortable()->searchable(),
                TextColumn::make('designation')->label('Designation'),
                TextColumn::make('status')
                        ->label('Status')
                        ->formatStateUsing(fn ($state) => $state == 1 ? 'Active' : 'Inactive')
                        ->sortable(),
                TextColumn::make('Edit')->label('Actions')
                    ->getStateUsing(
                        fn (Member $record): string => 'Edit'
                    )->url(
                        fn (Member $record): string => MemberResource::getUrl('edit', ['record' => $record])
                    )->openUrlInNewTab(false),
            ]);
    }

    public static function getRelations(): array
    {
        return [

        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListMembers::route('/'),
            'create' => CreateMember::route('/create'),
            'edit' => EditMember::route('/{record}/edit'),
        ];
    }
}