<?php

namespace App\Http\Controllers\Api\teacherApp;

use Carbon\Carbon;
use App\Models\Chat;
use App\Models\Admin;
use App\Models\Parents;
use App\Models\Teacher;
use App\Events\MessageSent;
use App\Models\TrParentChat;
use Illuminate\Http\Request;
use App\Models\AdTeacherChat;
use App\Events\NewNotification;
use App\Models\TrParentMessage;
use App\Models\AdTeacherMessage;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Models\Permission;
use App\Notifications\NewMessageNotification;

class ChatController extends Controller
{

    public function index()
    {
        $teacher = auth()->user();
        $nursery_id = $teacher->nursery_id;
        $admins = Admin::select('id','name','image')->where('nursery_id', $nursery_id)->get(); 
        $adminsData = [];

        foreach ($admins as $admin) {
          if ($admin->can('access chat')) {
            $adminsData[] = [
              'name' => $admin->name,
              'id' => $admin->id,
              'image' => url($admin->image),
            ];
          }
        }
        $chats = Chat::with('AdTeacherChat.teacher', 'AdTeacherChat.admin', 'TrParentChat.teacher', 'TrParentChat.parent')
            ->where(function($query) use ($nursery_id,$teacher) {
                $query->whereHas('AdTeacherChat', function($q)  use ($teacher){
                    $q->where('teacher_id', $teacher->id);
                })
                ->orWhereHas('TrParentChat', function($q) use ($teacher) {
                    $q->where('teacher_id', $teacher->id);
                });
            })
            ->where('nursery_id', $nursery_id)
            ->orderBy('updated_at', 'DESC')
            ->get();
            $formattedChats = [];
            foreach ($chats as $chat) {
                $chatData = [
                    'chat_id' => $chat->id,
                    'last_message' => $chat->last_message,
                    'date' =>  $chat->updated_at
                ];
        
                if ($chat->AdTeacherChat) {
                    $chatData['user'] = [
                        'admin_id' => $chat->AdTeacherChat->admin->id,
                        'name' => $chat->AdTeacherChat->admin->name,
                        'image' => url($chat->AdTeacherChat->admin->image),
                        'unread_count' => AdTeacherMessage::where('ad_teacher_chat_id', $chat->ad_teacher_chat_id)
                                                             ->where('is_read', false)
                                                             ->count()
                    ];
                } elseif ($chat->TrParentChat) {
                    $chatData['user'] = [
                        'parent_id' => $chat->TrParentChat->parent->id,
                        'name' => $chat->TrParentChat->parent->father_name,
                      	 'image' => url($chat->TrParentChat->parent->kids->first()?->image ?? 'upload/kid/kid.png'),                	
                        'unread_count' => TrParentMessage::where('tr_parent_chat_id', $chat->tr_parent_chat_id)
                        ->where('is_read', false)
                        ->count()
                    ];
                }
        
                $formattedChats[] = $chatData;
            }
        
            $response = [
                'code' => 200,
                'status' => true,
                'data' => [
                    'chats' => $formattedChats,
                    'admins' => $adminsData,
                ],
                'message' => 'success',
            ];
        
            return response()->json( $response, 200);
       
    }

    public function store(Request $request)
    {
        
        $teacher = auth()->user();
        $nursery_id = $teacher->nursery_id;
        if($request->type == 'admin'){
            $request->validate([
                'admin_id' => 'required',
            ]);

            $AdTeacherChat = AdTeacherChat::firstOrCreate([
                'teacher_id' => $teacher->id,
                'admin_id' => $request->admin_id,
                'nursery_id' => $nursery_id
            ]);

           $chat= Chat::firstOrCreate([
                'ad_teacher_chat_id' => $AdTeacherChat->id,
                'nursery_id' => $nursery_id
            ]);
            
        }elseif($request->type == 'parent'){
            $request->validate([
                'parent_id' => 'required',
            ]);

            $TrParentChat = TrParentChat::firstOrCreate([
                'teacher_id' => $teacher->id,
                'parent_id' => $request->parent_id,
                'nursery_id' => $nursery_id
            ]);

          $chat=  Chat::firstOrCreate([
                'tr_parent_chat_id' => $TrParentChat->id,
                'nursery_id' => $nursery_id
            ]);
        }
        $success['code'] = 200;
        $success['status'] = true;
      
        $success['data'] = $chat->id;
        $success['message'] = 'create chat successfly';
    
        return response()->json($success, 200);
    }

