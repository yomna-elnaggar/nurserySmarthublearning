<?php

namespace App\Http\Controllers\dashboard\kid;

use ZipArchive;
use App\Models\File;
use App\Models\Folder;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;


class FolderController extends Controller
{
    public function download($id)
    {
        
        $folder = Folder::find($id);
    
        if (!$folder) {
            toastr()->escapeHtml(false)->addError('Folder not found');
            return redirect()->back();
        }
    
        $folderName = $folder->name; 
        $zipFileName = "{$folderName}.zip";
        $zipFilePath = public_path($zipFileName);
    
        $files = File::where('folder_id', $folder->id)->get();
    
        if ($files->isEmpty()) {
            toastr()->escapeHtml(false)->addError('No files found in this folder');
            return redirect()->back();
        }
    
        $zip = new ZipArchive();
        if ($zip->open($zipFilePath, ZipArchive::CREATE | ZipArchive::OVERWRITE) === TRUE) {
            foreach ($files as $file) {
                $filePath = public_path("upload/Kid/{$file->filename}");
    
                if (file_exists($filePath)) {
                    $zip->addFile($filePath, $file->filename);
                }
            }
            $zip->close();
    
            // Stream the zip file for download and delete after download
            return response()->download($zipFilePath)->deleteFileAfterSend(true);
        } else {
            return redirect()->back()->with('error', 'Failed to create zip archive.');
        }
    }
    

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'kid_id' => 'required|integer',
        ]);
        Folder::create([
            'name' => $request->input('name'),
            'kid_id' => $request->input('kid_id'),
        ]);

        return response()->json(['success' => 'folder uploaded successfully.']);
    }
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);
    
        $folder = Folder::find($id);
        if (!$folder) {
            return response()->json(['success' => false, 'error' => 'Folder not found.']);
        }
    
        $folder->update([
            'name' => $request->name
        ]);
    
        return response()->json(['success' => true]);
    }
    
    public function show(string $id)
    {
        $folder = Folder::findOrFail($id);
        return view('backend.center-management.students.files', compact('folder'));
    }

   
    public function destroy($id)
    {
        $folder = Folder::findOrFail($id);
        if($folder->files){
            foreach($folder->files as $file){
                if($file->filename){
                    unlink('upload/Kid/'.$file->filename);
                }
            }
        }
        $folder->delete();

        return response()->json(['success' => true]);
    }

    public function fetchUpdatedData(Request $request)
    {
        $kid_id = $request->kid_id;
       // \Log::debug('kid_id Data:', $kid_id);
        $kidFolders = Folder::where('kid_id', $kid_id)->with('files')->get();
        $kidFiles = File::where('kid_id', $kid_id)->get();

        $kidFoldersArray = $kidFolders->toArray();
        $kidFilesArray = $kidFiles->toArray();
        $combinedData = array_merge($kidFoldersArray, $kidFilesArray);

        $data = view('components.students.folder', compact('combinedData'))->render();
        
        return response()->json(['html' => $data]);
    }

}
