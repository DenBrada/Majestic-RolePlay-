<x-layout title="Панель управления">
    <div class="space-y-4">
        <div class="text-xl font-medium"></div>
        
        <div class="bg-white border border-gray-300 p-4">
            <div class="text-sm">Добро пожаловать вы  зашли как админ</div>
        </div>
        
        <div>
            <a href="{{ route('home') }}" class="text-sm underline">На главную</a>
        </div>
    </div>
</x-layout>