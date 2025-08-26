<x-layout>
    
    <div>
        
            <h2>Register</h2>
        
            @if($errors->any())
            <ul>
                @foreach($errors->all() as $error)
                <li><x-alert type="fail" message="{{ $error }}" /></li>
                @endforeach
            </ul>
            @endif
    
            @if (session('success'))
            <x-alert type="success" :message="session('success')" />
            @endif
    
            <form action="{{ route('register.form') }}" method="post">
                @csrf
                <input type="text" name="name" placeholder="Your Name">
                <input type="text" name="email" placeholder="Your Email">
                <button type="submit">Submit</button>
            </form>
            
    </div>
    
</x-layout>