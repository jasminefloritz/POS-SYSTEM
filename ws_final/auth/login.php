<?php
//auth\login.php
include('../includes/header.php'); ?>

<style>
    body {
        margin: 0;
        height: 100vh;
        overflow: hidden;
        position: relative;
        font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
    }

    body::before {
        content: "";
        position: fixed;
        inset: 0;
        background: url('../assets/image/bg.png') no-repeat center center/cover;
        opacity: 0.25;
        z-index: -1;
    }

    .login-wrapper {
        height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    /* MODERN LOGIN CARD */
    .login-card {
        border-radius: 22px;
        padding: 2.2rem;
        background: #ffffff;
        box-shadow:
            0 10px 30px rgba(0, 0, 0, 0.08),
            0 2px 8px rgba(0, 0, 0, 0.04);
        animation: fadeIn 0.4s ease-in-out;
    }

    .login-card h3 {
        font-weight: 600;
        letter-spacing: 0.3px;
    }

    /* INPUTS */
    .login-card .form-control {
        border-radius: 12px;
        padding: 12px 14px;
        border: 1px solid #e5e7eb;
        background-color: #fafafa;
        transition: all 0.2s ease;
    }

    .login-card .form-control:focus {
        background-color: #fff;
        border-color: #6366f1;
        box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.15);
    }

    /* BUTTON */
    .login-card .btn-primary {
        border-radius: 14px;
        padding: 12px;
        font-weight: 500;
        background: linear-gradient(135deg, #6366f1, #4f46e5);
        border: none;
        transition: transform 0.15s ease, box-shadow 0.15s ease;
    }

    .login-card .btn-primary:hover {
        transform: translateY(-1px);
        box-shadow: 0 8px 18px rgba(79, 70, 229, 0.35);
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(8px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>


<div class="login-wrapper">
    <div class="col-md-4 login-card">

        <h3 class="text-center mb-3">Login</h3>
        <form action="login_save.php" method="POST">
            <div class="mb-3">
                <input type="email" name="email" class="form-control" placeholder="Enter email" required>
            </div>
            <div class="mb-3">
                <input type="password" name="password" class="form-control" placeholder="Enter password">
            </div>
            <button type="submit" class="btn btn-primary w-100">Login</button>
        </form>
    </div>
</div>

<?php include('../includes/footer.php'); ?>