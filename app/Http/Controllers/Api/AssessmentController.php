<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Assessment;
use App\Models\AssessmentCategory;
use App\Models\Classroom;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;


class AssessmentController extends Controller
{
    public function assessmentDetails(Request $request)
    {
        $teacher = auth()->user();

        $request->validate([
            'classroom_id' => 'required|exists:classrooms,id',
        ]);

        $classroom = Classroom::findOrFail($request->classroom_id);

        $subjects = $classroom->subjects()
            ->where('status', 'active')
            ->whereHas('teachers', function ($query) use ($teacher) {
                $query->where('teacher_id', $teacher->id);
            })
            ->get(['subjects.id as subject_id', 'subjects.name'])
            ->makeHidden(['pivot']);

        if ($subjects->isEmpty()) {
            return response()->json([
                'code' => 404,
                'status' => false,
                'data' => [],
                'message' => 'No subjects found for the teacher in this classroom.',
            ], 404);
        }

        $assessmentCategories = AssessmentCategory::select('id','name')
          ->where('status','active')
          ->where('nursery_id',$teacher->nursery_id)->get();

        return response()->json([
            'code' => 200,
            'status' => true,
            'data' => ['subjects'=>$subjects,'assessmentCategories'=>$assessmentCategories],
            'message' => 'Subjects retrieved successfully.',
        ], 200);
    }

