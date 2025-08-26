<x-layout>
    <h1 class="text-xl font-bold mb-4">
        Edit Users
    </h1>
    <form action="{{ route('users.update', $user->id)  }}"
    method="POST"
    class="space-y-4"
     >
    @csrf
    @method('PUT') 

    <input type="email"
    name="email"
    value="{{ old('email', $user->email) }}"
    class="w-full border p-2"
    >
    <input type="text"
    name="name"
    value="{{ old('name', $user->name) }}"
    class="w-full border p-2"
    >
    <button class="bg-blue-600 text-white px-4 py-2">Update</button>
    </form>
</x-layout>