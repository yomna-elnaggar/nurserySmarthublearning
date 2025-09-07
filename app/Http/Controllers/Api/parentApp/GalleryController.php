<?php

namespace App\Http\Controllers\Api\parentApp;

use App\Models\Kid;
use App\Models\Gallery; 
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class GalleryController extends Controller
{
    public function index(Request $request)
    {
        $parent = auth()->user();
     //dd($parent);
        $nursery_id = $parent->nursery_id;
       
        $request->validate([
            'perPage' => 'integer|min:1',
            'page' => 'integer|min:1',
            'kid_id' => 'required|numeric',
        ]);

        $kid = Kid::findOrFail($request->kid_id);
     // dd($kid);

        $perPage = $request->input('perPage', 10);
        $page = $request->input('page', 1);

        $Galleries = Gallery::
      where('nursery_id', $nursery_id)->
            where('classroom_id', $kid->classroom_id)
            ->paginate($perPage, ['*'], 'page', $page);
     // dd($Galleries);

        $GalleriesData = $Galleries->map(function ($Gallery) {
            return [
                'id' => $Gallery->id,
                'name' => $Gallery->name,
                'classroom_id' => $Gallery->classroom_id,
                'media' =>  $Gallery->medias->map(function ($media) {
                    return [
                        'image' => url($media->image),
                    ];
                }),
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
}
