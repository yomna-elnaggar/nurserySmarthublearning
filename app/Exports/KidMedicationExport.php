<?php
namespace App\Exports;

use App\Models\KidMedication;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class KidMedicationExport implements FromCollection, WithHeadings, WithMapping
{
    private $rowNumber = 0;
   	private $nurseryId;

    /**
     * Retrieve all KidMedications.
     *
     * @return \Illuminate\Support\Collection
     */
  
  
   	public function __construct($nurseryId = null)
    {
        $this->nurseryId = $nurseryId;
    }
    public function collection()
    {
        return KidMedication::where('nursery_id', $this->nurseryId)->get();
    }

    /**
     * Define the headings for the columns.
     *
     * @return array
     */
    public function headings(): array
    {
        return [
            '-',
            _('columns.name') ,
            __('columns.class_room') ,
            __('medication.Medication name'),
            __('medication.Dosage'),
            __('medication.Comments'),
        ];
    }

    /**
     * Map the data for each row.
     *
     * @param  \App\Models\KidMedication  $KidMedication
     * @return array
     */
    public function map($KidMedication): array
    {
        $this->rowNumber++;
        

        return [
            $this->rowNumber,
            $KidMedication->kid->name,
            $KidMedication->kid->classroom->name,
            $KidMedication->name,
            $KidMedication->dosage,
            $KidMedication->comment
        ];
    }
}
