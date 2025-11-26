<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GoFinder - LandingPage</title>
    <link rel="stylesheet" href="LandingPage.css">
    
</head>
<body>
    <header>
        <h1>GoFinder</h1>
        <nav>
            <a href="#" id="openLogin">Login</a>
            <a href="#" id="openSignup">Sign Up</a>
        </nav>
    </header>

    <section class="hero">
        <h2>Your Smart Route & Transport Finder</h2>
        <p>Plan your trips faster with real-time routes, available vehicles, and navigation guidance.</p>
        <button onclick="document.getElementById('openSignup').click()">Get Started</button>
    </section>

    <section class="features">
        <div class="feature-box"><h3>📅 Route Schedules</h3><p>View updated travel routes and daily schedules.</p></div>
        <div class="feature-box"><h3>🚌 Available Vehicles</h3><p>Find PUVs, buses, and jeeps per route.</p></div>
        <div class="feature-box"><h3>🔎 Quick Search</h3><p>Instantly locate transport options.</p></div>
        <div class="feature-box"><h3>📍 Smart Navigation</h3><p>Navigate city routes easily.</p></div>
    </section>

    <footer>© 2025 GoFinder. All Rights Reserved.</footer>

    <!-- Login Modal -->
    <div class="modal-bg" id="loginModal">
        <div class="modal">
            <h2>Login</h2>
            <form action="login.php" method="POST">
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit">Login</button>
            </form>
            <span class="close" onclick="closeModal('loginModal')">Close</span>
        </div>
    </div>

    <!-- Signup Modal -->
    <div class="modal-bg" id="signupModal">
        <div class="modal">
            <h2>SignUp</h2>
            <form action="register.php" method="POST">
                <input type="text" name="name" placeholder="fisrtName" required>
                <input type="text" name="name" placeholder="lastName" required>
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit">SignUp</button>
</form>
            <span class="close" onclick="closeModal('signupModal')">Close</span>
        </div>
    </div>

    <script>
        const loginModal = document.getElementById('loginModal');
        const signupModal = document.getElementById('signupModal');

        document.getElementById('openLogin').onclick = () => loginModal.style.display = 'flex';
        document.getElementById('openSignup').onclick = () => signupModal.style.display = 'flex';

        function closeModal(id) { document.getElementById(id).style.display = 'none'; }
    </script>
</body>
</html>