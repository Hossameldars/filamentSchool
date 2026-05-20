<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SchoolResource\Pages;
use App\Filament\Resources\SchoolResource\RelationManagers;
use App\Models\School;
use Filament\Forms;
use Filament\Forms\Components\Section;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Table;
use Forms\Components\TextInput;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class SchoolResource extends Resource
{
    protected static ?string $model = School::class;
protected static ?string $navigationLabel  = 'المدارس';


protected static ?string $modelLabel = 'مدرسة';

protected static ?string $pluralModelLabel = 'المدارس';
    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                   Section::make('بيانات المدرسة الأساسية')
                ->description('البيانات الرئيسية للمدرسة')
                ->columns(2)
                ->schema([
            Forms\Components\TextInput::make('code')
                            ->label('الرقم التعريفي')
                            ->required()
                            ->unique(School::class, 'code', ignoreRecord: true)
                            ->maxLength(50),
                                Forms\Components\TextInput::make('name')
                            ->label('اسم المدرسة')
                            ->required()
                            ->maxLength(255),
                              Forms\Components\TextInput::make('governorate')
                            ->label('اسم المحافظة')
                            ->required()
                            ->maxLength(255),
                              Forms\Components\TextInput::make('educational_administrations')
                            ->label('اسم الاداره')
                            ->required()
                            ->maxLength(255),
                            Forms\Components\Select::make('category')
                           ->label('الفئة')
                            ->required()
                           ->options([
                            'لغات رسمية'   => 'لغات رسمية',
                                'لغات مميزة' => 'لغات مميزة',
                                 ]),
            ])
            ]);
            
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
              Tables\Columns\TextColumn::make('code')
                ->label('الرقم التعريفي')
                ->searchable()
                ->sortable()
                ->copyable()
                ->color('gray'),

            Tables\Columns\TextColumn::make('name')
                ->label('اسم المدرسة')
                ->searchable()
                ->sortable(),

            Tables\Columns\TextColumn::make('governorate')
                ->label('المحافظة')
                ->searchable()
                ->sortable()
                ->badge()
                ->color('info'),

            Tables\Columns\TextColumn::make('educational_administrations')
                ->label('الإدارة التعليمية')
                ->searchable()
                ->sortable()
                ->badge()
                ->color('warning'),

            Tables\Columns\TextColumn::make('category')
                ->label('الفئة')
                ->searchable()
                ->sortable()
                ->badge()
                ->color(fn ($state) => match($state) {
                    'Official_languages'      => 'info',
                    'Distinguished_Languages' => 'warning',
                    default                   => 'gray',
                })
                ->formatStateUsing(fn ($state) => match($state) {
                    'Official_languages'      => 'لغات رسمية',
                    'Distinguished_Languages' => 'لغات مميزة',
                    default                   => $state,
                }),

            Tables\Columns\TextColumn::make('created_at')
                ->label('تاريخ الإضافة')
                ->dateTime()
                ->sortable()
                ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                  Tables\Filters\SelectFilter::make('name')
    ->label('بيانات المدارس ')
    ->options(
        School::pluck('name', 'name')->toArray()
    ),
      Tables\Filters\SelectFilter::make('educational_administrations')
    ->label('الادارة التعليمية')
    ->options(
        School::pluck('educational_administrations', 'educational_administrations')->toArray()
    ),

    Tables\Filters\SelectFilter::make('category')
                ->label('الفئة')
                ->options([
                  'لغات رسمية'     => 'لغات رسمية',
                  'لغات مميزة' => 'لغات مميزة',
                ]),
            ])
            ->filtersLayout(FiltersLayout::AboveContent) 
        ->filtersTriggerAction(
            fn (Tables\Actions\Action $action) => $action->button()
        )
             
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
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
            'index' => Pages\ListSchools::route('/'),
            'create' => Pages\CreateSchool::route('/create'),
            'view' => Pages\ViewSchool::route('/{record}'),
            'edit' => Pages\EditSchool::route('/{record}/edit'),
        ];
    }
}
