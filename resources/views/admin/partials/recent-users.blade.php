@foreach($recentUsers as $user)
    <div class="flex items-center justify-between">
        <div>
            <p class="font-medium text-gray-200">{{ $user->name }}</p>
            <p class="text-sm text-gray-400">{{ $user->email }}</p>
        </div>
        <div class="text-right">
            <p class="text-sm font-medium text-gray-200">
                <span class="
                    @if($user->role === 'admin') bg-red-500 text-white px-2 py-1 rounded-full
                    @elseif($user->role === 'user') bg-blue-500 text-white px-2 py-1 rounded-full
                    @elseif($user->role === 'user') bg-green-500 text-white px-2 py-1 rounded-full
                    @endif
                ">
                    {{ ucfirst($user->role) }}
                </span>
            </p>
        </div>
    </div>
@endforeach
