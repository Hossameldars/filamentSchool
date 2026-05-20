<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TeacherResource\Pages;
use App\Models\School;
use App\Models\Teacher;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Table;

class TeacherResource extends Resource
{
    protected static ?string $model = Teacher::class;
public static function getTranslatableLocales(): array
    {
        return ['ar', 'en'];
    }
    protected static ?string $navigationIcon   = 'heroicon-o-academic-cap';
    protected static ?string $navigationLabel  = 'المعلمون';
    protected static ?string $modelLabel       = 'معلم';
    protected static ?string $pluralModelLabel = 'المعلمون';

    // ─────────────────────────────────────────────
    // FORM
    // ─────────────────────────────────────────────
  public static function form(Form $form): Form
{
    return $form->schema([

        // ── البيانات الشخصية ──────────────────────
        Forms\Components\Section::make('البيانات الشخصية')
            ->schema([
              Forms\Components\Select::make('school_id')
    ->relationship(name: 'school', titleAttribute: 'name')
    ->label('اسم المدرسة')
    ->searchable()
    ->preload()
    ->required(),
                Forms\Components\TextInput::make('name')
                    ->label('الاسم الكامل')
                    ->required()
                    ->maxLength(255),

                Forms\Components\TextInput::make('code')
                    ->label('كود المعلم')
                    ->required()
                    ->unique(Teacher::class, 'code', ignoreRecord: true)
                    ->maxLength(255),

                Forms\Components\TextInput::make('id_national')
                    ->label('الرقم القومي')
                    ->required()
                    ->unique(Teacher::class, 'id_national', ignoreRecord: true)
                    ->maxLength(14),

                Forms\Components\TextInput::make('phone_number')
                    ->label('رقم الهاتف')
                    ->tel()
                    ->required()
                    ->maxLength(20),

                Forms\Components\FileUpload::make('image')
                    ->label('الصورة الشخصية')
                    ->image()
                    ->directory('teachers')
                    ->columnSpanFull(),
            ])->columns(2),
              Forms\Components\Select::make('status')
                    ->label('حالة العمل')
                    ->required()
                    ->native(false)
                    ->options([
                        'علي راس العمل' => 'علي راس العمل',
                        'اجازة رعاية'   => 'اجازة رعاية',
                        'إجازة'         => 'إجازة',
                        'موقوف'         => 'موقوف',
                        'متقاعد'        => 'متقاعد',
                    ]),

        // ── بيانات الوظيفة ────────────────────────
        Forms\Components\Section::make('بيانات الوظيفة')
            ->schema([
                Forms\Components\Select::make('status')
                    ->label('حالة العمل')
                    ->required()
                    ->native(false)
                    ->options([
                        'علي راس العمل' => 'علي راس العمل',
                        'اجازة رعاية'   => 'اجازة رعاية',
                        'إجازة'         => 'إجازة',
                        'موقوف'         => 'موقوف',
                        'متقاعد'        => 'متقاعد',
                    ]),

                Forms\Components\Select::make('type_job')
                    ->label('نوع الوظيفة')
                    ->required()
                    ->native(false)
                    ->options([
                        'اساسي'      => 'اساسي',
                        'منتدب جزئي' => 'منتدب جزئي',
                        'منتدب كلي'  => 'منتدب كلي',
                        'حصة'        => 'حصة',
                    ]),

                Forms\Components\TextInput::make('Job_title')
                    ->label('المسمى الوظيفي')
                    ->required()
                    ->maxLength(255),

                Forms\Components\Select::make('Job_staff')
                    ->label('الوظيفة على الكادر')
                    ->required()
                    ->native(false)
                    ->options([
                        'معلم'       => 'معلم',
                        'معلم أول'   => 'معلم أول',
                        'معلم خبير'  => 'معلم خبير',
                        'موجه'       => 'موجه',
                        'وكيل مدرسة' => 'وكيل مدرسة',
                        'مدير مدرسة' => 'مدير مدرسة',
                        'إداري'      => 'إداري',
                        'فني'        => 'فني',
                    ]),

                Forms\Components\Select::make('grade')
                    ->label('المرحلة المُثبَّت عليها')
                    ->required()
                    ->native(false)
                    ->options([
                        'ابتدائي' => 'ابتدائي',
                        'إعدادي'  => 'إعدادي',
                        'ثانوي'   => 'ثانوي',
                    ]),
            ])->columns(2),

        // ── المؤهلات العلمية ──────────────────────
        Forms\Components\Section::make('المؤهلات العلمية')
            ->schema([
                Forms\Components\Select::make('graduated')
                    ->label('جهة التخرج')
                    ->required()
                    ->native(false)
                    ->searchable()
                    ->options([
                        'كلية التربية'  => 'كلية التربية',
                        'كلية العلوم'   => 'كلية العلوم',
                        'كلية الآداب'   => 'كلية الآداب',
                        'كلية التجارة'  => 'كلية التجارة',
                        'كلية الهندسة'  => 'كلية الهندسة',
                        'معهد عالي'     => 'معهد عالي',
                        'أخرى'          => 'أخرى',
                    ]),

                Forms\Components\Select::make('Specialization')
                    ->label('التخصص')
                    ->required()
                    ->native(false)
                    ->searchable()
                    ->options([
                        'اللغة العربية'    => 'اللغة العربية',
                        'اللغة الإنجليزية' => 'اللغة الإنجليزية',
                        'اللغة الفرنسية'   => 'اللغة الفرنسية',
                        'الرياضيات'        => 'الرياضيات',
                        'العلوم'           => 'العلوم',
                        'الفيزياء'         => 'الفيزياء',
                        'الكيمياء'         => 'الكيمياء',
                        'الأحياء'          => 'الأحياء',
                        'التاريخ'          => 'التاريخ',
                        'الجغرافيا'        => 'الجغرافيا',
                        'التربية الدينية'  => 'التربية الدينية',
                        'التربية البدنية'  => 'التربية البدنية',
                        'التربية الفنية'   => 'التربية الفنية',
                        'الحاسب الآلي'     => 'الحاسب الآلي',
                        'أخرى'             => 'أخرى',
                    ]),

                Forms\Components\DatePicker::make('data_graduated')
                    ->label('تاريخ التخرج')
                    ->required()
                    ->native(false),
            ])->columns(2),

        // ── تواريخ التعيين ────────────────────────
        Forms\Components\Section::make('تواريخ التعيين')
            ->schema([
                Forms\Components\DatePicker::make('Date_of_appointment')
                    ->label('تاريخ التعيين')
                    ->required()
                    ->native(false),

                Forms\Components\DatePicker::make('Date_of_enrollment')
                    ->label('تاريخ الالتحاق بالمدرسة')
                    ->required()
                    ->native(false),
            ])->columns(2),
    ]);
}

