<?php

namespace App\Filament\Desk;

use App\Filament\Desk\FinishedWorkResource\Pages;
use App\Models\FinishedWork;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class FinishedWorkResource extends Resource
{
    protected static ?string $model = FinishedWork::class;

    protected static ?string $navigationIcon = 'heroicon-o-check-badge';

    protected static ?string $navigationLabel = 'Done';

    protected static ?string $modelLabel = 'Done List';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('title')->label('Finished work')->required()->maxLength(180),
                Forms\Components\DatePicker::make('finished_on')->label('Finished'),
                Forms\Components\Select::make('effort')->label('Effort')->options(['small' => 'Small', 'medium' => 'Medium', 'large' => 'Large'])->required(),
                Forms\Components\Toggle::make('proud')->label('Worth keeping'),
                Forms\Components\Textarea::make('lesson')->label('Lesson')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')->label('Finished work')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('finished_on')->label('Finished')->date()->sortable(),
                Tables\Columns\TextColumn::make('effort')->label('Effort')->badge()->searchable(),
                Tables\Columns\IconColumn::make('proud')->label('Worth keeping')->boolean(),
                Tables\Columns\TextColumn::make('lesson')->label('Lesson')->limit(40)->toggleable(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRecords::route('/'),
            'create' => Pages\CreateRecord::route('/create'),
            'edit' => Pages\EditRecord::route('/{record}/edit'),
        ];
    }
}
