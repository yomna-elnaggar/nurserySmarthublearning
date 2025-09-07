<?php
namespace App\Http\Controllers\Api\parentApp;

use Carbon\Carbon;
use App\Models\Chat;
use App\Models\Admin;
use App\Models\Parents;
use App\Models\Teacher;
use App\Events\MessageSent;
use App\Models\AdParentChat;
use App\Models\TrParentChat;
use Illuminate\Http\Request;
use App\Events\NewNotification;
use App\Models\AdParentMessage;
use App\Models\TrParentMessage;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Models\Permission;
use App\Notifications\NewMessageNotification;

class PChatController extends Controller
{
    public function index()
    {
        $parent = auth()->user();
        $nursery_id = $parent->nursery_id;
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
        $chats = Chat::with('AdParentChat.parent', 'AdParentChat.admin', 'TrParentChat.teacher', 'TrParentChat.parent')
            ->where(function($query) use ($nursery_id,$parent) {
                $query->whereHas('AdParentChat', function($q)  use ($parent){
                    $q->where('parent_id', $parent->id);
                })
                ->orWhereHas('TrParentChat', function($q) use ($parent) {
                    $q->where('parent_id', $parent->id);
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
        
                if ($chat->AdParentChat) {
                    $chatData['user'] = [
                        'admin_id' => $chat->AdParentChat->admin->id,
                        'name' => $chat->AdParentChat->admin->name,
                        'image' => url($chat->AdParentChat->admin->image),
                        'unread_count' => AdParentMessage::where('ad_parent_chat_id', $chat->ad_parent_chat_id)
                                                             ->where('is_read', false)
                                                             ->count()
                    ];
                } elseif ($chat->TrParentChat) {
                    $chatData['user'] = [
                        'teacher_id' => $chat->TrParentChat->teacher->id,
                        'name' => $chat->TrParentChat->teacher->name,
                        'image' => url($chat->TrParentChat->teacher->image),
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
        
        $parent = auth()->user();
        $nursery_id = $parent->nursery_id;
        if($request->type == 'admin'){
            $request->validate([
                'admin_id' => 'required',
            ]);

            $AdParentChat = AdParentChat::firstOrCreate([
                'parent_id' => $parent->id,
                'admin_id' => $request->admin_id,
                'nursery_id' => $nursery_id
            ]);

            $chat=Chat::firstOrCreate([
                'ad_parent_chat_id' => $AdParentChat->id,
                'nursery_id' => $nursery_id
            ]);
            
        }elseif($request->type == 'teacher'){
            $request->validate([
                'teacher_id' => 'required',
            ]);

            $TrParentChat = TrParentChat::firstOrCreate([
                'teacher_id' => $request->teacher_id,
                'parent_id' => $parent->id,
                'nursery_id' => $nursery_id
            ]);

           $chat= Chat::firstOrCreate([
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
      	$fcm_token =  auth()->user()->fcm_token;
    
        if (!$chat) {
            return response()->json(['status' => 'error', 'message' => 'Chat not found'], 404);
        }
        $chatData = [];
        $messagesData = [];
    
        if ($chat->ad_parent_chat_id) {
            $private_chat = AdParentChat::with('admin', 'parent')->find($chat->ad_parent_chat_id);
            $chatData = [
                'id' => $chat->id,
                'admin' => [
                    'id' => $private_chat->admin->id,
                    'name' => $private_chat->admin->name,
                    'image' => url($private_chat->admin->image),
                ],
            ];

            $messages = AdParentMessage::where('ad_parent_chat_id', $chat->ad_parent_chat_id)->orderBy('id', 'desc')->get();
            AdParentMessage::where('ad_parent_chat_id', $chat->ad_parent_chat_id)
            ->where('is_read', false)
            ->update(['is_read' => true]);

            foreach ($messages as $message) {
                $messagesData[] = [
                    'message' => $message->message,
                    'file' => $message->file ? url($message->file) : null,
                    'is_read' => $message->is_read,
                    'created_at' => $message->created_at->format('Y-m-d H:i:s'),
                    'is_admin' => $message->is_admin
                ];
            }
        } elseif ($chat->tr_parent_chat_id) {
            $private_chat = TrParentChat::with('teacher', 'parent')->find($chat->tr_parent_chat_id);
          	$teacher = Teacher::FindOrFail($private_chat->teacher_id);
          	$fcm_token = $teacher->fcm_token;
            $chatData = [
                'id' => $chat->id,
                'teacher' => [
                    'id' => $private_chat->teacher->id,
                    'name' => $private_chat->teacher->name,
                    'image' => url($private_chat->teacher->image),
                ],
            ];
            $messages = TrParentMessage::where('tr_parent_chat_id', $chat->tr_parent_chat_id)->orderBy('id', 'desc')->get();
            TrParentMessage::where('tr_parent_chat_id', $chat->tr_parent_chat_id)
            ->where('is_read', false)
            ->update(['is_read' => true]);

            foreach ($messages as $message) {
                $messagesData[] = [
                    'message' => $message->message,
                    'file' => $message->file ? url($message->file) : null,
                    'is_read' => $message->is_read,
                    'created_at' => $message->created_at->format('Y-m-d H:i:s'),
                    'is_teacher' => $message->is_teacher
                ];
            }
        } else {
            return response()->json(['status' => 'error', 'message' => 'Invalid chat type'], 400);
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
        $parent = auth()->user();
        $nursery_id = $parent->nursery_id;
        $chat = Chat::find($request->chat_id);
        
        if ($request->has('message')) {
        $chat->update(['last_message' => $request->message]);
    	}
        $chat->update(['last_message' => $request->message]);
        $filePath = null;
        if ($request->hasFile('file')) { 
            $file = $request->file('file');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $filePath = 'uploads/message/' . $filename;
            $file->move(public_path('uploads/message'), $filename);
        }

        if($chat->ad_parent_chat_id){
            $message = AdParentMessage::create([
                'ad_parent_chat_id' => $chat->ad_parent_chat_id,
                'user_sent' =>  $parent->id,
                'is_admin' =>  false,
                'message' => $request->message,
                'file' => $filePath
            ]);

            if ($message->file) {
             	$message->file = url($message->file);
              }
            $AdParentChat = AdParentChat::find($chat->ad_parent_chat_id);
            $admin = Admin::find($AdParentChat->admin_id);
            event(new MessageSent($message,$request->chat_id));
            if ($admin) {
                $notificationData = [
                    'message' => "{$parent->father_name} sent a new message.",
                  	'admin_id' => $admin->id
                ];
             
                $admin->notify(new NewMessageNotification($notificationData));
            
                event(new NewNotification($notificationData));
            }
        } else if ($chat->tr_parent_chat_id){
            $message = TrParentMessage::create([
                'tr_parent_chat_id' => $chat->tr_parent_chat_id,
                'user_sent' => $parent->id,
                'is_teacher' =>  false,
                'message' => $request->message,
                'file' => $filePath
            ]);

            if ($message->file) {
             	$message->file = url($message->file);
              }
            $TrParentChat = TrParentChat::find($chat->tr_parent_chat_id);
            //$parent = Parent::find($TrParentChat->parent_id);
            event(new MessageSent($message , $request->chat_id));
        }

        
        $success['code'] = 200;
        $success['status'] = true;
        $success['data'] =  $message;
        $success['message'] = 'send Message successfly';
    
        return response()->json($success, 200);
    }


    public function deleteMessage(Request $request)
    {
        $messageId = $request->input('messageId');
        $chatType = $request->input('type');

        if ($chatType == 'admin') {
            $message = AdParentMessage::find($messageId);
            
        } elseif ($chatType == 'teacher') {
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