    // ─────────────────────────────────────────────
    // TABLE
    // ─────────────────────────────────────────────
    public static function table(Table $table): Table
    {
        return $table
            ->columns([
              Tables\Columns\TextColumn::make('school.name')
    ->label('اسم المدرسة')
    ->searchable()
    ->sortable(),
    Tables\Columns\TextColumn::make('school.educational_administrations')
    ->label('الادارة')
    ->searchable()
    ->sortable(),
      Tables\Columns\TextColumn::make('school.category')
    ->label('الفئة')
    ->searchable()
    ->sortable(),
                Tables\Columns\ImageColumn::make('image')
                    ->label('الصورة')
                    ->circular(),

                Tables\Columns\TextColumn::make('name')
                    ->label('الاسم')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('code')
                    ->label('الكود')
                    ->searchable()
                    ->badge()
                    ->color('gray'),

                Tables\Columns\TextColumn::make('phone_number')
                    ->label('الهاتف')
                    ->searchable(),

                Tables\Columns\TextColumn::make('status')
                    ->label('الحالة')
                    ->badge()
                  
                  ,

                Tables\Columns\TextColumn::make('type_job')
                    ->label('نوع الوظيفة')
                    ->badge()
                    ->color('info')
                    ->formatStateUsing(fn ($state) => match ($state) {
                        'full_time'  => 'دوام كامل',
                        'part_time'  => 'دوام جزئي',
                        'contract'   => 'عقد مؤقت',
                        'substitute' => 'بديل',
                        default      => $state,
                    }),

                Tables\Columns\TextColumn::make('Job_title')
                    ->label('المسمى الوظيفي')
                    ->searchable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('Specialization')
                    ->label('التخصص')
                    ->formatStateUsing(fn ($state) => match ($state) {
                        'arabic'    => 'اللغة العربية',
                        'english'   => 'اللغة الإنجليزية',
                        'french'    => 'اللغة الفرنسية',
                        'math'      => 'الرياضيات',
                        'science'   => 'العلوم',
                        'physics'   => 'الفيزياء',
                        'chemistry' => 'الكيمياء',
                        'biology'   => 'الأحياء',
                        'history'   => 'التاريخ',
                        'geography' => 'الجغرافيا',
                        'religion'  => 'التربية الدينية',
                        'sport'     => 'التربية البدنية',
                        'art'       => 'التربية الفنية',
                        'computer'  => 'الحاسب الآلي',
                        'other'     => 'أخرى',
                        default     => $state,
                    })
                    ->searchable(),

                Tables\Columns\TextColumn::make('grade')
                    ->label('المرحلة')
                    ->badge()
                    ->color('primary')
                    ->formatStateUsing(fn ($state) => match ($state) {
                        'primary_1'   => 'الصف الأول الابتدائي',
                        'primary_2'   => 'الصف الثاني الابتدائي',
                        'primary_3'   => 'الصف الثالث الابتدائي',
                        'primary_4'   => 'الصف الرابع الابتدائي',
                        'primary_5'   => 'الصف الخامس الابتدائي',
                        'primary_6'   => 'الصف السادس الابتدائي',
                        'prep_1'      => 'الصف الأول الإعدادي',
                        'prep_2'      => 'الصف الثاني الإعدادي',
                        'prep_3'      => 'الصف الثالث الإعدادي',
                        'secondary_1' => 'الصف الأول الثانوي',
                        'secondary_2' => 'الصف الثاني الثانوي',
                        'secondary_3' => 'الصف الثالث الثانوي',
                        default       => $state,
                    }),

                Tables\Columns\TextColumn::make('Job_staff')
                    ->label('الوظيفة على الكادر')
                    ->formatStateUsing(fn ($state) => match ($state) {
                        'teacher'        => 'معلم',
                        'senior_teacher' => 'معلم أول',
                        'head_teacher'   => 'معلم خبير',
                        'supervisor'     => 'موجه',
                        'vice_principal' => 'وكيل مدرسة',
                        'principal'      => 'مدير مدرسة',
                        'admin'          => 'إداري',
                        'technician'     => 'فني',
                        default          => $state,
                    })
                    ->toggleable(),

                Tables\Columns\TextColumn::make('Date_of_appointment')
                    ->label('تاريخ التعيين')
                    ->date('Y/m/d')
                    ->sortable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('Date_of_enrollment')
                    ->label('تاريخ الالتحاق')
                    ->date('Y/m/d')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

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
  Tables\Filters\SelectFilter::make('school_category')
    ->label('الفئات')
    ->relationship('school', 'category')
    ->native(false)
    ->options([
        'Official_languages'      => 'لغات رسمية',
        'Distinguished_Languages' => 'لغات مميزة',
    ]),
            
    
  Tables\Filters\SelectFilter::make('graduated')
    ->label('المؤهل')
    ->options(
        Teacher::pluck('graduated', 'graduated')->toArray()
    ),
      Tables\Filters\SelectFilter::make('Specialization')
    ->label('التخصص')
    ->options(
        Teacher::pluck('Specialization', 'Specialization')->toArray()
    ),
      Tables\Filters\SelectFilter::make('status')
    ->label('حاله العمل')
    ->options(
        Teacher::pluck('status', 'status')->toArray()
    ),
    Tables\Filters\SelectFilter::make('type_job')
    ->label('نوع الوظيفة')
    ->options(
        Teacher::pluck('type_job', 'type_job')->toArray()
    ),
      Tables\Filters\SelectFilter::make('Job_staff')
    ->label('الوظيفه علي الكادر')
    ->options(
        Teacher::pluck('Job_staff', 'Job_staff')->toArray()
    ),
      Tables\Filters\SelectFilter::make('grade')
    ->label('المرحلة المُثبَّت عليها')
    ->options(
        Teacher::pluck('grade', 'grade')->toArray()
    ),
            ])
             ->filtersLayout(FiltersLayout::AboveContent) 
        ->filtersTriggerAction(
            fn (Tables\Actions\Action $action) => $action->button()
        )
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make()
                    ->modalHeading('حذف المعلم')
                    ->modalDescription('هل أنت متأكد؟ سيتم حذف بيانات المعلم نهائياً.')
                    ->modalSubmitActionLabel('نعم، احذف')
                    ->successNotificationTitle('تم حذف المعلم بنجاح'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }

    // ─────────────────────────────────────────────
    // RELATIONS & PAGES
    // ─────────────────────────────────────────────
    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListTeachers::route('/'),
            'create' => Pages\CreateTeacher::route('/create'),
            'view'   => Pages\ViewTeacher::route('/{record}'),
            'edit'   => Pages\EditTeacher::route('/{record}/edit'),
        ];
    }
}