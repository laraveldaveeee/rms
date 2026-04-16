<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Neon Login Form</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            background-color: #111;
            color: #fff;
            font-family: 'Arial', sans-serif;
        }
        .neon {
            color: #00ffff; /* Neon color */
            text-shadow: 0 0 5px #00ffff, 0 0 10px #00ffff, 0 0 20px #00ffff, 0 0 30px #00ffff;
        }
        .glow {
            box-shadow: 0 0 5px #00ffff, 0 0 10px #00ffff, 0 0 20px #00ffff, 0 0 30px #00ffff;
        }
        @keyframes fadeIn {
            0% { opacity: 0; }
            100% { opacity: 1; }
        }
        .fade-in {
            animation: fadeIn 1s ease-in-out;
        }
    </style>
</head>
<body class="flex items-center justify-center h-screen">

    <!-- Neon Login Form Container -->
    <div class="w-full max-w-md p-8 bg-gray-800 rounded-lg shadow-lg fade-in">
        <h2 class="text-4xl font-bold text-center neon mb-6">Sign In</h2>
        
        <form class="space-y-6">
            <div>
                <label for="email" class="block mb-2 text-sm text-gray-300">Email</label>
                <input id="email" type="email" class="w-full p-3 bg-gray-700 rounded-md text-gray-200 focus:outline-none focus:ring-2 focus:ring-cyan-500 placeholder-gray-400 transition-all duration-200" placeholder="Enter your email" required>
            </div>

            <div>
                <label for="password" class="block mb-2 text-sm text-gray-300">Password</label>
                <input id="password" type="password" class="w-full p-3 bg-gray-700 rounded-md text-gray-200 focus:outline-none focus:ring-2 focus:ring-cyan-500 placeholder-gray-400 transition-all duration-200" placeholder="Enter your password" required>
            </div>

            <div class="flex justify-between items-center">
                <label class="flex items-center text-sm text-gray-300">
                    <input type="checkbox" class="form-checkbox bg-gray-700 rounded focus:ring-2 focus:ring-cyan-500">
                    <span class="ml-2">Remember me</span>
                </label>
                <a href="#" class="text-sm text-cyan-400 hover:text-cyan-600 transition-all duration-200">Forgot password?</a>
            </div>

            <button type="submit" class="w-full bg-cyan-500 hover:bg-cyan-600 transition-colors duration-300 p-3 rounded-lg text-white font-semibold glow">
                Sign In
            </button>
        </form>

        <div class="mt-6 text-center">
            <p class="text-gray-400">Don't have an account? <a href="#" class="text-cyan-400 hover:text-cyan-600 transition-all duration-200">Sign up</a></p>
        </div>
    </div>

</body>
</html>
