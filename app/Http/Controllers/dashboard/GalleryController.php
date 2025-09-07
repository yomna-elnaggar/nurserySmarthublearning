<?php

namespace App\Http\Controllers\dashboard;

use App\Models\Gallery;
use App\Models\Classroom;
use App\Models\GalleryMedia;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use ZipArchive;
use Intervention\Image\Facades\Image;

class GalleryController extends Controller
{
    public function index()
    {
        if (Auth::guard('admin')->user()->can('access Gallery')) { 
        $nursery_id = Auth::guard('admin')->user()->nursery_id;
        $Gallerise = Gallery::whereHas('classroom', function ($q) use ($nursery_id) {
            $q->where('nursery_id', $nursery_id);
        })->latest()->get();
        $classrooms = Classroom::select('name','id')->where('nursery_id', $nursery_id)->get();

        return view('backend.gallery.index',compact('Gallerise','classrooms'));
        }else {

            return abort(403, 'Unauthorized action.');
        }
    }

    public function store(Request $request)
    {
        if (Auth::guard('admin')->user()->can('add Gallery')) {
            $validatedData = $request->validate([
                'name' => 'required|string',
                'classroom_id' => 'nullable|exists:classrooms,id',
            ]);
            $nursery_id = Auth::guard('admin')->user()->nursery_id;
            $Gallery = new Gallery;
            $Gallery->name = $validatedData['name'];
            $Gallery->classroom_id = $validatedData['classroom_id'] ?? null;
            $Gallery->nursery_id = $nursery_id;
            $Gallery->save();
            toastr()->closeButton()->addSuccess(trans('message.success'));

            return redirect()->back();

        } else {
            return abort(403, 'Unauthorized action.');
        }
    }

    public function update(Request $request, $id)
    {
        if (Auth::guard('admin')->user()->can('edit Gallery')) {  ///update add to update 
            
            $validatedData = $request->validate([
                'name' => 'required|string',
                'classroom_id' => 'nullable|exists:classrooms,id',
            ]);

            $gallery = Gallery::findOrFail($id);
            $gallery->name = $validatedData['name'];
            $gallery->classroom_id = $validatedData['classroom_id'];
            $gallery->save();

            toastr()->closeButton()->addSuccess(trans('message.success'));
            return redirect()->back();
          
        } else {
            return abort(403, 'Unauthorized action.');
        }
    }

    public function destroy($id)
    {
        if (Auth::guard('admin')->user()->can('delete Gallery')) {
            $Gallery = Gallery::findOrFail($id);
            if($Gallery->medias){
                foreach($Gallery->medias as $media){
                    if($media->image){
                        unlink($media->image);
                    }
                }
            } 
            $Gallery->delete();

            return redirect()->back()->with('success', 'Gallery deleted successfully.');
        } else {
            return abort(403, 'Unauthorized action.');
        }
    }

    public function show($id)
    {
        if (Auth::guard('admin')->user()->can('add Gallery')) { ///update add to access

            $Gallery = Gallery::findOrFail($id);
			$medias = $Gallery->medias()->paginate(10);

            return view('backend.gallery.showGallery',compact('Gallery','medias'));
            }else {
    
                return abort(403, 'Unauthorized action.');
            }
    }

    public function storeMedia(Request $request)
    {
         if (Auth::guard('admin')->user()->can('add Gallery')) {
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

                    if (in_array($extension, ['heic', 'heif'])) {
                        try {
                            $imagick = new \Imagick();
                            $imagick->readImage($file->getRealPath());
                            $imagick->setImageFormat('jpg');
                            $imagick->writeImage($save_path);
                            $imagick->clear();
                            $imagick->destroy();

                            // Resize the saved JPG using Intervention
                            $image = Image::make($save_path)
                                ->resize(900, null, function ($constraint) {
                                    $constraint->aspectRatio();
                                    $constraint->upsize();
                                })
                              	 ->encode('jpg', 60)
                                ->save($save_path);
                        } catch (\Exception $e) {
                            return back()->withErrors(['error' => 'حدث خطأ أثناء تحويل صورة HEIC: ' . $e->getMessage()]);
                        }
                    } else {
                        // Handle normal image files
                        $image = Image::make($file)
                            ->resize(900, null, function ($constraint) {
                                $constraint->aspectRatio();
                                $constraint->upsize();
                            })
                            ->encode('jpg', 60);

                        $image->save($save_path);
                    }

                    $Media = new GalleryMedia;
                    $Media->image = 'upload/gallery/' . $file_name;
                    $Media->gallery_id = $validatedData['gallery_id'] ?? null;
                    $Media->save();
                }
            }

            toastr()->closeButton()->addSuccess(trans('message.success'));
            return redirect()->back();
        } else {
            return abort(403, 'Unauthorized action.');
        }
    }

    public function search(Request $request)
    {
        $nursery_id = Auth::guard('admin')->user()->nursery_id;
        $query = $request->input('q');
        $Galleries = Gallery::where('name', 'LIKE', "%{$query}%")->whereHas('classroom', function ($q) use ($nursery_id) {
            $q->where('nursery_id', $nursery_id);
        })->get();
        $classrooms = Classroom::select('name','id')->where('nursery_id', $nursery_id)->get();
        return view('backend.gallery.search_results', compact('Galleries','classrooms'));

    }

    public function download($id)
    {
        $gallery = Gallery::find($id);
    
        if (!$gallery) {
            toastr()->escapeHtml(false)->addError('Gallery not found');
            return redirect()->back();
        }
    
        $folderName = $gallery->name; 
        $zipFileName = "{$folderName}.zip";
        $zipFilePath = public_path($zipFileName);
    
        $medias = GalleryMedia::where('gallery_id', $gallery->id)->get();
    
        if ($medias->isEmpty()) {
            toastr()->escapeHtml(false)->addError('No images found in this gallery');
            return redirect()->back();
        }
    
        $zip = new ZipArchive();
        if ($zip->open($zipFilePath, ZipArchive::CREATE | ZipArchive::OVERWRITE) === TRUE) {
            foreach ($medias as $media) {
                $filePath = public_path($media->image);
    
                if (file_exists($filePath)) {
                    
                    $fileName = basename($filePath); 
                    $zip->addFile($filePath, "{$folderName}/{$fileName}"); 
                }
            }
            $zip->close();
    
          
            return response()->download($zipFilePath)->deleteFileAfterSend(true);
        } else {
            return redirect()->back()->with('error', 'Failed to create zip archive.');
        }
    }
  
  
  public function deleteMedia($id)
  {
      $media = GalleryMedia::findOrFail($id);

      if (file_exists(public_path($media->image))) {
          unlink(public_path($media->image));
      }
      $media->delete();

      toastr()->closeButton()->addSuccess(trans('dashboard.Media deleted successfully.'));
      return redirect()->back();
  }

    
    


}
