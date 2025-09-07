<?php

namespace App\Http\Controllers\dashboard\kid;

use App\Models\File;
use App\Models\Folder;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class KidFilesController extends Controller
{
   
    public function store(Request $request)
    {
        try {
            if ($request->hasFile('files')) {
                $files = $request->file('files');
                foreach ($files as $file) {
                    if ($file->isValid()) {
                        $fileSize = $file->getSize(); 
                        $fileSizeInMB = round($fileSize / 1024 / 1024, 2);
                        $file_name = hexdec(uniqid()) . '.' . $file->getClientOriginalExtension();
                       
                        $file->move(public_path('upload/Kid/'), $file_name);
    
                        $save_url = $file_name;
    
                        File::create([
                            'folder_id' => $request->folder_id ?? null,
                            'filename' => $save_url,
                            'filesize' => $fileSizeInMB,
                            'kid_id' => $request->kid_id
                        ]);
                    } else {
                        throw new \Exception('Invalid file uploaded.');
                    }
                }
    
                return response()->json(['success' => 'Files uploaded successfully.']);
            } else {
                throw new \Exception('No files uploaded.');
            }
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }

    public function storeBlade(Request $request)
    {
        try {
            if ($request->hasFile('files')) {
                $files = $request->file('files');
                foreach ($files as $file) {
                    if ($file->isValid()) {
                     
                     $fileSize = $file->getSize(); 
                     $fileSizeInMB = round($fileSize / 1024 / 1024, 2);
                        $file_name = hexdec(uniqid()) . '.' . $file->getClientOriginalExtension();
                        
                         $file->move(public_path('upload/Kid/'), $file_name);
                        
                        
                        $save_url = $file_name;
    
                        File::create([
                            'folder_id' => $request->folder_id ?? null,
                            'filename' => $save_url,
                            'filesize' => $fileSizeInMB,
                           // 'kid_id'   => $request->kid_id
 
                        ]);
                    } else {
                        throw new \Exception('Invalid file uploaded.');
                    }
                }
    
                return redirect()->back()->with('success', 'Files uploaded successfully.');
            } else {
                throw new \Exception('No files uploaded.');
            }
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
    
    
 
   
    public function destroy($id)
    {
        
        if ( Auth::guard('admin')->user()->can('delete kid')) {
            try {
                $File = File::findOrFail($id);
                
               
                if($File->filename){
                    unlink('upload/Kid/'.$File->filename);
                    
                }
                $File->delete();
    
                return response()->json(['success' => true]);
            } catch (\Exception $e) {
                toastr()->escapeHtml(false)->addError(trans('message.failed'));
    
                return redirect()->back();
            }
        }
        else {
                
            return abort(403, 'Unauthorized action.');
        }
        
    }

    public function download($id)
    {
        $file = File::findOrFail($id);
        $filePath = '';
      
            $filePath = public_path('upload/Kid/' .$file->filename);
     
        if (file_exists($filePath)) {
            return response()->download($filePath, $file->filename);
        } else {
            abort(404, 'File not found.');
        }
    }
}
