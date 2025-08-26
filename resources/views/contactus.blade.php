<x-layout>
    <div>
        <h2>Contact Us</h2>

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

        <form action="{{ route('contact.submit') }}" method="post">
            @csrf
            <input type="text" name="name" placeholder="Your Name" required>
            <input type="email" name="email" placeholder="Your Email" required>
            <textarea name="message" placeholder="Your Message" required></textarea>
            <button type="submit">Send Message</button>
        </form>
    </div>
</x-layout>