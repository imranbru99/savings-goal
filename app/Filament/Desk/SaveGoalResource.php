<?php

namespace App\Filament\Desk;

use App\Filament\Desk\SaveGoalResource\Pages;
use App\Models\SaveGoal;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class SaveGoalResource extends Resource
{
    protected static ?string $model = SaveGoal::class;

    protected static ?string $navigationIcon = 'heroicon-o-archive-box';

    protected static ?string $navigationLabel = 'Jars';

    protected static ?string $modelLabel = 'Savings Goal';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('jar')->label('Jar')->required()->maxLength(180),
                Forms\Components\TextInput::make('target')->label('Target')->numeric(),
                Forms\Components\TextInput::make('saved')->label('Saved')->numeric(),
                Forms\Components\DatePicker::make('full_by')->label('Full by'),
                Forms\Components\Textarea::make('note')->label('Note')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('jar')->label('Jar')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('target')->label('Target')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('saved')->label('Saved')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('full_by')->label('Full by')->date()->sortable(),
                Tables\Columns\TextColumn::make('note')->label('Note')->limit(40)->toggleable(),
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
