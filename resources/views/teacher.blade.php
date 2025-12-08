<form id="formFields" method="POST" action="{{ route('teacher.signup') }}" class="space-y-4">
    @csrf

    <!-- Sign Up Fields -->
    <div id="signupFields">
        <input type="text" name="fullname" placeholder="Full Name" class="w-full border border-gray-300 rounded p-2" required>
        <input type="text" name="course" placeholder="Course" class="w-full border border-gray-300 rounded p-2" required>
        <input type="text" name="department" placeholder="Department" class="w-full border border-gray-300 rounded p-2" required>
        <input type="password" name="password" placeholder="Password" class="w-full border border-gray-300 rounded p-2" required>
    </div>

    <!-- Log In Fields -->
    <div id="loginFields" class="hidden">
        <input type="text" name="fullname" placeholder="Full Name" class="w-full border border-gray-300 rounded p-2" required>
        <input type="password" name="password" placeholder="Password" class="w-full border border-gray-300 rounded p-2" required>
    </div>

    <button id="submitButton" type="submit"
        class="w-full bg-indigo-500 text-white py-2 rounded-lg hover:bg-indigo-600 transition-colors">
        Sign Up
    </button>
</form>

<!-- Toggle Text -->
<p class="mt-4 text-center">
    <span id="toggleText">Already have an account?</span>
    <button id="toggleBtn" class="text-indigo-500">Log In</button>
</p>

<script>

    form.action = "{{ route('teacher.login.submit') }}";   // for login
    form.action = "{{ route('teacher.register.submit') }}"; // for signup

    const signupFields = document.getElementById("signupFields");
    const loginFields = document.getElementById("loginFields");
    const submitButton = document.getElementById("submitButton");
    const form = document.getElementById("formFields");
    const toggleBtn = document.getElementById("toggleBtn");
    const toggleText = document.getElementById("toggleText");

    let isLogin = false;

    toggleBtn.addEventListener("click", function () {
        isLogin = !isLogin;

        if (isLogin) {
            signupFields.classList.add("hidden");
            loginFields.classList.remove("hidden");
            submitButton.textContent = "Log In";
            toggleBtn.textContent = "Sign Up";
            toggleText.textContent = "Don't have an account?";
            form.action = "{{ route('teacher.login') }}";
        } else {
            signupFields.classList.remove("hidden");
            loginFields.classList.add("hidden");
            submitButton.textContent = "Sign Up";
            toggleBtn.textContent = "Log In";
            toggleText.textContent = "Already have an account?";
            form.action = "{{ route('teacher.signup') }}";
        }
    });
</script>
