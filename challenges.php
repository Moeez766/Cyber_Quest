<?php
session_start();

// Ensure the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$show_back_btn = false;
include 'header.php';
?>


    <main class="container" style="max-width: 1000px; margin-top: 40px; text-align: left;">
        
        <h1 style="font-family: 'Fira Code', monospace; font-size: 2.5rem; margin-bottom: 10px;">
            <span class="blue">&gt;</span> Active Targets_
        </h1>
        <p style="color: var(--text-muted); margin-bottom: 40px; font-size: 1.1rem;">
            Select a vulnerability class below. Extract the flag and submit it on the target page.
        </p>

        <div class="challenge-grid">
            
            <div class="challenge-card">
                <div class="card-header">
                    <h3>01 // Admin Bypass</h3>
                    <span class="badge diff-easy">Easy</span>
                </div>
                <p class="card-category">Category: <span class="blue">SQL Injection</span></p>
                <p class="card-desc">The admin portal is using raw database queries. Craft a payload to bypass the authentication mechanism.</p>
                <a href="challenge_sqli.php" class="btn btn-outline btn-block">Engage Target</a>
            </div>

            <div class="challenge-card">
                <div class="card-header">
                    <h3>02 // Rogue Script</h3>
                    <span class="badge diff-easy">Easy</span>
                </div>
                <p class="card-category">Category: <span class="blue">Cross-Site Scripting</span></p>
                <p class="card-desc">The user search feature reflects input blindly. Execute a client-side alert to reveal the hidden system flag.</p>
                <a href="challenge_xss.php" class="btn btn-outline btn-block">Engage Target</a>
            </div>

            <div class="challenge-card">
                <div class="card-header">
                    <h3>03 // Roman Intercept</h3>
                    <span class="badge diff-very-easy">Very Easy</span>
                </div>
                <p class="card-category">Category: <span class="blue">Cryptography</span></p>
                <p class="card-desc">We intercepted a scrambled transmission. The commander likes to shift his troops forward by 3 positions.</p>
                <a href="challenge_crypto.php" class="btn btn-outline btn-block">Engage Target</a>
            </div>

            <div class="challenge-card">
                <div class="card-header">
                    <h3>04 // Corporate Secrets</h3>
                    <span class="badge diff-easy">Easy</span>
                </div>
                <p class="card-category">Category: <span class="blue">OSINT / Web</span></p>
                <p class="card-desc">A sloppy developer left sensitive backup codes on the public company directory. Dig them up.</p>
                <a href="challenge_osint.php" class="btn btn-outline btn-block">Engage Target</a>
            </div>

            <div class="challenge-card">
                <div class="card-header">
                    <h3>05 // Hidden In Plain Sight</h3>
                    <span class="badge diff-very-easy">Very Easy</span>
                </div>
                <p class="card-category">Category: <span class="blue">Steganography</span></p>
                <p class="card-desc">We secured a suspicious image file from a network tap. Use terminal forensics to pull the strings.</p>
                <a href="challenge_stego.php" class="btn btn-outline btn-block">Engage Target</a>
            </div>

        </div>
    </main>

</body>
</html>