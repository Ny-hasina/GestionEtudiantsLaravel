<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de Bord - Étudiant</title>
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            position: relative;
            overflow-x: hidden;
        }

        /* Effets de fond animés */
        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: 
                radial-gradient(circle at 20% 80%, rgba(255, 255, 255, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(255, 255, 255, 0.1) 0%, transparent 50%);
            z-index: 0;
        }

        .card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 24px;
            box-shadow: 
                0 20px 60px rgba(0, 0, 0, 0.2),
                0 0 0 1px rgba(255, 255, 255, 0.1);
            width: 100%;
            max-width: 600px;
            padding: 50px;
            animation: slideUp 0.8s cubic-bezier(0.22, 1, 0.36, 1);
            position: relative;
            z-index: 1;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(to right, #667eea, #764ba2, #f093fb, #f5576c);
            border-radius: 24px 24px 0 0;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(40px) scale(0.95);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .welcome-section {
            text-align: center;
            margin-bottom: 40px;
            padding-bottom: 30px;
            border-bottom: 1px solid rgba(0, 0, 0, 0.08);
        }

        .user-avatar {
            width: 120px;
            height: 120px;
            margin: 0 auto 25px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 48px;
            font-weight: bold;
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
            animation: pulse 2s infinite;
            position: relative;
            overflow: hidden;
        }

        .user-avatar::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.3) 0%, transparent 70%);
            transform: rotate(45deg);
        }

        @keyframes pulse {
            0%, 100% {
                transform: scale(1);
                box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
            }
            50% {
                transform: scale(1.05);
                box-shadow: 0 15px 40px rgba(102, 126, 234, 0.6);
            }
        }

        h2 {
            color: #2c3e50;
            font-size: 36px;
            font-weight: 800;
            margin-bottom: 10px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .subtitle {
            color: #7f8c8d;
            font-size: 18px;
            margin-bottom: 25px;
            line-height: 1.6;
        }

        .role-badge {
            display: inline-block;
            background: linear-gradient(135deg, #4CAF50, #2E7D32);
            color: white;
            padding: 8px 24px;
            border-radius: 50px;
            font-size: 14px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            box-shadow: 0 4px 15px rgba(76, 175, 80, 0.3);
            animation: badgeGlow 2s infinite alternate;
        }

        @keyframes badgeGlow {
            from {
                box-shadow: 0 4px 15px rgba(76, 175, 80, 0.3);
            }
            to {
                box-shadow: 0 4px 20px rgba(76, 175, 80, 0.6);
            }
        }

        .info-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }

        .info-card {
            background: white;
            border-radius: 16px;
            padding: 25px;
            text-align: center;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
            border: 1px solid rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .info-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .info-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(to right, #667eea, #764ba2);
        }

        .info-card i {
            font-size: 32px;
            color: #667eea;
            margin-bottom: 15px;
        }

        .info-card h3 {
            color: #2c3e50;
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .info-card p {
            color: #666;
            font-size: 28px;
            font-weight: 700;
        }

        .logout-form {
            text-align: center;
            margin-top: 30px;
            padding-top: 30px;
            border-top: 1px solid rgba(0, 0, 0, 0.08);
        }

        .btn-logout {
            background: linear-gradient(135deg, #ff6b6b, #ee5a52);
            color: white;
            border: none;
            padding: 18px 45px;
            border-radius: 50px;
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 12px;
            box-shadow: 0 8px 25px rgba(255, 107, 107, 0.3);
            position: relative;
            overflow: hidden;
        }

        .btn-logout:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 35px rgba(255, 107, 107, 0.4);
            background: linear-gradient(135deg, #ee5a52, #ff6b6b);
        }

        .btn-logout:active {
            transform: translateY(-1px);
        }

        .btn-logout::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: 0.5s;
        }

        .btn-logout:hover::before {
            left: 100%;
        }

        .last-login {
            color: #95a5a6;
            font-size: 14px;
            margin-top: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .floating-elements {
            position: absolute;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            pointer-events: none;
            z-index: 0;
        }

        .floating-element {
            position: absolute;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            animation: float 15s infinite linear;
        }

        .floating-element:nth-child(1) {
            width: 100px;
            height: 100px;
            top: 10%;
            left: 10%;
            animation-delay: 0s;
        }

        .floating-element:nth-child(2) {
            width: 150px;
            height: 150px;
            top: 60%;
            right: 10%;
            animation-delay: -5s;
        }

        .floating-element:nth-child(3) {
            width: 70px;
            height: 70px;
            bottom: 20%;
            left: 20%;
            animation-delay: -10s;
        }

        @keyframes float {
            0% {
                transform: translate(0, 0) rotate(0deg);
            }
            25% {
                transform: translate(20px, -20px) rotate(90deg);
            }
            50% {
                transform: translate(0, -40px) rotate(180deg);
            }
            75% {
                transform: translate(-20px, -20px) rotate(270deg);
            }
            100% {
                transform: translate(0, 0) rotate(360deg);
            }
        }

        /* Responsive */
        @media (max-width: 768px) {
            .card {
                padding: 40px 30px;
                margin: 20px;
            }

            h2 {
                font-size: 28px;
            }

            .user-avatar {
                width: 100px;
                height: 100px;
                font-size: 40px;
            }

            .info-cards {
                grid-template-columns: 1fr;
            }

            .btn-logout {
                padding: 16px 35px;
                font-size: 16px;
            }
        }

        @media (max-width: 480px) {
            .card {
                padding: 30px 20px;
            }

            h2 {
                font-size: 24px;
            }

            .user-avatar {
                width: 80px;
                height: 80px;
                font-size: 32px;
            }

            .subtitle {
                font-size: 16px;
            }
        }

        /* Animation du texte de bienvenue */
        .welcome-text {
            position: relative;
            display: inline-block;
        }

        .welcome-text::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 3px;
            background: linear-gradient(to right, #667eea, #764ba2);
            transition: width 1s ease;
        }

        .card:hover .welcome-text::after {
            width: 100%;
        }
    </style>
</head>
<body>

<div class="floating-elements">
    <div class="floating-element"></div>
    <div class="floating-element"></div>
    <div class="floating-element"></div>
</div>

<div class="card">
    <div class="welcome-section">
        <div class="user-avatar">
            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
        </div>
        
        <h2 class="welcome-text">Bienvenue, {{ Auth::user()->name }} !</h2>
        
        <p class="subtitle">Nous sommes ravis de vous revoir sur votre espace personnel</p>
        
        <div class="role-badge">
            <i class="fas fa-user-graduate"></i> Étudiant
        </div>
    </div>

    <div class="info-cards">
        <div class="info-card">
            <i class="fas fa-calendar-check"></i>
            <h3>Inscrit depuis</h3>
            <p>{{ Auth::user()->created_at->format('d/m/Y') }}</p>
        </div>
        
        <div class="info-card">
            <i class="fas fa-envelope"></i>
            <h3>Email vérifié</h3>
            <p>{{ Auth::user()->email_verified_at ? 'Oui' : 'Non' }}</p>
        </div>
        
        <div class="info-card">
            <i class="fas fa-user-circle"></i>
            <h3>Votre profil</h3>
            <p>Complet à 85%</p>
        </div>
        
        <div class="info-card">
            <i class="fas fa-clock"></i>
            <h3>Dernière connexion</h3>
            <p>{{ now()->format('H:i') }}</p>
        </div>
    </div>

    <div class="logout-form">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn-logout">
                <i class="fas fa-sign-out-alt"></i>
                <span>Se déconnecter</span>
            </button>
        </form>
        
        <div class="last-login">
            <i class="fas fa-info-circle"></i>
            <span>Session active • {{ now()->format('d/m/Y à H:i') }}</span>
        </div>
    </div>
</div>

<script>
    // Animation pour les cartes d'information
    document.addEventListener('DOMContentLoaded', function() {
        const infoCards = document.querySelectorAll('.info-card');
        
        infoCards.forEach((card, index) => {
            // Animation d'apparition en cascade
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            
            setTimeout(() => {
                card.style.transition = 'all 0.6s ease';
                card.style.opacity = '1';
                card.style.transform = 'translateY(0)';
            }, 100 * index);
            
            // Effet de profondeur au survol
            card.addEventListener('mouseenter', function() {
                this.style.zIndex = '10';
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.zIndex = '1';
            });
        });
        
        // Effet de saisie pour le nom d'utilisateur
        const userName = "{{ Auth::user()->name }}";
        const welcomeText = document.querySelector('.welcome-text');
        
        // Animation du bouton de déconnexion
        const logoutBtn = document.querySelector('.btn-logout');
        logoutBtn.addEventListener('click', function(e) {
            if (!confirm('Êtes-vous sûr de vouloir vous déconnecter ?')) {
                e.preventDefault();
                return;
            }
            
            // Animation de chargement
            this.innerHTML = `
                <span class="spinner"></span>
                <span>Déconnexion...</span>
            `;
            this.disabled = true;
            
            // Style du spinner
            const spinner = this.querySelector('.spinner');
            spinner.style.display = 'inline-block';
            spinner.style.width = '20px';
            spinner.style.height = '20px';
            spinner.style.border = '2px solid rgba(255, 255, 255, 0.3)';
            spinner.style.borderTopColor = 'white';
            spinner.style.borderRadius = '50%';
            spinner.style.animation = 'spin 1s linear infinite';
            spinner.style.marginRight = '10px';
        });
        
        // Animation des éléments flottants
        const floatingElements = document.querySelectorAll('.floating-element');
        floatingElements.forEach((el, index) => {
            el.style.animationDelay = `${-index * 5}s`;
        });
    });
    
    // Style pour le spinner
    const style = document.createElement('style');
    style.textContent = `
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
    `;
    document.head.appendChild(style);
    
    // Mettre à jour l'heure en temps réel
    function updateTime() {
        const now = new Date();
        const timeElements = document.querySelectorAll('.last-login span');
        if (timeElements[1]) {
            const dateStr = now.toLocaleDateString('fr-FR');
            const timeStr = now.toLocaleTimeString('fr-FR', { hour: '2-digit', minute: '2-digit' });
            timeElements[1].textContent = `Session active • ${dateStr} à ${timeStr}`;
        }
    }
    
    // Mettre à jour l'heure toutes les minutes
    setInterval(updateTime, 60000);
    updateTime(); // Initialiser
</script>

</body>
</html>