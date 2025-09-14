<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account | Loss Tracking</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --dark-teal: #0A3D4A;
            --light-gray: #f7f7f7;
            --medium-gray: #e0e0e0;
            --text-gray: #6b7280;
            --white: #ffffff;
            --black: #111827;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--white);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .register-container {
            display: flex;
            width: 100%;
            max-width: 1200px;
            min-height: 700px;
            background-color: var(--white);
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            border-radius: 12px;
            overflow: hidden;
        }

        .form-section {
            flex: 1;
            padding: 50px 60px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .logo {
            font-weight: 700;
            font-size: 1.5rem;
            color: var(--black);
            margin-bottom: 40px;
        }

        .form-section h1 {
            font-size: 2rem;
            font-weight: 700;
            color: var(--black);
            margin-bottom: 10px;
        }

        .form-section p {
            color: var(--text-gray);
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--black);
        }

        .form-group input {
            width: 100%;
            padding: 14px;
            border: 1px solid var(--medium-gray);
            border-radius: 8px;
            background-color: var(--light-gray);
            font-size: 1rem;
            color: var(--black);
            transition: all 0.2s ease;
        }

        .form-group input:focus {
            outline: none;
            border-color: var(--dark-teal);
            background-color: var(--white);
        }

        .main-button {
            width: 100%;
            padding: 15px;
            border: none;
            border-radius: 8px;
            background-color: var(--dark-teal);
            color: var(--white);
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.2s ease;
            margin-top: 10px;
        }

        .main-button:hover {
            background-color: #08313b;
        }

        .bottom-link {
            text-align: center;
            margin-top: 30px;
            color: var(--text-gray);
        }

        .bottom-link a {
            color: var(--dark-teal);
            font-weight: 600;
            text-decoration: none;
        }

        .info-section {
            flex: 1;
            background-color: var(--dark-teal);
            color: var(--white);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 60px;
            text-align: center;
            background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.04'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }

        .info-card {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 30px;
            backdrop-filter: blur(5px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .info-card p {
            font-weight: 500;
            font-size: 1.1rem;
        }

        .info-section h2 {
            font-size: 2.2rem;
            font-weight: 700;
            line-height: 1.3;
            margin-bottom: 20px;
        }

        .info-section p {
            font-size: 1.1rem;
            max-width: 400px;
            color: rgba(255, 255, 255, 0.8);
        }

        @media (max-width: 992px) {
            .info-section {
                display: none;
            }

            .form-section {
                padding: 40px;
            }
        }

        @media (max-width: 480px) {
            .form-section {
                padding: 30px;
            }
        }
    </style>
</head>

<body>
    <div class="register-container">
        <div class="form-section">
            <div class="logo">LOSS TRACK</div>
            <h1>Create an account</h1>
            <p>Start your journey with us today.</p>
            <form action="{{ route('register') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="name">Name</label>
                    <input type="text" id="name" name="name" placeholder="Enter your full name"
                        value="{{ old('name') }}" required>
                    @error('name') <span style="color: red; font-size: 0.8rem;">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" placeholder="Enter your username"
                        value="{{ old('username') }}" required>
                    @error('username') <span style="color: red; font-size: 0.8rem;">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" placeholder="Enter your email"
                        value="{{ old('email') }}" required>
                    @error('email') <span style="color: red; font-size: 0.8rem;">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Create a password" required>
                    @error('password') <span style="color: red; font-size: 0.8rem;">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label for="password_confirmation">Ulangi Password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation"
                        placeholder="Confirm your password" required>
                </div>
                <button type="submit" class="main-button">Sign up</button>
            </form>
            <div class="bottom-link">
                Already have an account? <a href="{{ route('login') }}">Log in</a>
            </div>
        </div>
        <div class="info-section">
            <div class="info-card">
                <p>"Jangan biarkan kerugian kecil menumpuk menjadi masalah besar. Lacak semuanya di sini."</p>
            </div>
            <h2>Kendalikan Setiap Kehilangan, Tingkatkan Efisiensi.</h2>
            <p>Platform kami membantu Anda melacak, menganalisis, dan mengurangi kerugian di seluruh proses operasional
                Anda secara akurat.</p>
        </div>
    </div>
</body>

</html>