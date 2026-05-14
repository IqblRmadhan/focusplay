<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - FocusPlay</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body>

    <h2>Login FocusPlay</h2>

    <button id="googleLogin">Login dengan Google</button>

    <hr>

    <h3>Login Email</h3>

    <input type="email" id="email" placeholder="Email">
    <br><br>

    <input type="password" id="password" placeholder="Password">
    <br><br>

    <button id="emailLogin">Login</button>

    <p id="message"></p>

    <p>Belum punya akun? <a href="{{ route('register') }}">Daftar di sini</a></p>

    <script type="module">
        import { initializeApp } from "https://www.gstatic.com/firebasejs/10.12.2/firebase-app.js";
        import {
            getAuth,
            GoogleAuthProvider,
            signInWithPopup,
            signInWithEmailAndPassword
        } from "https://www.gstatic.com/firebasejs/10.12.2/firebase-auth.js";

       const firebaseConfig = {
  apiKey: "AIzaSyCq_090cRj2jM2e8lTSY-yhh28BkCzfCCQ",
  authDomain: "focusplay-20eb1.firebaseapp.com",
  projectId: "focusplay-20eb1",
  storageBucket: "focusplay-20eb1.firebasestorage.app",
  messagingSenderId: "931044958006",
  appId: "1:931044958006:web:863a84a4319634a2b65d97"
};

        const app = initializeApp(firebaseConfig);
        const auth = getAuth(app);
        const provider = new GoogleAuthProvider();
        const message = document.getElementById('message');

        async function sendTokenToLaravel(user) {
            const idToken = await user.getIdToken();

            const response = await fetch("{{ route('firebase.login') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({
                    idToken: idToken
                })
            });

            const data = await response.json();

            if (data.success) {
                window.location.href = data.redirect;
            } else {
                message.innerText = data.message;
            }
        }

        document.getElementById('googleLogin').addEventListener('click', async function () {
            try {
                const result = await signInWithPopup(auth, provider);
                await sendTokenToLaravel(result.user);
            } catch (error) {
                message.innerText = error.message;
            }
        });

        document.getElementById('emailLogin').addEventListener('click', async function () {
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;

            try {
                const result = await signInWithEmailAndPassword(auth, email, password);
                await sendTokenToLaravel(result.user);
            } catch (error) {
                message.innerText = error.message;
            }
        });
    </script>

</body>
</html>