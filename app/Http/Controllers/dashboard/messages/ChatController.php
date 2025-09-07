<?php

namespace App\Http\Controllers\dashboard\messages;

use Carbon\Carbon;
use App\Models\Chat;
use App\Models\Admin;
use App\Models\Parents;
use App\Models\Teacher;
use App\Events\MessageSent;
use App\Models\AdParentChat;
use Illuminate\Http\Request;
use App\Models\AdTeacherChat;
use App\Models\AdParentMessage;
use App\Models\AdTeacherMessage;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Models\Permission;

class ChatController extends Controller
{
    public function index()
    {
        if (Auth::guard('admin')->user()->can('access chat')) {   
            $nursery_id = auth('admin')->user()->nursery_id;
            $teachers = Teacher::where('nursery_id', $nursery_id)->get();
            $parents = Parents::where('nursery_id', $nursery_id)->get();

            $chats = Chat::with('AdTeacherChat.teacher', 'AdTeacherChat.admin', 'AdParentChat.admin', 'AdParentChat.parent')
                ->where(function($query) use ($nursery_id) {
                    $query->whereHas('AdTeacherChat', function($q) {
                        $q->where('admin_id', auth('admin')->user()->id);
                    })
                    ->orWhereHas('AdParentChat', function($q) {
                        $q->where('admin_id', auth('admin')->user()->id);
                    });
                })
                ->where('nursery_id', $nursery_id)
                ->orderBy('updated_at', 'DESC')
                ->get();

                foreach ($chats as $chat) {
                    if ($chat->ad_teacher_chat_id) {
                        $chat->unread_count = AdTeacherMessage::where('ad_teacher_chat_id', $chat->ad_teacher_chat_id)
                                                             ->where('is_read', false)
                                                             ->count();
                    } elseif ($chat->ad_parent_chat_id) {
                        $chat->unread_count = AdParentMessage::where('ad_parent_chat_id', $chat->ad_parent_chat_id)
                                                            ->where('is_read', false)
                                                            ->count();
                    } else {
                        $chat->unread_count = 0;
                    }
                }

            return view('backend.messages.chats', compact('chats', 'teachers', 'parents'));
        } else {
            return abort(403, 'Unauthorized action.');
        }
    }

    public function store(Request $request)
    {
        if (Auth::guard('admin')->user()->can('access chat')) {   
        $nursery_id = auth('admin')->user()->nursery_id;
        if($request->type == 'teacher'){
            $request->validate([
                'teacher_id' => 'required',
            ]);

            $AdTeacherChat = AdTeacherChat::firstOrCreate([
                'admin_id' => auth('admin')->user()->id,
                'teacher_id' => $request->teacher_id,
                'nursery_id' => $nursery_id
            ]);

            Chat::firstOrCreate([
                'ad_teacher_chat_id' => $AdTeacherChat->id,
                'nursery_id' => $nursery_id
            ]);
            
        }elseif($request->type == 'parent'){
            $request->validate([
                'parent_id' => 'required',
            ]);

            $AdParentChat = AdParentChat::firstOrCreate([
                'admin_id' => auth('admin')->user()->id,
                'parent_id' => $request->parent_id,
                'nursery_id' => $nursery_id
            ]);

            Chat::firstOrCreate([
                'ad_parent_chat_id' => $AdParentChat->id,
                'nursery_id' => $nursery_id
            ]);
        }
       // toastr()->closeButton()->addSuccess('New nursery record added successfully.');
        return response()->json(['status' => $request, 'route' => route('chats.index')]);

    }else {

        return abort(403, 'Unauthorized action.');
    }
    }

    public function getMessages(Request $request)
    {
        $chat = Chat::find($request->chat_id);

        if($chat->ad_teacher_chat_id){
            $private_chat = AdTeacherChat::with('admin', 'teacher')->find($chat->ad_teacher_chat_id);
            $messages = AdTeacherMessage::where('ad_teacher_chat_id', $chat->ad_teacher_chat_id)->get();
            // Mark messages as read
             AdTeacherMessage::where('ad_teacher_chat_id', $chat->ad_teacher_chat_id)
                ->where('is_read', false)
                ->update(['is_read' => true]);
            $view = view('backend.messages.teacher_messages', compact('private_chat','messages','chat'))->render();

        }else if($chat->ad_parent_chat_id){
            $private_chat = AdParentChat::with('admin', 'parent')->find($chat->ad_parent_chat_id);
            $messages = AdParentMessage::where('ad_parent_chat_id', $chat->ad_parent_chat_id)->get();
            AdParentMessage::where('ad_parent_chat_id', $chat->ad_parent_chat_id)
                       ->where('is_read', false)
                       ->update(['is_read' => true]);
            $view = view('backend.messages.parent_messages', compact('private_chat','messages','chat'))->render();
        }
        return response()->json(['status' => 'success', 'view' => $view]);
    }

