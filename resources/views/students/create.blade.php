<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter étudiant</title>
    <link rel="stylesheet" href="{{ asset('css/student.css') }}">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 500px;
            padding: 40px;
            animation: slideUp 0.5s ease-out;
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
            color: #333;
            text-align: center;
            margin-bottom: 30px;
            font-size: 28px;
            font-weight: 600;
            position: relative;
            padding-bottom: 15px;
        }

        h2::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 4px;
            background: linear-gradient(to right, #6a11cb, #2575fc);
            border-radius: 2px;
        }

        .error {
            background: #ffe6e6;
            border: 1px solid #ff9999;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 25px;
            list-style: none;
        }

        .error li {
            color: #d32f2f;
            font-size: 14px;
            padding: 5px 0;
            display: flex;
            align-items: center;
        }

        .error li::before {
            content: '⚠';
            margin-right: 8px;
            font-size: 16px;
        }

        .form-group {
            margin-bottom: 25px;
            position: relative;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #555;
            font-weight: 500;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .form-group input {
            width: 100%;
            padding: 15px 20px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 16px;
            transition: all 0.3s ease;
            background: #f8f9fa;
        }

        .form-group input:focus {
            outline: none;
            border-color: #6a11cb;
            background: white;
            box-shadow: 0 0 0 3px rgba(106, 17, 203, 0.1);
        }

        .form-group input::placeholder {
            color: #aaa;
        }

        .password-container {
            position: relative;
        }

        .toggle-password {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #666;
            cursor: pointer;
            font-size: 18px;
        }

        .toggle-password:hover {
            color: #6a11cb;
        }

        .submit-btn {
            width: 100%;
            padding: 16px;
            background: linear-gradient(to right, #6a11cb, #2575fc);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 10px;
            letter-spacing: 1px;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 7px 20px rgba(106, 17, 203, 0.3);
        }

        .submit-btn:active {
            transform: translateY(0);
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 25px;
            color: #666;
            text-decoration: none;
            font-size: 15px;
            transition: color 0.3s ease;
            padding: 10px;
            border-radius: 6px;
        }

        .back-link:hover {
            color: #6a11cb;
            background: #f5f5f5;
        }

        .back-link::before {
            content: '←';
            margin-right: 8px;
            font-size: 18px;
        }

        /* Responsive */
        @media (max-width: 600px) {
            .card {
                padding: 30px 20px;
            }
            
            h2 {
                font-size: 24px;
            }
            
            .form-group input {
                padding: 12px 15px;
            }
            
            .submit-btn {
                padding: 14px;
            }
        }

        /* Animation pour les inputs */
        .form-group input:valid {
            border-color: #4CAF50;
        }

        /* Style pour les inputs avec erreur */
        .form-group input.error-input {
            border-color: #f44336;
            background: #fff5f5;
        }
    </style>
</head>
<body>

<div class="card">
    <h2>Ajouter un étudiant</h2>

    @if($errors->any())
        <ul class="error">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST" action="{{ route('students.store') }}" id="studentForm">
        @csrf

        <div class="form-group">
            <label for="name">Nom complet</label>
            <input type="text" 
                   id="name" 
                   name="name" 
                   placeholder="Ex: Jean Dupont" 
                   value="{{ old('name') }}"
                   required
                   class="{{ $errors->has('name') ? 'error-input' : '' }}">
        </div>

        <div class="form-group">
            <label for="email">Adresse email</label>
            <input type="email" 
                   id="email" 
                   name="email" 
                   placeholder="Ex: jean.dupont@example.com" 
                   value="{{ old('email') }}"
                   required
                   class="{{ $errors->has('email') ? 'error-input' : '' }}">
        </div>

        <div class="form-group">
            <label for="password">Mot de passe</label>
            <div class="password-container">
                <input type="password" 
                       id="password" 
                       name="password" 
                       placeholder="Minimum 8 caractères" 
                       required
                       minlength="8"
                       class="{{ $errors->has('password') ? 'error-input' : '' }}">
                <button type="button" class="toggle-password" onclick="togglePassword()">
                    👁️
                </button>
            </div>
            <small style="color: #666; font-size: 12px; margin-top: 5px; display: block;">
                Le mot de passe doit contenir au moins 8 caractères
            </small>
        </div>

        <button type="submit" class="submit-btn">
            <span class="btn-text">Enregistrer l'étudiant</span>
        </button>
    </form>

    <a href="{{ route('students.index') }}" class="back-link">Retour à la liste</a>
</div>

<script>
    // Fonction pour afficher/masquer le mot de passe
    function togglePassword() {
        const passwordInput = document.getElementById('password');
        const toggleBtn = document.querySelector('.toggle-password');
        
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            toggleBtn.textContent = '🔒';
        } else {
            passwordInput.type = 'password';
            toggleBtn.textContent = '👁️';
        }
    }

    // Animation du bouton submit
    document.querySelector('.submit-btn').addEventListener('mouseenter', function() {
        this.style.transform = 'translateY(-2px)';
    });

    document.querySelector('.submit-btn').addEventListener('mouseleave', function() {
        this.style.transform = 'translateY(0)';
    });

    // Validation en temps réel
    const form = document.getElementById('studentForm');
    const inputs = form.querySelectorAll('input[required]');
    
    inputs.forEach(input => {
        input.addEventListener('blur', function() {
            if (this.value.trim() !== '') {
                this.classList.remove('error-input');
            }
        });
        
        input.addEventListener('input', function() {
            if (this.value.trim() !== '') {
                this.classList.remove('error-input');
            }
        });
    });

    // Animation de chargement sur soumission
    form.addEventListener('submit', function() {
        const submitBtn = document.querySelector('.submit-btn');
        submitBtn.innerHTML = '<span class="btn-text">Enregistrement en cours...</span>';
        submitBtn.disabled = true;
    });
</script>

</body>
</html>