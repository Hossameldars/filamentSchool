<?php

namespace App\Exports;

use App\Models\Teacher;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class TeachersExport implements FromQuery, WithHeadings, WithMapping
{
    public function query()
    {
        return Teacher::query()->with('school');
    }

    public function headings(): array
    {
        return [
            'اسم المدرسة',
            'الإدارة التعليمية',
            'الفئة',
            'الاسم الكامل',
            'الكود',
            'الرقم القومي',
            'رقم الهاتف',
            'حالة العمل',
            'نوع الوظيفة',
            'المسمى الوظيفي',
            'الوظيفة على الكادر',
            'المرحلة',
            'جهة التخرج',
            'التخصص',
            'تاريخ التخرج',
            'تاريخ التعيين',
            'تاريخ الالتحاق بالمدرسة',
        ];
    }

    public function map($teacher): array
    {
        return [
            $teacher->school?->name,
            $teacher->school?->educational_administrations,
            $teacher->school?->category,
            $teacher->name,
            $teacher->code,
            $teacher->id_national,
            $teacher->phone_number,
            $teacher->status,
            $teacher->type_job,
            $teacher->Job_title,
            $teacher->Job_staff,
            $teacher->grade,
            $teacher->graduated,
            $teacher->Specialization,
            $teacher->data_graduated,
            $teacher->Date_of_appointment,
            $teacher->Date_of_enrollment,
        ];
    }
}