    public function sendMessage(Request $request)
    {
        $chat = Chat::find($request->chat_id);
        $chat->update(['last_message' => $request->message]);
        
        $filePath = null;
    
        if ($request->hasFile('file')) { // use 'file' as the key
            $file = $request->file('file');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $filePath = 'uploads/message/' . $filename;
            $file->move(public_path('uploads/message'), $filename);
        }

        if($chat->ad_teacher_chat_id){
            $message = AdTeacherMessage::create([
                'ad_teacher_chat_id' => $chat->ad_teacher_chat_id,
                'user_sent' => Auth::guard('admin')->user()->id,
                'is_admin' =>  true,
                'message' => $request->message,
                'file' => $filePath
            ]);

            $AdTeacherChat = AdTeacherChat::find($chat->ad_teacher_chat_id);
            $teacher = Teacher::find($AdTeacherChat->teacher_id);
            event(new MessageSent($message,$request->chat_id));
        } else if ($chat->ad_parent_chat_id){
            $message = AdParentMessage::create([
                'ad_parent_chat_id' => $chat->ad_parent_chat_id,
                'user_sent' => Auth::guard('admin')->user()->id,
                'is_admin' =>  true,
                'message' => $request->message,
                'file' => $filePath
            ]);

            $AdParentChat = AdParentChat::find($chat->ad_parent_chat_id);
            $teacher = Teacher::find($AdParentChat->parent_id);
            event(new MessageSent($message,$request->chat_id));
        }

        $view = view('backend.messages.single_message', compact('message'))->render();

        return response()->json(['status' => 'success', 'view' => $view]);
    }

    public function deleteMessage(Request $request)
    {
        $messageId = $request->input('messageId');
        $chatType = $request->input('chatType');

        if ($chatType == 'teacher') {
            // Check if the message exists in AdTeacherMessage
            $message = AdTeacherMessage::find($messageId);
            
        } elseif ($chatType == 'parent') {
            // Check if the message exists in AdParentMessage
            $message = AdParentMessage::find($messageId);
        } else {
            return response()->json(['status' => 'error', 'message' => 'Invalid chat type'], 400);
        }

        // If the message is found, proceed to delete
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

        // If the message is not found in either model
        return response()->json(['status' => 'error', 'message' => 'Message not found'], 404);
    }

    public function search(Request $request)
    {
        $search = $request->input('q'); // Get the search query
        $nursery_id = auth('admin')->user()->nursery_id;
    
        $chats = Chat::with('AdTeacherChat.teacher', 'AdTeacherChat.admin', 'AdParentChat.admin', 'AdParentChat.parent')
            ->where(function($query) use ($nursery_id) {
                $query->whereHas('AdTeacherChat', function($q) {
                    $q->where('admin_id', auth('admin')->user()->id);
                })
                ->orWhereHas('AdParentChat', function($q) {
                    $q->where('admin_id', auth('admin')->user()->id);
                });
            })
            ->where('nursery_id', $nursery_id)
            ->when($search, function($query, $search) {
                $query->where(function($query) use ($search) {
                    $query->whereHas('AdTeacherChat.teacher', function($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('AdParentChat.parent', function($q) use ($search) {
                        $q->where('father_name', 'like', "%{$search}%");
                    });
                });
            })
            ->orderBy('updated_at', 'DESC')
            ->get();
    
        foreach ($chats as $chat) {
            if ($chat->ad_teacher_chat_id) {
                $chat->unread_count = AdTeacherMessage::where('ad_teacher_chat_id', $chat->ad_teacher_chat_id)
                                                         ->where('is_read', false)
                                                         ->count();
            } elseif ($chat->ad_parent_chat_id) {
                $chat->unread_count = AdParentMessage::where('ad_parent_chat_id', $chat->ad_parent_chat_id)
                                                        ->where('is_read', false)
                                                        ->count();
            } else {
                $chat->unread_count = 0;
            }
        }
        
        return response()->json(['html' => view('backend.messages.recently', compact('chats'))->render()]);
    }
    


}

