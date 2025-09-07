<?php

namespace App\Http\Controllers\Api\teacherApp;

use App\Models\Gallery;
use App\Models\Classroom;
use App\Models\GalleryMedia;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Intervention\Image\Facades\Image;

class GalleryController extends Controller
{
    public function index(Request $request)
    {
        $teacher = auth()->user();
        $nursery_id = $teacher->nursery_id;
		$classrooms = $teacher->classrooms->pluck('id') ;
        $request->validate([
            'perPage' => 'integer|min:1',
            'page' => 'integer|min:1',
        ]);

        $perPage = $request->input('perPage', 10);
        $page = $request->input('page', 1);

        $Galleries = Gallery::where('nursery_id', $nursery_id)
              ->whereIn('classroom_id', $classrooms)
            ->paginate($perPage, ['*'], 'page', $page);

        $GalleriesData = $Galleries->map(function ($Gallery) {
            return [
                'id' => $Gallery->id,
                'name' => $Gallery->name,
                'classroom_id' => $Gallery->classroom_id,
            ];
        });

        $response = [
            'code' => 200,
            'status' => true,
            'data' => $GalleriesData,
            'pagination' => [
                'current_page' => $Galleries->currentPage(),
                'last_page' => $Galleries->lastPage(),
                'per_page' => $Galleries->perPage(),
                'total' => $Galleries->total(),
            ],
            'message' => 'success',
        ];

        return response()->json($response, 200);
    }


    public function classroom(Request $request)
    {
        $teacher = auth()->user();
        $nursery_id = $teacher->nursery_id;
        $classrooms = $teacher->classrooms()->select('classrooms.name', 'classrooms.id')->get()->makeHidden('pivot');

        $response = [
            'code' => 200,
            'status' => true,
            'data' => $classrooms,
            'message' => 'success',
        ];

        return response()->json($response, 200);
    }


    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string',
            'classroom_id' => 'nullable|exists:classrooms,id',
        ]);
        $teacher = auth()->user();
        $Gallery = new Gallery;
        $Gallery->name = $validatedData['name'];
        $Gallery->classroom_id = $validatedData['classroom_id'] ?? null;
        $Gallery->nursery_id = $teacher ->nursery_id;
        $Gallery->teacher_id = $teacher ->id;
        $Gallery->save();

        $success['code'] = 200;
        $success['status'] = true;
        $success['message'] = 'save Gallery successfly';
        return response()->json($success, 200);


    }


    public function storeMedia(Request $request)
    {
        $validatedData = $request->validate([
            'files.*' => 'required|file|mimetypes:image/*',
            'gallery_id' => 'nullable|exists:galleries,id',
        ]);

        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $file) {
                $extension = strtolower($file->getClientOriginalExtension());
                $unique_id = hexdec(uniqid());
                $file_name = $unique_id . '.jpg';
                $save_path = public_path('upload/gallery/' . $file_name);

                // Handle HEIC/HEIF using Imagick
                if (in_array($extension, ['heic', 'heif'])) {
                    try {
                        $imagick = new \Imagick();
                        $imagick->readImage($file->getRealPath());
                        $imagick->setImageFormat('jpg');
                        $imagick->writeImage($save_path);
                        $imagick->clear();
                        $imagick->destroy();

                        // Resize with Intervention after conversion
                        $image = Image::make($save_path)
                            ->resize(900, null, function ($constraint) {
                                    $constraint->aspectRatio();
                                    $constraint->upsize();
                                })
                              	->encode('jpg', 50)
                                ->save($save_path);
                    } catch (\Exception $e) {
                        return response()->json([
                            'code' => 500,
                            'status' => false,
                            'message' => 'خطأ أثناء تحويل صورة HEIC: ' . $e->getMessage(),
                        ], 500);
                    }
                } else {
                    // Regular image handling with Intervention
                    $image = Image::make($file)
                        ->resize(900, null, function ($constraint) {
                            $constraint->aspectRatio();
                            $constraint->upsize();
                        })
                        ->encode('jpg', 50);

                    $image->save($save_path);
                }

                // Save to database
                $Media = new GalleryMedia;
                $Media->image = 'upload/gallery/' . $file_name;
                $Media->gallery_id = $validatedData['gallery_id'] ?? null;
                $Media->save();
            }
        }

        return response()->json([
            'code' => 200,
            'status' => true,
            'message' => 'تم حفظ الصور بنجاح'
        ], 200);
    }


    public function show(Request $request)
    {
        $gallery = Gallery::find($request->id);

        if (!$gallery) {
            return response()->json([
                'code' => 404,
                'status' => false,
                'message' => 'Gallery not found',
            ], 404);
        }

        $perPage = $request->input('perPage', 10);
        $page = $request->input('page', 1);

        $medias = $gallery->medias()->paginate($perPage, ['*'], 'page', $page);

        $data = $medias->map(function ($media) {
            return [
                'id' => $media->id,
                'image' => url($media->image),
                'gallery_id' => $media->gallery_id,
            ];
        });

        return response()->json([
            'code' => 200,
            'status' => true,
            'data' => $data,
            'pagination' => [
                'current_page' => $medias->currentPage(),
                'last_page' => $medias->lastPage(),
                'per_page' => $medias->perPage(),
                'total' => $medias->total(),
            ],
            'message' => 'Gallery retrieved successfully',
        ], 200);
    }




}
