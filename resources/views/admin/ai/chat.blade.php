@extends('layouts.admin')

@section('title', 'Asisten FoodCourt AI')

@section('content')


    <!-- Breadcrumb -->
    <div class="mt-6 text-sm text-gray-600">
        <span class="text-gray-400">Dashboards /</span>
        <a href="{{ route('admin.dashboard') }}" class="text-blue-600">Dashboard</a> /
        <span class="text-gray-600">AI Assistant</span>
    </div>

    <!-- Chat Container -->
    <div class="mt-6 bg-white rounded-xl shadow-lg overflow-hidden flex flex-col h-[70vh]">
        <!-- Chat Header -->
        <div class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white p-4">
            <h2 class="text-lg font-semibold">🤖 FoodCourt AI Assistant</h2>
            <p class="text-sm opacity-80">Tanyakan apapun tentang tenant, menu, atau data sistem</p>
        </div>

        <!-- Chat Messages -->
        <div id="chat-messages" class="flex-1 overflow-y-auto p-4 space-y-4 bg-gray-50">
            <div class="flex justify-start">
                <div class="bg-indigo-100 text-indigo-800 p-3 rounded-lg max-w-xs md:max-w-md">
                    Halo! Saya Asisten FoodCourt AI. Anda bisa bertanya tentang menu, tenant, atau data lainnya.
                </div>
            </div>
        </div>

        <!-- Input Area -->
        <div class="border-t border-gray-200 p-4 bg-white">
            <div class="flex space-x-2">
                <input type="text" id="question-input" placeholder="Ketik pertanyaan Anda..."
                       class="flex-1 px-4 py-3 border border-gray-300 rounded-full focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 shadow-sm">
                <button id="send-button" class="bg-indigo-600 text-white px-6 py-3 rounded-full hover:bg-indigo-700 shadow-md transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 5l7 7-7 7M5 5l7 7-7 7" />
                    </svg>
                </button>
            </div>
        </div>
    </div>
    <!-- Footer -->
    <footer class="mt-10 text-center text-gray-500 text-sm">
        © {{ date('Y') }} Pakuan Food Court AI Assistant
    </footer>

    <!-- Script -->
    <script>
        document.getElementById('send-button').addEventListener('click', sendQuestion);
        document.getElementById('question-input').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                sendQuestion();
            }
        });

        // Quick suggestion buttons
        document.querySelectorAll('.suggestion-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                document.getElementById('question-input').value = this.textContent;
                sendQuestion();
            });
        });

                function sendQuestion() {
            const input = document.getElementById('question-input');
            const question = input.value.trim();
            if (!question) return;

            // Add user message
            addMessage(question, 'user');

            // Show loading indicator
            const loadingMsg = addMessage('Mengolah pertanyaan...', 'ai');
            loadingMsg.id = 'loading-message';

            // Send to Laravel backend (which calls Python)
            fetch('{{ route("admin.ai.chat.process") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ question: question })
            })
            .then(response => response.json())
            .then(data => {
                // Remove loading indicator
                const loadingElement = document.getElementById('loading-message');
                if (loadingElement) loadingElement.remove();

                addMessage(data.response, 'ai');
            })
            .catch(error => {
                console.error('Error:', error);
                const loadingElement = document.getElementById('loading-message');
                if (loadingElement) loadingElement.remove();

                addMessage('Terjadi kesalahan saat menghubungi AI.', 'ai');
            });

            input.value = '';
        }

        function addMessage(text, sender) {
            const chatMessages = document.getElementById('chat-messages');
            const messageDiv = document.createElement('div');
            messageDiv.className = `flex ${sender === 'user' ? 'justify-end' : 'justify-start'} mb-4`;

            const bubble = document.createElement('div');
            bubble.className = `px-4 py-3 rounded-2xl max-w-xs md:max-w-md ${
                sender === 'user'
                    ? 'bg-indigo-600 text-white rounded-br-none'
                    : 'bg-white text-gray-800 rounded-bl-none shadow-sm border border-gray-200'
            }`;

            if (sender === 'ai') {
                let formatted = text
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>')
                    .replace(/\[(.*?)\]\((.*?)\)/g, '<a href="$2" target="_blank" class="text-indigo-600 font-semibold underline">$1</a>')
                    .replace(/\n/g, '<br>');
                bubble.innerHTML = formatted;
            } else {
                bubble.textContent = text;
            }

            messageDiv.appendChild(bubble);
            chatMessages.appendChild(messageDiv);
            chatMessages.scrollTop = chatMessages.scrollHeight;
            return messageDiv;
        }
    </script>
</div>
@endsection
