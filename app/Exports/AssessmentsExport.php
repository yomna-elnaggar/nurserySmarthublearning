<?php

namespace App\Exports;

use App\Models\Assessment;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class AssessmentsExport implements FromCollection, WithHeadings
{
    protected $kidsIds;
    protected $month;
    protected $year;

    public function __construct($kidsIds, $month = null, $year = null)
    {
        $this->kidsIds = $kidsIds;
        $this->month = $month;
        $this->year = $year;
    }

    public function collection()
    {
        $query = Assessment::with(['kid', 'teacher', 'subject'])
            ->whereIn('kid_id', $this->kidsIds); // Filter assessments by kid IDs

        if ($this->month) {
            $query->whereMonth('date', $this->month);
        }

        if ($this->year) {
            $query->whereYear('date', $this->year);
        }

        return $query->get([
            'date',
            'generale_percentage',
            'subject_percentage',
            'share_with_parent',
            'kid_id',
            'teacher_id',
            'subject_id'
        ])->map(function ($assessment) {
            return [
                'Student Name' => $assessment->kid->name ?? 'N/A',
                'Teacher Name' => $assessment->teacher->name ?? 'N/A',
                'Subject' => $assessment->subject->name ?? 'N/A',
                'Subject Percentage' => $assessment->subject_percentage . ' %',
                'General Percentage' => $assessment->generale_percentage . ' %',
                'Date' => $assessment->date,
                'Share with Parent' => $assessment->share_with_parent == 'true' ? 'Yes' : 'No',
            ];
        });
    }

    public function headings(): array
    {
        return [
            'Student Name',
            'Teacher Name',
            'Subject',
            'Subject Percentage',
            'General Percentage',
            'Date',
            'Share with Parent',
        ];
    }
}
