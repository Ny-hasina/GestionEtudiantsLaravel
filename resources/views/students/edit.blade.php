<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier l'étudiant</title>
    <link rel="stylesheet" href="{{ asset('css/student.css') }}">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        html, body {
            height: 100%;
            width: 100%;
        }

        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 500px;
            padding: 40px;
            animation: slideUp 0.5s ease-out;
            position: relative;
            overflow: hidden;
        }

        .card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(to right, #3498db, #2ecc71);
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        h2 {
            color: #2c3e50;
            text-align: center;
            margin-bottom: 35px;
            font-size: 28px;
            font-weight: 700;
            position: relative;
            padding-bottom: 15px;
        }

        h2::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background: linear-gradient(to right, #3498db, #2ecc71);
            border-radius: 2px;
        }

        .student-info {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 30px;
            border-left: 4px solid #3498db;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .student-avatar {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #3498db, #2ecc71);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 24px;
            font-weight: bold;
            flex-shrink: 0;
        }

        .student-details h3 {
            color: #2c3e50;
            margin-bottom: 5px;
            font-size: 18px;
        }

        .student-details p {
            color: #666;
            font-size: 14px;
        }

        .error {
            background: #ffe6e6;
            border: 1px solid #ff9999;
            border-radius: 10px;
            padding: 15px 20px;
            margin-bottom: 25px;
            list-style: none;
        }

        .error li {
            color: #d32f2f;
            font-size: 14px;
            padding: 8px 0;
            display: flex;
            align-items: center;
            border-bottom: 1px solid rgba(255, 153, 153, 0.3);
        }

        .error li:last-child {
            border-bottom: none;
        }

        .error li::before {
            content: '⚠';
            margin-right: 10px;
            font-size: 16px;
        }

        .form-group {
            margin-bottom: 25px;
            position: relative;
        }

        .form-group label {
            display: block;
            margin-bottom: 10px;
            color: #2c3e50;
            font-weight: 600;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .form-group .input-wrapper {
            position: relative;
        }

        .form-group input {
            width: 100%;
            padding: 16px 20px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 16px;
            transition: all 0.3s ease;
            background: #f8f9fa;
            color: #333;
        }

        .form-group input:focus {
            outline: none;
            border-color: #3498db;
            background: white;
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
        }

        .form-group input.error-input {
            border-color: #e74c3c;
            background: #fff5f5;
        }

        .input-icon {
            position: absolute;
            right: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: #666;
            font-size: 18px;
        }

        .form-actions {
            display: flex;
            gap: 15px;
            margin-top: 35px;
        }

        .btn-submit, .btn-cancel {
            flex: 1;
            padding: 16px;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            border: none;
            text-decoration: none;
            text-align: center;
        }

        .btn-submit {
            background: linear-gradient(to right, #3498db, #2980b9);
            color: white;
            box-shadow: 0 4px 15px rgba(52, 152, 219, 0.2);
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(52, 152, 219, 0.3);
            background: linear-gradient(to right, #2980b9, #3498db);
        }

        .btn-cancel {
            background: #f8f9fa;
            color: #666;
            border: 2px solid #e0e0e0;
        }

        .btn-cancel:hover {
            background: #e9ecef;
            color: #333;
            border-color: #d0d0d0;
            transform: translateY(-2px);
        }

        .password-note {
            background: #f0f7ff;
            border-radius: 8px;
            padding: 15px;
            margin-top: 5px;
            font-size: 14px;
            color: #3498db;
            border-left: 3px solid #3498db;
        }

        .password-note i {
            margin-right: 8px;
        }

        /* Responsive */
        @media (max-width: 600px) {
            .card {
                padding: 30px 25px;
                margin: 10px;
            }
            
            h2 {
                font-size: 24px;
                margin-bottom: 25px;
            }
            
            .student-info {
                flex-direction: column;
                text-align: center;
                padding: 15px;
            }
            
            .form-actions {
                flex-direction: column;
            }
            
            .btn-submit, .btn-cancel {
                width: 100%;
            }
            
            .form-group input {
                padding: 14px 16px;
            }
        }

        @media (max-width: 400px) {
            .card {
                padding: 25px 20px;
            }
            
            h2 {
                font-size: 22px;
            }
        }

        /* Animation pour les inputs */
        .form-group input:valid:not(:placeholder-shown) {
            border-color: #27ae60;
        }

        /* Loading animation */
        .loading {
            display: none;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            border-top-color: white;
            animation: spin 1s ease-in-out infinite;
            margin-right: 10px;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }
    </style>
</head>
<body>

<div class="card">
    <div class="student-info">
        <div class="student-avatar">
            {{ strtoupper(substr($student->name, 0, 1)) }}
        </div>
        <div class="student-details">
            <h3>Modification de l'étudiant</h3>
            <p>ID: #{{ $student->id }}</p>
        </div>
    </div>

    <h2>Modifier les informations</h2>

    @if($errors->any())
        <ul class="error">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST" action="{{ route('students.update', $student) }}" id="editForm">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="name"><i class="fas fa-user"></i> Nom complet</label>
            <div class="input-wrapper">
                <input type="text" 
                       id="name" 
                       name="name" 
                       value="{{ old('name', $student->name) }}"
                       required
                       placeholder="Ex: Jean Dupont"
                       class="{{ $errors->has('name') ? 'error-input' : '' }}">
                <span class="input-icon">👤</span>
            </div>
        </div>

        <div class="form-group">
            <label for="email"><i class="fas fa-envelope"></i> Adresse email</label>
            <div class="input-wrapper">
                <input type="email" 
                       id="email" 
                       name="email" 
                       value="{{ old('email', $student->email) }}"
                       required
                       placeholder="Ex: jean.dupont@example.com"
                       class="{{ $errors->has('email') ? 'error-input' : '' }}">
                <span class="input-icon">✉️</span>
            </div>
        </div>

        <div class="form-group">
            <label for="password"><i class="fas fa-lock"></i> Mot de passe (optionnel)</label>
            <div class="input-wrapper">
                <input type="password" 
                       id="password" 
                       name="password" 
                       placeholder="Laissez vide pour ne pas modifier"
                       minlength="8">
                <span class="input-icon">🔒</span>
            </div>
            <div class="password-note">
                <i class="fas fa-info-circle"></i>
                Remplissez ce champ uniquement si vous souhaitez modifier le mot de passe
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-submit" id="submitBtn">
                <span class="loading"></span>
                <span class="btn-text">
                    <i class="fas fa-save"></i> Mettre à jour
                </span>
            </button>
            <a href="{{ route('students.index') }}" class="btn-cancel">
                <i class="fas fa-arrow-left"></i> Annuler
            </a>
        </div>
    </form>
</div>

<script>
    // Animation de chargement
    const form = document.getElementById('editForm');
    const submitBtn = document.getElementById('submitBtn');
    const loading = submitBtn.querySelector('.loading');
    const btnText = submitBtn.querySelector('.btn-text');
    
    form.addEventListener('submit', function(e) {
        // Validation côté client
        const name = document.getElementById('name').value.trim();
        const email = document.getElementById('email').value.trim();
        const password = document.getElementById('password').value;
        
        let isValid = true;
        
        // Validation du nom
        if (name.length < 2) {
            showError('name', 'Le nom doit contenir au moins 2 caractères');
            isValid = false;
        }
        
        // Validation de l'email
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(email)) {
            showError('email', 'Veuillez entrer une adresse email valide');
            isValid = false;
        }
        
        // Validation du mot de passe (si fourni)
        if (password && password.length < 8) {
            showError('password', 'Le mot de passe doit contenir au moins 8 caractères');
            isValid = false;
        }
        
        if (!isValid) {
            e.preventDefault();
            return;
        }
        
        // Si validation réussie, afficher l'animation de chargement
        loading.style.display = 'block';
        btnText.textContent = 'Mise à jour...';
        submitBtn.disabled = true;
    });
    
    function showError(fieldId, message) {
        const field = document.getElementById(fieldId);
        const formGroup = field.closest('.form-group');
        
        // Ajouter la classe d'erreur
        field.classList.add('error-input');
        
        // Créer ou mettre à jour le message d'erreur
        let errorMsg = formGroup.querySelector('.error-message');
        if (!errorMsg) {
            errorMsg = document.createElement('div');
            errorMsg.className = 'error-message';
            errorMsg.style.color = '#e74c3c';
            errorMsg.style.fontSize = '13px';
            errorMsg.style.marginTop = '5px';
            formGroup.appendChild(errorMsg);
        }
        errorMsg.textContent = message;
        
        // Focus sur le champ en erreur
        field.focus();
        
        // Supprimer le message d'erreur lors de la saisie
        field.addEventListener('input', function() {
            this.classList.remove('error-input');
            if (errorMsg) {
                errorMsg.remove();
            }
        });
    }
    
    // Toggle pour afficher/masquer le mot de passe
    const passwordInput = document.getElementById('password');
    const passwordIcon = document.querySelector('#password + .input-icon');
    
    if (passwordIcon) {
        passwordIcon.style.cursor = 'pointer';
        passwordIcon.addEventListener('click', function() {
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                this.textContent = '👁️';
            } else {
                passwordInput.type = 'password';
                this.textContent = '🔒';
            }
        });
    }
    
    // Validation en temps réel
    const inputs = form.querySelectorAll('input[required]');
    inputs.forEach(input => {
        input.addEventListener('blur', function() {
            if (this.value.trim() === '') {
                this.classList.add('error-input');
            } else {
                this.classList.remove('error-input');
            }
        });
        
        input.addEventListener('input', function() {
            if (this.value.trim() !== '') {
                this.classList.remove('error-input');
                const errorMsg = this.closest('.form-group').querySelector('.error-message');
                if (errorMsg) {
                    errorMsg.remove();
                }
            }
        });
    });
</script>

<!-- Font Awesome pour les icônes -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

</body>
</html>