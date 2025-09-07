<?php

namespace App\Http\Controllers\dashboard\tools;

use App\Http\Controllers\Controller;
use App\Models\Classroom;
use App\Models\Kid;
use App\Models\Nursery;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class CardController extends Controller
{
    // ======================= Cards

    public function studentCards(){

        return view('backend.tools.cards.students.studentsCards');
    }

    public function makeCardsStudent($card){
        $_CHECK = Auth::guard('admin')->user()->nursery_id;
        $nursery = Nursery::find($_CHECK);
        $logoPre = $nursery->image;
        $logo = isset($logoPre) ? asset('upload/logo/'.$logoPre) : asset(config('app.default_logo'));
      	

        $cardImages = [
            'card_one' => asset('cards/card_one.jpg'),
            'card_two' => asset('cards/card_two.jpg'),
            'card_three' => asset('cards/card_three.jpg')
        ];
        $calssroom = Classroom::where(function($q) use ($_CHECK) {
    			$q->where('status', 'active');
    			$q->where('nursery_id', $_CHECK);
			})->get();
        $getstudents = Kid::where('nursery_id', $_CHECK)->get();
        // dd($getstudents);
        $type_Blood = [
            'A+' => 'A+',
            'A-' => 'A-',
            'B+' => 'B+',
            'B-' => 'B-',
            'AB+' => 'AB+',
            'AB-' => 'AB-',
            'O+' => 'O+',
            'O-' => 'O-',
        ];
        
        $fontSizes = [ 
            '12' => '12',
            '14'=>'14',
            '16'=>'16', 
            '18'=>'18', 
        ];

        $cardImage = $cardImages[$card] ?? asset('cards/default.jpg');

        return view('backend.tools.cards.students.CreateCardsStudent', compact('fontSizes','type_Blood','getstudents','calssroom','cardImage', 'logo', 'card'));
    }


    public function createCardsStudent(Request $request)
    {
        $width = 90.9 * 2.83; // 88.9 mm in points
        $height = 55.98 * 2.83; // 53.98 mm in points
        $_CHECK = Auth::guard('admin')->user()->nursery_id;
        $nursery = Nursery::find($_CHECK);
        $logoPre = $nursery->image ? public_path('upload/logo/' . $nursery->image) : public_path(config('app.default_logo'));
        
        $validated = Validator::make($request->all(), [
            'student' => 'required',
            'classrom' => 'required',
            'bloodGroup' => 'required',
            'S_Date' => 'required',
            'card_type' => 'required'
        ]);
        if($validated->fails()){
            return redirect()->back()->withErrors($validated)->withInput();
        }
        

        $data = [
            'student' => Kid::find($request->student)->name,
            'classroom' => Classroom::find($request->classrom)->name,
            'bloodGroup' => $request->bloodGroup,
            'date' => $request->S_Date,
            'logo' => $logoPre,
            'fontColor' => $request->fontColor ?: '#000000',
            'fontSizeName' => $request->fontSizeName ?: 32,
            'fontSizeBody' => $request->fontSizeNameBody ?: 12,
        ];
        // dd($data);
        $template = $this->getTemplate($request->card_type);

        $pdf = Pdf::loadView($template, $data);
        
        $pdf->setPaper([0, 0, $width, $height], 'landscape');
        return $pdf->download('card-' . random_int(1, 10) . '.pdf');
    }

    public function getTemplate(string $card_type): string
    {
        $templateView = match ($card_type) {
            'card_one' => 'backend.tools.cards.students.templates_cards.tempOne',
            'card_two' => 'backend.tools.cards.students.templates_cards.tempTwo',
            'card_three' => 'backend.tools.cards.students.templates_cards.tempThree',
            default => 'backend.tools.cards.students.templates_cards.default',
        };

        return $templateView;
    }


    //======================= Certificates

    public function certificates(){
        return view('backend.tools.certification.certification');
    }

    public function makeCertificates($card){
        $_CHECK = Auth::user()->nursery_id;
        $nursery = Nursery::find($_CHECK);
        $logoPre = $nursery->image;
        $logo = isset($logoPre) ? asset('upload/logo/'.$logoPre) : asset(config('app.default_logo'));

        $cardImages = [
            'certificate_one' => asset('certificate/certificate_one.jpg'),
            'certificate_two' => asset('certificate/certificate_two.jpg'),
        ];

        $cardImage = $cardImages[$card] ?? asset('certificate/default.jpg');

        $classrooms = Classroom::where(function($q) use ($_CHECK) {
    			$q->where('status', 'active');
    			$q->where('nursery_id', $_CHECK);
			})->get();
        $getstudents = Kid::where('nursery_id', $_CHECK)->get();

        
        return view('backend.tools.certification.students.CreateCertificateStudent', compact('getstudents', 'classrooms','cardImage', 'logo', 'card'));
    }

    public function createCertificatesStudent(Request $request) {
        $width = 150 * 2.83; // 88.9 mm in points
        $height = 220 * 2.83; // 53.98 mm in points
        $_CHECK = Auth::guard('admin')->user()->nursery_id;
        $nursery = Nursery::find($_CHECK);
        $logoPre = $nursery->image ? public_path('upload/logo/' . $nursery->image) : public_path(config('app.default_logo'));
        
        $validated = Validator::make($request->all(), [
            'student' => 'required',
            'classrom' => 'required',
            'date' => 'required',
            'signature' => 'required',
            'card_type' => 'required'
        ]);
        if($validated->fails()){
            return redirect()->back()->withErrors($validated)->withInput();
        }
        

        $data = [
            'student' => Kid::find($request->student)->name,
            'classroom' => Classroom::find($request->classrom)->name,
            'date' => $request->date,
            'logo' => $logoPre,
            'signature' => $request->signature,
            // 'fontColor' => $request->fontColor ?: '#000000',
            // 'fontSizeName' => $request->fontSizeName ?: 32,
            // 'fontSizeBody' => $request->fontSizeNameBody ?: 12,
        ];
        // dd($data);
        $template = $this->getTemplateCertificates($request->card_type);

        $pdf = Pdf::loadView($template, $data);
        
        $pdf->setPaper([0, 0, $width, $height], 'landscape');
        return $pdf->download('certificate-' . random_int(1, 10) . '.pdf');
    }

    public function getTemplateCertificates(string $card_type): string
    {
        $templateView = match ($card_type) {
            'certificate_one' => 'backend.tools.certification.students.template_cert.temp_one',
            'certificate_two' => 'backend.tools.certification.students.template_cert.temp_two',
            default => 'backend.tools.certification.students.template_cert.default',
        };

        return $templateView;
    }
}
