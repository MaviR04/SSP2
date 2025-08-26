<x-layout>
    <div class="text-2xl font-bold mb-4">
        All user
    </div>
    <table class="w-full table-auto bg-white rounded shadow">
        <thead>
            <tr class="bg-gray-100">
                <th class="p-2">Name</th>
                <th class="p-2">Email</th>
                <th class="p-2">Actions</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                @foreach ($users as $user )
                    <td class="p-2">{{ $user->name }}</td>            
                    <td class="p-2">{{ $user->email }}</td> 
                      <td class="p-2">
                <a href="{{ route('users.edit',$user->id)  }}" class="text-blue-500">Edit</a>
                <form action="{{ route('users.delete',$user->id) }}" method="post" class="inline">
                    @csrf
                    @method('DELETE')
                    <button class="text-red-500" >
                        DELETE
                    </button>
                </form>
            </td>           
                @endforeach
            </tr>
          
        </tbody
    </table>
</x-layout>