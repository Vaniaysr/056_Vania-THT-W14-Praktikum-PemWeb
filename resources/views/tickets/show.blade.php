<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Detail Laporan: {{ $ticket->title }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <img src="{{ asset('storage/' . $ticket->image_path) }}" class="rounded-lg shadow-md w-full">
                    </div>
                    <div>
                        <h3 class="text-2xl font-bold mb-2">{{ $ticket->title }}</h3>
                        <p class="text-gray-600 mb-1"><strong>Lokasi:</strong> {{ $ticket->location }}</p>
                        <p class="text-gray-600 mb-4"><strong>Status:</strong> 
                            <span class="px-2 py-1 rounded text-xs font-semibold {{ $ticket->status == 'Pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-green-100 text-green-800' }}">
                                {{ $ticket->status }}
                            </span>
                        </p>
                        <h4 class="font-bold">Deskripsi:</h4>
                        <p class="text-gray-700">{{ $ticket->description }}</p>
                    </div>
                </div>

                <hr class="my-8">

                <div class="mt-6">
                    <h3 class="text-lg font-bold mb-4">Diskusi / Komentar</h3>
                    
                    <form action="{{ route('comments.store', $ticket) }}" method="POST" class="mb-6">
                        @csrf
                        <textarea name="content" rows="3" class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500" placeholder="Tulis balasan..."></textarea>
                        <x-primary-button class="mt-2">Kirim Balasan</x-primary-button>
                    </form>

                    <div class="space-y-4">
                        @forelse($ticket->comments as $comment)
                            <div class="bg-gray-50 p-4 rounded-lg border">
                                <p class="text-sm font-bold text-indigo-600">{{ $comment->user->name }}</p>
                                <p class="text-gray-700">{{ $comment->content }}</p>
                                <p class="text-xs text-gray-400 mt-1">{{ $comment->created_at->diffForHumans() }}</p>
                            </div>
                        @empty
                            <p class="text-gray-500 italic">Belum ada diskusi dalam laporan ini.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>