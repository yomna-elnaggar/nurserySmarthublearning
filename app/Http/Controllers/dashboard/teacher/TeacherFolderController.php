<?php

namespace App\Http\Controllers\dashboard\teacher;

use ZipArchive;
use App\Models\TeacherFile;
use Illuminate\Http\Request;
use App\Models\TeacherFolder;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;

class TeacherFolderController extends Controller
{
    public function store(Request $request)
    {
    
        $request->validate([
            'name' => 'required|string|max:255',
            'teacher_id' => 'required|integer',
        ]);
        TeacherFolder::create([
            'name' => $request->input('name'),
            'teacher_id' => $request->input('teacher_id'),
        ]);

        return response()->json(['success' => 'folder uploaded successfully.']);
    }
    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $folder = TeacherFolder::findOrFail($id);
        
        return view('backend.center-management.teachers.files', compact('folder'));
    }
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);
    
        $folder = TeacherFolder::find($id);
        if (!$folder) {
            return response()->json(['success' => false, 'error' => 'Folder not found.']);
        }
    
        $folder->update([
            'name' => $request->name
        ]);
    
        return response()->json(['success' => true]);
    }

    public function destroy($id)
    {
      
        $folder = TeacherFolder::findOrFail($id);
        if($folder->files){
            foreach($folder->files as $file){
                if($file->filename){
                    unlink('upload/teacher/' .$file->filename);
                }
            }
        } 
        $folder->delete();

        return response()->json(['success' => true]);
    }

    public function download($id)
    {
       
        $folder = TeacherFolder::find($id);
    
        if (!$folder) {
            toastr()->escapeHtml(false)->addError('Folder not found');
            return redirect()->back();
        }
    
        $folderName = $folder->name; 
        $zipFileName = "{$folderName}.zip";
        $zipFilePath = public_path($zipFileName);
    
        $files = TeacherFile::where('folder_id', $folder->id)->get();
    
        if ($files->isEmpty()) {
            toastr()->escapeHtml(false)->addError('No files found in this folder');
            return redirect()->back();
        }
    
        $zip = new ZipArchive();
        if ($zip->open($zipFilePath, ZipArchive::CREATE | ZipArchive::OVERWRITE) === TRUE) {
            foreach ($files as $file) {
                $filePath = public_path("upload/teacher/{$file->filename}");
    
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


    public function fetchUpdatedData(Request $request)
    {
        $teacher_id = $request->teacher_id;
        $teacherFolders = TeacherFolder::where('teacher_id', $teacher_id)->with('files')->get();
        $teacherFiles = TeacherFile::where('teacher_id', $teacher_id)->get();

        $kidFoldersArray = $teacherFolders->toArray();
        $kidFilesArray = $teacherFiles->toArray();
        $combinedData = array_merge($kidFoldersArray, $kidFilesArray);

        $data = view('components.teachers.folder', compact('combinedData'))->render();
        
        return response()->json(['html' => $data]);
    }
}