    public function kidAssessment(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'kid_id' => 'required|exists:kids,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'code' => 422,
                'status' => false,
                'errors' => $validator->errors(),
                'message' => 'Validation error',
            ], 422);
        }

        $kid_id = $request->kid_id;
        $assessments = Assessment::where('kid_id', $kid_id)
            ->orderBy('date', 'asc')
            ->get(['id','date', 'generale_percentage']);

        if ($assessments->isNotEmpty()) {
            return response()->json([
                'code' => 200,
                'status' => true,
                'data' => $assessments,
                'message' => 'Assessments retrieved successfully',
            ], 200);
        } else {
            return response()->json([
                'code' => 200,
                'status' => false,
                'message' => 'Assessments not found',
            ], 200);
        }
    }

   public function store(Request $request)
  {
      // Validation rules
      $validator = Validator::make($request->all(), [
          'kid_id' => 'required|exists:kids,id',
          'subject_id' => 'required|exists:subjects,id',
          'comment' => 'nullable|string',
          'subject_percentage' => 'required|integer|min:0|max:100',
          'generale_percentage' => 'required|integer|min:0|max:100',
      ]);

      if ($validator->fails()) {
          return response()->json([
              'code' => 422,
              'status' => false,
              'errors' => $validator->errors(),
              'message' => 'Validation error',
          ], 422);
      }

      $teacher = auth()->user();
      $data = $request->all();

      $newImages = [];
      if ($request->hasFile('images')) {
          foreach ($request->file('images') as $image) {
              $image_name = hexdec(uniqid()) . '.' . $image->getClientOriginalExtension();
              $image->move(public_path('upload/assessment/'), $image_name);
              $save_url = 'upload/assessment/' . $image_name;
              $newImages[] = $save_url;
          }
      }

      $categoriesInput = $request->input('categories');
      $categories = [];

      if (!empty($categoriesInput)) {
          foreach ($categoriesInput as $id => $value) {
              $category = AssessmentCategory::find($id);
              if ($category) {
                  $categories[] = [
                      'name' => $category->name,
                      'value' => $value,
                  ];
              }
          }
      }

      if ($request->has('assessment_id')) {
          unset($data['assessment_id']);
          $assessment = Assessment::find($request->input('assessment_id'));
          if ($assessment) {
              // Handle images
              $existingImages = json_decode($assessment->images, true) ?? [];
              $allImages = array_merge($existingImages, $newImages);
              $data['images'] = json_encode($allImages);

              // Update categories
              $existingCategories = json_decode($assessment->categories, true) ?? [];
              $mergedCategories = array_replace_recursive($existingCategories, $categories);
              $data['categories'] = json_encode($mergedCategories);

              // Update assessment
              $data['teacher_id'] = $teacher->id;	
              $data['date'] = $assessment->date;
              $assessment->update($data);

              return response()->json([
                  'code' => 200,
                  'status' => true,
                  'data' => $assessment,
                  'message' => 'Assessment updated successfully',
              ], 200);
          } else {
              return response()->json([
                  'code' => 404,
                  'status' => false,
                  'message' => 'Assessment not found',
              ], 404);
          }
      } else {
          // Create new assessment
          $data['images'] = json_encode($newImages);
          $data['categories'] = json_encode($categories);
          $data['nursery_id'] = $teacher->nursery_id;
          $data['teacher_id'] = $teacher->id;	
          $data['date'] = Carbon::now()->toDateString();

          $assessment = Assessment::create($data);

          return response()->json([
              'code' => 201,
              'status' => true,
              'data' => $assessment,
              'message' => 'Assessment created successfully',
          ], 201);
      }
  }




    public function show(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'assessment_id' => 'required|exists:assessments,id',
        ]);
		 $teacher = auth()->user();
      
        if ($validator->fails()) {
            return response()->json([
                'code' => 422,
                'status' => false,
                'errors' => $validator->errors(),
                'message' => 'Validation error',
            ], 422);
        }

        $assessment_id = $request->assessment_id;
        $assessment = Assessment::with(['subject', 'teacher'])->findOrFail($request->assessment_id);

        if ($assessment) {
            // Decode and prepare images for response
            $decodedImages = json_decode($assessment->images, true);
            $assessment->images = is_array($decodedImages)
                ? array_map(fn($image) => url($image), $decodedImages)
                : [];

            // Decode and prepare categories for response
            $categories = json_decode($assessment->categories, true);

            $formattedCategories = [];
            if (is_array($categories)) {
                foreach ($categories as $category) {
                    if (isset($category['name']) && isset($category['value'])) {
                        $categoryModel = AssessmentCategory::where('name', $category['name'])
                          ->where('nursery_id',$teacher->nursery_id)
                          ->first();
                        if ($categoryModel) {
                            $formattedCategories[] = [
                                'id' => $categoryModel->id,
                                'name' => $category['name'],
                                'value' => $category['value'],
                            ];
                        }
                    }
                }
            }

            $assessment->categories = $formattedCategories;
            
             $assessment = [
                'id' => $assessment->id,
                'images' => $assessment->images,
                'date' => $assessment->date,
                'comment' =>$assessment->comment,
                'categories' => $assessment->categories,
                'subject_name' => $assessment->subject? $assessment->subject->name : '' ,
                'teacher_name' => $assessment->teacher ? $assessment->teacher->name : '',
                'subject_percentage' =>$assessment->subject_percentage,
                'generale_percentage' =>$assessment->generale_percentage,
                'kid_id' =>$assessment->kid_id,
                'subject_id' => $assessment->subject_id,
                'teacher_id' => $assessment->teacher_id,
            ];

            return response()->json([
                'code' => 200,
                'status' => true,
                'data' => $assessment,
                'message' => 'Assessment retrieved successfully',
            ], 200);
        } else {
            return response()->json([
                'code' => 404,
                'status' => false,
                'message' => 'Assessment not found',
            ], 404);
        }
    }
  
     public function deleteAssessmentImage(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'assessment_id' => 'required|exists:assessments,id',
            'image_url' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'code' => 422,
                'status' => false,
                'errors' => $validator->errors(),
                'message' => 'Validation error',
            ], 422);
        }

        $assessment = Assessment::find($request->assessment_id);

        if (!$assessment) {
            return response()->json([
                'code' => 404,
                'status' => false,
                'message' => 'Assessment not found',
            ], 404);
        }

        $images = json_decode($assessment->images, true) ?? [];

        // Extract the relative path and ensure it matches the format of the images array
        $fullUrl = $request->image_url;
        $relativePath = ltrim(str_replace(url('/'), '', $fullUrl), '/'); // Remove base URL and leading slash

        // Debugging output to verify paths
        // dd([$relativePath, $images]);

        // Check if the relative path exists in the images array
        if (!in_array($relativePath, $images)) {
            return response()->json([
                'code' => 404,
                'status' => false,
                'message' => 'Image not found in assessment',
            ], 404);
        }

        // Remove the image from the array
        $images = array_filter($images, fn($image) => $image !== $relativePath);

        // Update the assessment with the new images array
        $assessment->images = json_encode(array_values($images));
        $assessment->save();

        // Delete the image file from the server
        $filePath = public_path($relativePath);
        if (file_exists($filePath)) {
            unlink($filePath);
        }

        return response()->json([
            'code' => 200,
            'status' => true,
            'data' => $assessment,
            'message' => 'Image deleted successfully from assessment',
        ], 200);
    }


 	 //// parent api ///////
   public function parKidAssessment(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'kid_id' => 'required|exists:kids,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'code' => 422,
                'status' => false,
                'errors' => $validator->errors(),
                'message' => 'Validation error',
            ], 422);
        }

        $kid_id = $request->kid_id;
        $assessments = Assessment::where('kid_id', $kid_id)
            ->where('share_with_parent',true)
            ->orderBy('date', 'asc')
            ->get(['id','date', 'generale_percentage']);

        if ($assessments->isNotEmpty()) {
            return response()->json([
                'code' => 200,
                'status' => true,
                'data' => $assessments,
                'message' => 'Assessments retrieved successfully',
            ], 200);
        } else {
            return response()->json([
                'code' => 200,
                'status' => false,
                'message' => 'Assessments not found',
            ], 200);
        }
    }

}
