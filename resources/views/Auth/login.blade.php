<!DOCTYPE html>
<html lang="en" dir="ltr" data-bs-theme="light" data-color-theme="Blue_Theme" data-layout="vertical">

<head>
    <!-- Required meta tags -->
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Animate CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">

    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    <title>Bantuan Sosial - Login</title>
    
    <style>
        .preloader {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: #fff;
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .lds-ripple {
            display: inline-block;
            position: relative;
            width: 80px;
            height: 80px;
        }
        
        .lds-ripple div {
            position: absolute;
            border: 4px solid #3b82f6;
            opacity: 1;
            border-radius: 50%;
            animation: lds-ripple 1s cubic-bezier(0, 0.2, 0.8, 1) infinite;
        }
        
        .lds-ripple div:nth-child(2) {
            animation-delay: -0.5s;
        }
        
        @keyframes lds-ripple {
            0% {
                top: 36px;
                left: 36px;
                width: 0;
                height: 0;
                opacity: 1;
            }
            100% {
                top: 0px;
                left: 0px;
                width: 72px;
                height: 72px;
                opacity: 0;
            }
        }
        
        .auth-login-wrapper {
            max-width: 900px;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(8px);
            border-radius: 1rem;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        }
        
        .form-control {
            border: 1px solid #e0e0e0;
            transition: all 0.3s ease;
        }
        
        .form-control:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 0.2rem rgba(59, 130, 246, 0.25);
        }
        
        .form-control.is-invalid {
            border-color: #dc3545;
            box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25);
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #3b82f6, #06b6d4);
            border: none;
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(59, 130, 246, 0.3);
        }
        
        .btn-primary:disabled {
            opacity: 0.6;
            transform: none;
            box-shadow: none;
        }
        
        .login-illustration {
            max-width: 100%;
            height: auto;
        }
        
        .colored-toast {
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.95);
            color: #333;
            box-shadow: 0 8px 32px rgba(31, 38, 135, 0.15);
            border-left: 4px solid var(--toast-color);
            border-radius: 12px;
            padding: 16px;
            transform: translateY(15px);
            animation: toast-in 0.3s ease forwards;
            max-width: 400px;
        }
        
        @keyframes toast-in {
            0% {
                transform: translateY(-20px);
                opacity: 0;
            }
            100% {
                transform: translateY(0);
                opacity: 1;
            }
        }
        
        .colored-toast.swal2-icon-success {
            --toast-color: #10b981;
        }
        
        .colored-toast.swal2-icon-error {
            --toast-color: #ef4444;
        }
        
        .colored-toast.swal2-icon-warning {
            --toast-color: #f59e0b;
        }
        
        .colored-toast.swal2-icon-info {
            --toast-color: #3b82f6;
        }
        
        .colored-toast .swal2-title {
            font-size: 15px;
            font-weight: 500;
            margin: 0;
            color: inherit;
        }
        
        .colored-toast .swal2-icon {
            margin: 0 12px 0 0;
            height: 24px;
            width: 24px;
            min-width: 24px;
            border: none;
        }
        
        .colored-toast .swal2-close {
            color: #666;
            opacity: 0.6;
        }
        
        .colored-toast .swal2-close:hover {
            opacity: 1;
        }
        
        .invalid-feedback {
            font-size: 0.875rem;
            margin-top: 0.25rem;
        }
        
        [data-bs-theme="dark"] .colored-toast {
            background: rgba(30, 41, 59, 0.95);
            color: #e2e8f0;
        }
        
        
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.8; }
        }
        
        .session-expired-alert .alert-icon {
            color: #f59e0b;
            margin-right: 8px;
            font-size: 1.2rem;
        }
        
        .btn-loading {
            position: relative;
            color: transparent;
        }
        
        .btn-loading::after {
            content: "";
            position: absolute;
            width: 20px;
            height: 20px;
            top: 50%;
            left: 50%;
            margin-left: -10px;
            margin-top: -10px;
            border: 2px solid #ffffff;
            border-radius: 50%;
            border-top-color: transparent;
            animation: btn-loading-spin 1s ease infinite;
        }
        
        @keyframes btn-loading-spin {
            from { transform: rotate(0turn); }
            to { transform: rotate(1turn); }
        }
    </style>
</head>

