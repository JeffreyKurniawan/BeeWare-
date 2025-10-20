<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beeware Login</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;700&display=swap" rel="stylesheet">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>
<body>
    <div class="login-container">
        <div class="logo-text">
            <img src="{{ Vite::asset('resources/images/BEEWare_logo.png') }}" alt="Logo" class="logo-img">
            <h1 class="logo-title">BEE<span class="highlight">ware!</span>
                <span class="spark">⚡️</span>
            </h1>
        </div>
        <h2 class="login-title">Login</h1>
        
        <form class="login-form">

            <div class="input-group">
                <span class="user-info">
                    <svg class="user-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" />
                    </svg>
                </span>
                <input type="text" class="input-student-id" type="text" id="student_id" name="student_id" placeholder="Student ID / NIM" required>
            
            </div>
            <div class="input-container">
                <span class="icon-wrapper">
                    <svg class="icon-lock" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd" />
                    </svg>
                </span>
                <input 
                    class="input-password" 
                    type="password" 
                    id="password" 
                    name="password" 
                    placeholder="Password" 
                    required>
            </div>
            <div class="divider">
                <span class="line"></span>
                <span class="text">OR</span>
                <span class="line"></span>
            </div>
            <a href="#" class="btn-microsoft">
                <svg class="icon-microsoft" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 21 21">
                    <path fill="#f25022" d="M1 1h9v9H1z"/>
                    <path fill="#00a4ef" d="M1 11h9v9H1z"/>
                    <path fill="#7fba00" d="M11 1h9v9h-9z"/>
                    <path fill="#ffb900" d="M11 11h9v9h-9z"/>
                </svg>
                <span>Sign in with Microsoft</span>
            </a>
            </div>
        </form>
    </div>
    
       
    

</body>
</html>

