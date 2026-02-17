<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Contact Form</title>
    <script src="https://cdn.tailwindcss.com"></script>

    @vite('resources/css/app.css') {{-- If using Vite --}}
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">

<div class="bg-white p-8 rounded-lg shadow-md w-full max-w-lg">

    <h2 class="text-2xl font-bold mb-6 text-center">Contact Us</h2>

    @if (session('success'))
    <div class="mb-4 p-4 text-green-700 bg-green-100 rounded" >
        {{session('success')}}
    </div>
    @endif

    <form action="{{ route('contact.submit') }}" method="POST" class="space-y-5">
    @csrf

    {{-- NAME --}}
    <div>
        <label for="name" class="block text-sm font-medium text-gray-700 mb-1">
            Name
        </label>
        <input type="text"
               name="name"
               id="name"
               value="{{ old('name') }}"
               class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500
               @error('name') border-red-500 @else border-gray-300 @enderror">

        @error('name')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    {{-- EMAIL --}}
    <div>
        <label for="email" class="block text-sm font-medium text-gray-700 mb-1">
            Email
        </label>
        <input type="email"
               name="email"
               id="email"
               value="{{ old('email') }}"
               class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500
               @error('email') border-red-500 @else border-gray-300 @enderror">

        @error('email')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    {{-- PASSWORD --}}
    <div>
        <label for="password" class="block text-sm font-medium text-gray-700 mb-1">
            Password
        </label>
        <input type="password"
               name="password"
               id="password"
               class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500
               @error('password') border-red-500 @else border-gray-300 @enderror">

        @error('password')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

        {{-- Dropdown --}}

        <!-- <div class="mb-4">
        <label for="subject" class="block text-sm font-medium text-gray-700 mb-1">
            Subject
        </label>

        <select 
            name="subject" 
            id="subject"
            class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 
            @error('subject') border-red-500 @else border-gray-300 @enderror"
        >
            <option value="">Select a subject</option>

            <option value="General Inquiry" 
                {{ old('subject') == 'General Inquiry' ? 'selected' : '' }}>
                General Inquiry
            </option>

            <option value="Support" 
                {{ old('subject') == 'Support' ? 'selected' : '' }}>
                Support
            </option>

            <option value="Feedback" 
                {{ old('subject') == 'Feedback' ? 'selected' : '' }}>
                Feedback
            </option>
        </select>

        @error('subject')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div> -->


    {{-- MESSAGE --}}
    <div>
        <label for="message" class="block text-sm font-medium text-gray-700 mb-1">
            Message
        </label>
        <textarea name="message"
                  id="message"
                  rows="4"
                  class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500
                  @error('message') border-red-500 @else border-gray-300 @enderror">{{ old('message') }}</textarea>

        @error('message')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    {{-- TERMS --}}
    <!-- <div class="flex items-center">
        <input type="checkbox"
               name="terms"
               id="terms"
               class="h-4 w-4 text-blue-600 border-gray-300 rounded
               @error('terms') border-red-500 @enderror"
               {{ old('terms') ? 'checked' : '' }}>

        <label for="terms" class="ml-2 text-sm text-gray-700">
            I agree to the terms and conditions
        </label>
    </div>

    @error('terms')
        <p class="text-red-500 text-sm">{{ $message }}</p>
    @enderror -->

    {{-- SUBMIT --}}
    <button type="submit"
            class="w-full bg-blue-600 text-white py-2 rounded-md hover:bg-blue-700 transition">
        Submit
    </button>
</form>


</div>

</body>
</html>

