<?php

namespace App\Livewire\Chat;

use Livewire\Component;
use App\Models\Conversation;
use App\Services\Chat\ConversationService;
use Livewire\WithFileUploads;

class ChatWindow extends Component
{
    use WithFileUploads;

    public $conversation;
    public $messageText = '';
    public $attachment;

    public function mount(Conversation $conversation)
    {
        $this->conversation = $conversation;
        $this->markMessagesAsRead();
    }

    public function sendMessage(ConversationService $chatService)
    {
        $this->validate([
            'messageText' => 'required_without:attachment|string',
            'attachment' => 'nullable|file|max:10240', // 10MB max
        ]);

        $filePath = null;
        $fileType = null;
        
        if ($this->attachment) {
            $filePath = $this->attachment->store('chat_attachments', 'public');
            $fileType = $this->attachment->getMimeType();
        }

        $chatService->sendMessage(
            $this->conversation,
            auth()->user(),
            $this->messageText,
            $filePath,
            $fileType
        );

        $this->reset(['messageText', 'attachment']);
        $this->markMessagesAsRead();
    }

    public function markMessagesAsRead()
    {
        $this->conversation->messages()
            ->where('sender_id', '!=', auth()->id())
            ->where('is_read', false)
            ->update(['is_read' => true, 'read_at' => now()]);
    }

    public function render()
    {
        $messages = $this->conversation->messages()->with('sender')->orderBy('created_at', 'asc')->get();

        return view('livewire.chat.chat-window', [
            'messages' => $messages,
        ]);
    }
}
