@extends('master')

@section('title', 'Customer Support')

@section('contenu')

<style>
    .chat-wrapper{
        display: flex;
        justify-content: center;
        margin-top: 30px;
    }

    .chat-card{
        width: 420px;
        height: 650px;
        background: #fff;
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 8px 30px rgba(0,0,0,0.15);
        border: 1px solid #e5e5e5;
    }

    .chat-header{
        background: #21a541;
        color: white;
        padding: 18px 20px;
        font-size: 20px;
        font-weight: 600;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .chat-header .left{
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .chat-body{
        height: 500px;
        overflow-y: auto;
        background: #f8f8f8;
        padding: 18px 14px;
    }

    .msg-row{
        margin-bottom: 16px;
        display: flex;
    }

    .msg-row.user{
        justify-content: flex-end;
    }

    .msg-row.bot{
        justify-content: flex-start;
    }

    .msg-bubble{
        max-width: 75%;
        padding: 12px 14px;
        border-radius: 14px;
        font-size: 15px;
        line-height: 1.5;
        white-space: pre-wrap;
        word-break: break-word;
    }

    .msg-row.user .msg-bubble{
        background: #efefef;
        color: #222;
        border-bottom-right-radius: 4px;
    }

    .msg-row.bot .msg-bubble{
        background: #21a541;
        color: white;
        border-bottom-left-radius: 4px;
    }

    .chat-footer{
        background: white;
        border-top: 1px solid #eee;
        padding: 12px;
    }

    .chat-form{
        display: flex;
        gap: 8px;
        align-items: center;
    }

    .chat-input{
        flex: 1;
        border: 1px solid #ddd;
        border-radius: 25px;
        padding: 12px 16px;
        outline: none;
    }

    .chat-input:focus{
        border-color: #21a541;
    }

    .send-btn{
        background: #21a541;
        color: white;
        border: none;
        border-radius: 22px;
        padding: 10px 18px;
        cursor: pointer;
        font-weight: 600;
    }

    .send-btn:hover{
        background: #1b8d37;
    }

    .chat-empty{
        color: #888;
        text-align: center;
        margin-top: 40px;
    }
</style>

<div class="chat-wrapper">
    <div class="chat-card">
        <div class="chat-header">
            <div class="left">
                <span>‹</span>
                <span>Customer Support</span>
            </div>
            <div>☰</div>
        </div>

        <div class="chat-body" id="chatBody">
            @forelse($messages as $msg)
                <div class="msg-row {{ $msg->sender == 'user' ? 'user' : 'bot' }}">
                    <div class="msg-bubble">
                        {{ $msg->message }}
                    </div>
                </div>
            @empty
                <div class="msg-row bot">
                    <div class="msg-bubble">
                        Welcome to our site, if you need help simply reply to this message, we are online and ready to help.
                    </div>
                </div>
            @endforelse
        </div>

        <div class="chat-footer">
            <form action="{{ route('chat.gemini') }}" method="POST" class="chat-form">
                @csrf
                <input
                    type="text"
                    name="message"
                    class="chat-input"
                    placeholder="Type here and press enter..."
                    required
                >
                <button type="submit" class="send-btn">Envoyer</button>
            </form>

            @error('message')
                <div class="text-danger mt-2">{{ $message }}</div>
            @enderror
        </div>
    </div>
</div>

<script>
    const chatBody = document.getElementById('chatBody');
    if (chatBody) {
        chatBody.scrollTop = chatBody.scrollHeight;
    }
</script>

@endsection