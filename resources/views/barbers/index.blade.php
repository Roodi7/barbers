<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Barbers</h2>
            <a href="{{ route('barbers.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">Add Barber</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    @if(session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($barbers as $barber)
                        <div class="border rounded-lg p-6 hover:shadow-lg transition">
                            <div class="flex justify-between items-start mb-4">
                                <h3 class="text-xl font-semibold">{{ $barber->name }}</h3>
                                <span class="px-2 py-1 text-xs rounded-full {{ $barber->status ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ $barber->status ? 'Active' : 'Inactive' }}
                                </span>
                            </div>
                            <div class="space-y-2 text-sm text-gray-600 mb-4">
                                <p><strong>Phone:</strong> {{ $barber->phone }}</p>
                                <p><strong>Email:</strong> {{ $barber->email }}</p>
                                <p><strong>Specialties:</strong> {{ $barber->specialties }}</p>
                            </div>
                            <div class="flex space-x-2">
                                <a href="{{ route('barbers.edit', $barber) }}" class="bg-yellow-500 text-white px-3 py-1 rounded text-sm hover:bg-yellow-600">Edit</a>
                                <form action="{{ route('barbers.destroy', $barber) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded text-sm hover:bg-red-600" onclick="return confirm('Are you sure?')">Delete</button>
                                </form>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>