<body>
    
    <div id="main-wrapper" class="p-0 bg-white">
        <div class="position-relative min-vh-100 d-flex align-items-center justify-content-center" style="background: linear-gradient(135deg, #3b82f6, #06b6d4);">
            <div class="auth-login-wrapper card shadow-lg border-0 overflow-hidden container position-relative z-1 h-100">
                <div class="card-body p-5">
                    <!-- Header Section - Full Width -->
                    <div class="text-center mb-5">
                        <h2 class="mb-3 fs-1 fw-bold text-primary">SISTEM PENDUKUNG KEPUTUSAN</h2>
                        <p class="text-dark fs-5 mb-0">Penerima Bantuan Sosial dengan metode <strong>SAW</strong>, <strong>TOPSIS</strong>, dan <strong>MAUT</strong></p>
                    </div>
                    <div class="position-relative text-center my-4">
                        <p class="mb-0 fs-5 px-3 d-inline-block bg-white rounded-pill z-1 position-relative">Login</p>
                        <span class="border-top w-100 position-absolute top-50 start-50 translate-middle"></span>
                    </div>
                    
                    <!-- Login Form and Illustration Section -->
                    <div class="row align-items-center justify-content-center">
                        <div class="col-lg-6 col-xl-5">
                            
    
                            <form id="loginForm" novalidate method="POST" action="/login-action">
                                <input type="hidden" name="_token" value="<?php echo csrf_token(); ?>">
                                
                                <div class="mb-3">
                                    <label class="form-label">Email <span class="text-danger">*</span></label>
                                    <input type="email" 
                                           name="email" 
                                           class="form-control rounded-pill px-4 py-2 <?php echo $errors->has('email') ? 'is-invalid' : ''; ?>" 
                                           placeholder="Masukkan email" 
                                           value="<?php echo old('email'); ?>"
                                           required>
                                    <?php if ($errors->has('email')): ?>
                                        <div class="invalid-feedback">
                                            <?php echo $errors->first('email'); ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Password <span class="text-danger">*</span></label>
                                    <input type="password" 
                                           name="password" 
                                           class="form-control rounded-pill px-4 py-2 <?php echo $errors->has('password') ? 'is-invalid' : ''; ?>" 
                                           placeholder="Masukkan password" 
                                           required>
                                    <?php if ($errors->has('password')): ?>
                                        <div class="invalid-feedback">
                                            <?php echo $errors->first('password'); ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                
                                <div class="d-flex justify-content-between align-items-center mb-4">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="flexCheckChecked" name="remember">
                                        <label class="form-check-label" for="flexCheckChecked">Ingat saya</label>
                                    </div>
                                </div>
                                
                                <button class="btn btn-primary w-100 py-2 rounded-pill fw-bold" type="submit" id="loginBtn">
                                    Masuk
                                </button>
                                
                            </form>
                        </div>
                        
                        <!-- Illustration -->
                        <div class="col-lg-6 d-none d-lg-block">
                            <div class="text-center">
                                <svg class="login-illustration" width="400" height="300" viewBox="0 0 400 300" xmlns="http://www.w3.org/2000/svg">
                                    <!-- Background Circle -->
                                    <circle cx="200" cy="150" r="120" fill="#f0f9ff" opacity="0.5"/>
                                    
                                    <!-- Computer Screen -->
                                    <rect x="140" y="100" width="120" height="80" rx="8" fill="#1e293b" stroke="#3b82f6" stroke-width="2"/>
                                    <rect x="150" y="110" width="100" height="60" rx="4" fill="#3b82f6" opacity="0.1"/>
                                    
                                    <!-- Screen Content -->
                                    <rect x="160" y="120" width="30" height="4" rx="2" fill="#3b82f6"/>
                                    <rect x="160" y="130" width="40" height="4" rx="2" fill="#06b6d4"/>
                                    <rect x="160" y="140" width="35" height="4" rx="2" fill="#3b82f6"/>
                                    
                                    <!-- Lock Icon -->
                                    <circle cx="200" cy="150" r="15" fill="#3b82f6" opacity="0.2"/>
                                    <path d="M195 145 h10 v10 h-10 z" fill="#3b82f6"/>
                                    <path d="M197 145 v-3 a3,3 0 0,1 6,0 v3" fill="none" stroke="#3b82f6" stroke-width="2"/>
                                    
                                    <!-- Computer Base -->
                                    <rect x="180" y="180" width="40" height="8" rx="4" fill="#64748b"/>
                                    <rect x="190" y="188" width="20" height="4" rx="2" fill="#94a3b8"/>
                                    
                                    <!-- Floating Elements -->
                                    <circle cx="120" cy="80" r="4" fill="#06b6d4" opacity="0.6"/>
                                    <circle cx="280" cy="90" r="6" fill="#3b82f6" opacity="0.4"/>
                                    <circle cx="300" cy="200" r="5" fill="#06b6d4" opacity="0.5"/>
                                    <circle cx="100" cy="220" r="3" fill="#3b82f6" opacity="0.7"/>
                                    
                                    <!-- Data Points -->
                                    <g transform="translate(80, 50)">
                                        <rect width="20" height="4" rx="2" fill="#10b981" opacity="0.8"/>
                                        <rect y="8" width="25" height="4" rx="2" fill="#f59e0b" opacity="0.8"/>
                                        <rect y="16" width="15" height="4" rx="2" fill="#ef4444" opacity="0.8"/>
                                    </g>
                                    
                                    <!-- Shield Icon -->
                                    <g transform="translate(320, 180)">
                                        <path d="M0 0 L8 -4 L16 0 L16 8 C16 12 8 16 8 16 S0 12 0 8 Z" fill="#10b981" opacity="0.7"/>
                                        <path d="M4 6 L7 9 L12 4" stroke="white" stroke-width="2" fill="none"/>
                                    </g>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        // Function to show styled alerts
        function showStyledAlert(type, message) {
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 6000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer);
                    toast.addEventListener('mouseleave', Swal.resumeTimer);
                },
                customClass: {
                    popup: 'colored-toast',
                    title: 'toast-title',
                    icon: 'toast-icon'
                }
            });

            Toast.fire({
                icon: type,
                title: message
            });
        }

        // Form submission with loading state
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            const submitBtn = document.getElementById('loginBtn');
            const email = document.querySelector('input[name="email"]');
            const password = document.querySelector('input[name="password"]');
            
            // Clear previous validation states
            email.classList.remove('is-invalid');
            password.classList.remove('is-invalid');
            
            // Client-side validation
            let hasError = false;
            
            if (!email.value.trim()) {
                email.classList.add('is-invalid');
                hasError = true;
            } else if (!isValidEmail(email.value)) {
                email.classList.add('is-invalid');
                hasError = true;
            }
            
            if (!password.value.trim()) {
                password.classList.add('is-invalid');
                hasError = true;
            }
            
            if (hasError) {
                e.preventDefault();
                showStyledAlert('error', 'Harap lengkapi semua field dengan benar');
                return;
            }
            
            // Show loading state
            submitBtn.classList.add('btn-loading');
            submitBtn.disabled = true;
        });
        
        function isValidEmail(email) {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return emailRegex.test(email);
        }
        
        // Handle Laravel session messages
        document.addEventListener('DOMContentLoaded', function() {
            // Success messages
            <?php if (session('success')): ?>
                showStyledAlert('success', '<?php echo addslashes(session('success')); ?>');
            <?php endif; ?>
            
            // Error messages
            <?php if (session('error')): ?>
                showStyledAlert('error', '<?php echo addslashes(session('error')); ?>');
            <?php endif; ?>
            
            // Warning messages
            <?php if (session('warning')): ?>
                showStyledAlert('warning', '<?php echo addslashes(session('warning')); ?>');
            <?php endif; ?>
            
            // Info messages
            <?php if (session('info')): ?>
                showStyledAlert('info', '<?php echo addslashes(session('info')); ?>');
            <?php endif; ?>
            
            // Show validation errors as alerts
            <?php if ($errors->any() && !$errors->has('email') && !$errors->has('password')): ?>
                <?php foreach ($errors->all() as $error): ?>
                    showStyledAlert('error', '<?php echo addslashes($error); ?>');
                <?php endforeach; ?>
            <?php endif; ?>
        });
        
        // Preloader
        window.addEventListener('load', function() {
            const preloader = document.querySelector('.preloader');
            if (preloader) {
                preloader.style.display = 'none';
            }
        });
        
    </script>
</body>

</html>