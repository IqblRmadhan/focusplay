const firebaseConfig = @json(config('firebase.web'));
let firebaseClientPromise;

function getFirebaseClient() {
    if (!firebaseConfig.apiKey || !firebaseConfig.authDomain || !firebaseConfig.projectId || !firebaseConfig.appId) {
        return Promise.reject(Object.assign(new Error('Firebase web configuration is incomplete.'), {
            code: 'auth/not-configured'
        }));
    }

    if (!firebaseClientPromise) {
        firebaseClientPromise = Promise.all([
            import('https://www.gstatic.com/firebasejs/10.12.2/firebase-app.js'),
            import('https://www.gstatic.com/firebasejs/10.12.2/firebase-auth.js')
        ]).then(([appSdk, authSdk]) => {
            const app = appSdk.initializeApp(firebaseConfig);

            return {
                ...authSdk,
                auth: authSdk.getAuth(app),
                provider: new authSdk.GoogleAuthProvider()
            };
        }).catch(error => {
            firebaseClientPromise = null;
            error.code = error.code || 'auth/network-request-failed';
            throw error;
        });
    }

    return firebaseClientPromise;
}
