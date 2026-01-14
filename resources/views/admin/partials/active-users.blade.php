<div class="space-y-4">
    @foreach($activeUsers as $user)
        <div class="flex items-center justify-between">
            <div>
                <p class="font-medium text-gray-200">{{ $user->name }}</p>
                <p class="text-sm text-gray-400">{{ $user->email }}</p>
            </div>
            <div class="text-right">
                <span class="inline-flex px-2 py-1 text-xs font-medium bg-green-400 text-green-900 rounded-full">
                    {{ ucfirst($user->role) }}
                </span>
            </div>
        </div>
    @endforeach
</div>