    public function getMessages(Request $request)
    {
        $chat = Chat::find($request->chat_id);

        if (!$chat) {
            return response()->json(['status' => 'error', 'message' => 'Chat not found'], 404);
        }

        $chatData = [];
        $messagesData = [];

        if ($chat->ad_teacher_chat_id) {
            $private_chat = AdTeacherChat::with('admin', 'teacher')->find($chat->ad_teacher_chat_id);
			
            $chatData = [
                'id' => $chat->id,
                'admin' => [
                    'id' => $private_chat->admin->id,
                    'name' => $private_chat->admin->name,
                    'image' => url($private_chat->admin->image),
                ],
            ];

            $messages = AdTeacherMessage::where('ad_teacher_chat_id', $chat->ad_teacher_chat_id) ->orderBy('id', 'desc')->get();
            
            // Mark all unread messages as read
            AdTeacherMessage::where('ad_teacher_chat_id', $chat->ad_teacher_chat_id)
                ->where('is_read', false)
                ->update(['is_read' => true]);

                
        foreach ($messages as $message) {
            $messagesData[] = [
                'message' => $message->message,
                'file' => $message->file ? url($message->file) : null,
                'is_read' => $message->is_read,
                'created_at' => $message->created_at->format('Y-m-d H:i:s'),
                'is_admin' => $message->is_admin
            ];}
        } elseif ($chat->tr_parent_chat_id) {
            $private_chat = TrParentChat::with('teacher', 'parent')->find($chat->tr_parent_chat_id);
			$parent = Parents::FindOrFail($private_chat->parent_id);
          	$fcm_token = $parent->fcm_token;
            $chatData = [
                'id' => $chat->id,
                'parent' => [
                    'id' => $private_chat->parent->id,
                    'name' => $private_chat->parent->father_name,
                ],
            ];

            $messages = TrParentMessage::where('tr_parent_chat_id', $chat->tr_parent_chat_id)->orderBy('id', 'desc')->get();
            foreach ($messages as $message) {
                $messagesData[] = [
                    'message' => $message->message,
                    'file' => $message->file ? url($message->file) : null,
                    'is_read' => $message->is_read,
                    'created_at' => $message->created_at->format('Y-m-d H:i:s'),
                    'is_teacher' => $message->is_teacher
                ];}
            // Mark all unread messages as read
            TrParentMessage::where('tr_parent_chat_id', $chat->tr_parent_chat_id)
                ->where('is_read', false)
                ->update(['is_read' => true]);
        } else {
            return response()->json(['status' => 'error', 'message' => 'Invalid chat id'], 400);
        }

      

        $response = [
            'code' => 200,
            'status' => true,
            'data' => [
                'chat' => $chatData,
                'messages' => $messagesData,
              	'fcm_token' => $fcm_token?? '',
            ],
            'message' => 'Messages retrieved successfully',
        ];

        return response()->json($response, 200);
    }

    

    public function sendMessage(Request $request)
    {
        $teacher = auth()->user();
        $nursery_id = $teacher->nursery_id;

        $chat = Chat::find($request->chat_id);
      
         if ($request->has('message')) {
        $chat->update(['last_message' => $request->message]);
    	}
        $filePath = null;
        if ($request->hasFile('file')) { 
            $file = $request->file('file');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $filePath = 'uploads/message/' . $filename;
            $file->move(public_path('uploads/message'), $filename);
        }
        $message = null; 
        if($chat->ad_teacher_chat_id){
            $message = AdTeacherMessage::create([
                'ad_teacher_chat_id' => $chat->ad_teacher_chat_id,
                'user_sent' =>  $teacher->id,
                'is_admin' =>  false,
                'message' => $request->message,
                'file' => $filePath
            ]);
            if ($message->file) {
             	$message->file = url($message->file);
              }

            $AdTeacherChat = AdTeacherChat::find($chat->ad_teacher_chat_id);
            $admin = Admin::find($AdTeacherChat->admin_id);
              

            event(new MessageSent($message,$request->chat_id));
            if ($admin) {
                $notificationData = [
                    'message' => "{$teacher->name} sent a new message.",
                  	'admin_id' => $admin->id
                ];
             
                $admin->notify(new NewMessageNotification($notificationData));
            
                event(new NewNotification($notificationData));
            }
        } else if ($chat->tr_parent_chat_id){
            $message = TrParentMessage::create([
                'tr_parent_chat_id' => $chat->tr_parent_chat_id,
                'user_sent' => $teacher->id,
                'is_teacher' =>  true,
                'message' => $request->message,
                'file' => $filePath
            ]);

          	  if ($message->file) {
             	$message->file = url($message->file);
              }
            $TrParentChat = TrParentChat::find($chat->tr_parent_chat_id);
            //$parent = Parent::find($TrParentChat->parent_id);
            event(new MessageSent($message,$request->chat_id));
        }

        
        $success['code'] = 200;
        $success['status'] = true;
        $success['data'] = $message;
        $success['message'] = 'send Message successfly';
    
        return response()->json($success, 200);
    }


    public function deleteMessage(Request $request)
    {
        $messageId = $request->input('messageId');
        $chatType = $request->input('type');

        if ($chatType == 'admin') {
            $message = AdTeacherMessage::find($messageId);
            
        } elseif ($chatType == 'parent') {
            $message = TrParentMessage::find($messageId);
        } else {
            return response()->json(['status' => 'error', 'message' => 'Invalid chat type'], 400);
        }
        if ($message) {
            if ($message->file) {
                $file_path = public_path($message->file);
                if (file_exists($file_path)) {
                    unlink($file_path);
                }
            }
            $message->delete();
            return response()->json(['status' => 'success']);
        }

        return response()->json(['status' => 'error', 'message' => 'Message not found'], 404);
    }


}

