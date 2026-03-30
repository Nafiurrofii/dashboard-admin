<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Secured</title>
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f9fafb; display: flex; justify-content: center; align-items: flex-start; min-height: 100vh; margin: 0; padding-top: 4rem; }
        .dashboard-container { background: white; padding: 2rem; border-radius: 8px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); width: 90%; max-width: 600px; }
        h1 { margin-top: 0; color: #111827; }
        .user-info { margin-top: 1rem; padding: 1rem; background: #eff6ff; border-radius: 6px; }
        .user-info p { margin: 0.5rem 0; color: #1e40af; }
        .btn-danger { margin-top: 1.5rem; padding: 0.75rem 1.5rem; background-color: #ef4444; color: white; border: none; border-radius: 4px; font-weight: bold; cursor: pointer; transition: background-color 0.2s; }
        .btn-danger:hover { background-color: #dc2626; }
    </style>
</head>
<body>

<div class="dashboard-container" id="dashboardContent" style="display: none;">
    <h1>Welcome to Dashboard</h1>
    <p>You have successfully logged in via JWT Authentication!</p>
    
    <div class="user-info" id="userInfo">
        <!-- User data will be populated here -->
    </div>

    <button id="logoutBtn" class="btn-danger">Log Out</button>
</div>

<script>
    // 1. Validasi Token LocalStorage
    const token = localStorage.getItem('jwt_token');
    if (!token) {
        window.location.href = '/login';
    } else {
        document.getElementById('dashboardContent').style.display = 'block';
        
        // 2. Load User Data
        try {
            const userData = JSON.parse(localStorage.getItem('user_data'));
            if(userData) {
                document.getElementById('userInfo').innerHTML = `
                    <p><strong>First Name:</strong> ${userData.first_name}</p>
                    <p><strong>Username:</strong> ${userData.username}</p>
                    <p><strong>Email:</strong> ${userData.email}</p>
                `;
            }
        } catch(e) {
            console.error("Gagal melakukan parsing data user lokal");
        }
    }

    // 3. Logout handler
    document.getElementById('logoutBtn').addEventListener('click', async function() {
        if(confirm('Apakah Anda yakin ingin *log out*?')) {
            const token = localStorage.getItem('jwt_token');
            
            try {
                // Panggil API Logout untuk mem-blacklist token di server
                await fetch('/api/logout', {
                    method: 'POST',
                    headers: {
                        'Authorization': 'Bearer ' + token,
                        'Accept': 'application/json'
                    }
                });
            } catch (error) {
                console.error("Gagal logout di server, tapi session lokal tetap akan dimusnahkan", error);
            }

            // Bersihkan local storage
            localStorage.removeItem('jwt_token');
            localStorage.removeItem('user_data');
            
            // Redirect
            window.location.href = '/login';
        }
    });
</script>

</body>
</html>
