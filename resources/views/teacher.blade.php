<form id="formFields" method="POST" class="space-y-4">
    @csrf
    @if ($errors->any())
        <div class="text-red-500 mb-4">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Sign Up Fields -->
    <div id="signupFields">
        <input type="text" name="fullname" placeholder="Full Name" class="w-full border border-gray-300 rounded p-2" value="{{ old('fullname') }}" required>
        <input type="text" name="course" placeholder="Course" class="w-full border border-gray-300 rounded p-2" value="{{ old('course') }}" required>
        <input type="text" name="department" placeholder="Department" class="w-full border border-gray-300 rounded p-2" value="{{ old('department') }}" required>
        <input type="password" name="password" placeholder="Password" class="w-full border border-gray-300 rounded p-2" required>
    </div>

    <!-- Log In Fields -->
    <div id="loginFields" class="hidden">
        <input type="text" name="fullname" placeholder="Full Name" class="w-full border border-gray-300 rounded p-2" value="{{ old('fullname') }}" required>
        <input type="password" name="password" placeholder="Password" class="w-full border border-gray-300 rounded p-2" required>
    </div>

    <!-- Submit Button -->
    <button id="submitButton" type="submit"
        class="w-full bg-indigo-500 text-white py-2 rounded-lg hover:bg-indigo-600 transition-colors">
        Sign Up
    </button>
</form>