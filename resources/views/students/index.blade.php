<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Étudiants</title>
    <link rel="stylesheet" href="{{ asset('css/student.css') }}">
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
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .container {
            flex: 1;
            width: 100%;
            padding: 0;
            display: flex;
            flex-direction: column;
        }

        .card {
            background: white;
            border-radius: 0;
            box-shadow: none;
            padding: 30px 40px;
            animation: fadeIn 0.6s ease-out;
            flex: 1;
            display: flex;
            flex-direction: column;
            width: 100%;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #f0f0f0;
            flex-wrap: wrap;
            gap: 20px;
        }

        h2 {
            color: #2c3e50;
            font-size: 32px;
            font-weight: 700;
            position: relative;
            display: inline-block;
        }

        h2::after {
            content: '';
            position: absolute;
            bottom: -12px;
            left: 0;
            width: 60px;
            height: 4px;
            background: linear-gradient(to right, #3498db, #2ecc71);
            border-radius: 2px;
        }

        .success {
            background: #d4edda;
            color: #155724;
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 25px;
            border-left: 5px solid #28a745;
            display: flex;
            align-items: center;
            animation: slideIn 0.5s ease-out;
        }

        .success::before {
            content: '✓';
            margin-right: 10px;
            font-weight: bold;
            font-size: 18px;
        }

        @keyframes slideIn {
            from { transform: translateX(-20px); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }

        .btn-add {
            background: linear-gradient(to right, #3498db, #2980b9);
            color: white;
            padding: 14px 28px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(52, 152, 219, 0.2);
            white-space: nowrap;
        }

        .btn-add:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(52, 152, 219, 0.3);
            background: linear-gradient(to right, #2980b9, #3498db);
        }

        .content-wrapper {
            flex: 1;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .stats {
            display: flex;
            gap: 20px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }

        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            flex: 1;
            min-width: 200px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            border-left: 5px solid #3498db;
        }

        .stat-card .number {
            font-size: 36px;
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 5px;
        }

        .stat-card .label {
            font-size: 14px;
            color: #7f8c8d;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .table-section {
            flex: 1;
            display: flex;
            flex-direction: column;
            min-height: 0;
        }

        .table-container {
            flex: 1;
            overflow: auto;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            border: 1px solid #e0e0e0;
            min-height: 400px;
            max-height: calc(100vh - 300px);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 800px;
        }

        thead {
            position: sticky;
            top: 0;
            z-index: 10;
            background: linear-gradient(to right, #2c3e50, #34495e);
        }

        thead th {
            color: white;
            padding: 20px;
            text-align: left;
            font-weight: 600;
            font-size: 16px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        thead th:first-child {
            border-radius: 15px 0 0 0;
        }

        thead th:last-child {
            border-radius: 0 15px 0 0;
        }

        tbody tr {
            border-bottom: 1px solid #f1f1f1;
            transition: all 0.3s ease;
        }

        tbody tr:hover {
            background: #f8f9fa;
            transform: scale(1.002);
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.05);
        }

        tbody td {
            padding: 20px;
            color: #555;
            font-size: 15px;
        }

        tbody td:first-child {
            font-weight: 600;
            color: #2c3e50;
        }

        .actions {
            display: flex;
            gap: 12px;
            flex-wrap: nowrap;
        }

        .btn-edit, .btn-delete {
            padding: 10px 18px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s ease;
            white-space: nowrap;
        }

        .btn-edit {
            background: #f8f9fa;
            color: #3498db;
            border: 1px solid #e0e0e0;
        }

        .btn-edit:hover {
            background: #3498db;
            color: white;
            border-color: #3498db;
        }

        .btn-delete {
            background: #fff5f5;
            color: #e74c3c;
            border: 1px solid #ffcccc;
            cursor: pointer;
            font-family: inherit;
        }

        .btn-delete:hover {
            background: #e74c3c;
            color: white;
            border-color: #e74c3c;
        }

        .empty-state {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 60px 20px;
            color: #7f8c8d;
            height: 100%;
            min-height: 400px;
        }

        .empty-state i {
            font-size: 60px;
            margin-bottom: 20px;
            color: #bdc3c7;
        }

        .empty-state h3 {
            font-size: 22px;
            margin-bottom: 10px;
            color: #2c3e50;
        }

        .empty-state p {
            font-size: 16px;
            margin-bottom: 25px;
            text-align: center;
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .card {
                padding: 25px 30px;
            }
            
            .table-container {
                max-height: calc(100vh - 250px);
            }
        }

        @media (max-width: 768px) {
            .card {
                padding: 20px;
                border-radius: 0;
            }
            
            .header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }
            
            h2 {
                font-size: 26px;
            }
            
            .btn-add {
                width: 100%;
                justify-content: center;
            }
            
            thead th, tbody td {
                padding: 15px 12px;
            }
            
            .actions {
                flex-direction: column;
                gap: 8px;
            }
            
            .btn-edit, .btn-delete {
                width: 100%;
                justify-content: center;
            }
            
            .table-container {
                max-height: calc(100vh - 200px);
            }
            
            .stats {
                flex-direction: column;
            }
            
            .stat-card {
                min-width: 100%;
            }
        }

        @media (max-width: 480px) {
            .card {
                padding: 15px;
            }
            
            h2 {
                font-size: 22px;
            }
            
            .table-container {
                border-radius: 10px;
            }
        }

        /* Animation pour les lignes du tableau */
        @keyframes rowAppear {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        tbody tr {
            animation: rowAppear 0.5s ease-out;
            animation-fill-mode: both;
        }

        tbody tr:nth-child(1) { animation-delay: 0.1s; }
        tbody tr:nth-child(2) { animation-delay: 0.2s; }
        tbody tr:nth-child(3) { animation-delay: 0.3s; }
        tbody tr:nth-child(4) { animation-delay: 0.4s; }
        tbody tr:nth-child(5) { animation-delay: 0.5s; }

        /* Scrollbar styling */
        .table-container::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        .table-container::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        .table-container::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 10px;
        }

        .table-container::-webkit-scrollbar-thumb:hover {
            background: #a8a8a8;
        }

        /* Pour Firefox */
        .table-container {
            scrollbar-width: thin;
            scrollbar-color: #c1c1c1 #f1f1f1;
        }

        /* Ajustement pour les très grands écrans */
        @media (min-width: 1600px) {
            .container {
                max-width: 95%;
                margin: 0 auto;
            }
            
            .card {
                border-radius: 20px;
                margin: 20px auto;
                max-width: 1600px;
                width: 95%;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="card">
        <div class="header">
            <h2><i class="fas fa-user-graduate"></i> Liste des Étudiants</h2>
            <a href="{{ route('students.create') }}" class="btn-add">
                <i class="fas fa-plus-circle"></i> Ajouter un étudiant
            </a>
             <form method="POST" action="{{ route('logout') }}">
              @csrf
             <button type="submit">Se déconnecter</button>
             </form>
        </div>

        @if(session('success'))
            <div class="success">
                {{ session('success') }}
            </div>
        @endif

        <div class="content-wrapper">
            <div class="stats">
                <div class="stat-card">
                    <div class="number">{{ $students->count() }}</div>
                    <div class="label">Étudiants inscrits</div>
                </div>
                <div class="stat-card">
                    <div class="number">{{ $students->count() }}</div>
                    <div class="label">Total étudiants</div>
                </div>
            </div>

            <div class="table-section">
                <div class="table-container">
                    @if($students->count() > 0)
                        <table>
                            <thead>
                                <tr>
                                    <th><i class="fas fa-user"></i> Nom complet</th>
                                    <th><i class="fas fa-envelope"></i> Adresse email</th>
                                    <th><i class="fas fa-cogs"></i> Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                            @foreach($students as $student)
                                <tr>
                                    <td>
                                        <div style="display: flex; align-items: center; gap: 12px;">
                                            <div style="width: 40px; height: 40px; background: linear-gradient(to right, #3498db, #2ecc71); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold;">
                                                {{ strtoupper(substr($student->name, 0, 1)) }}
                                            </div>
                                            {{ $student->name }}
                                        </div>
                                    </td>
                                    <td>{{ $student->email }}</td>
                                    <td>
                                        <div class="actions">
                                            <a href="{{ route('students.edit', $student) }}" class="btn-edit">
                                                <i class="fas fa-edit"></i> Modifier
                                            </a>

                                            <form action="{{ route('students.destroy', $student) }}" method="POST" style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                        class="btn-delete"
                                                        onclick="return confirmDelete(event)">
                                                    <i class="fas fa-trash-alt"></i> Supprimer
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    @else
                        <div class="empty-state">
                            <i class="fas fa-user-graduate"></i>
                            <h3>Aucun étudiant inscrit</h3>
                            <p>Commencez par ajouter votre premier étudiant</p>
                            <a href="{{ route('students.create') }}" class="btn-add" style="display: inline-flex; margin-top: 20px;">
                                <i class="fas fa-plus-circle"></i> Ajouter le premier étudiant
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Fonction de confirmation de suppression
    function confirmDelete(event) {
        event.preventDefault();
        const form = event.target.closest('form');
        
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: 'Êtes-vous sûr ?',
                text: "Cette action supprimera définitivement l'étudiant !",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#e74c3c',
                cancelButtonColor: '#3498db',
                confirmButtonText: 'Oui, supprimer',
                cancelButtonText: 'Annuler',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        } else {
            if (confirm("Supprimer définitivement cet étudiant ?")) {
                form.submit();
            }
        }
        
        return false;
    }

    // Ajustement de la hauteur du tableau
    function adjustTableHeight() {
        const tableContainer = document.querySelector('.table-container');
        const header = document.querySelector('.header');
        const stats = document.querySelector('.stats');
        const successMsg = document.querySelector('.success');
        
        if (tableContainer) {
            const windowHeight = window.innerHeight;
            const headerHeight = header ? header.offsetHeight : 0;
            const statsHeight = stats ? stats.offsetHeight : 0;
            const successHeight = successMsg ? successMsg.offsetHeight : 0;
            const padding = 100;
            
            const maxHeight = windowHeight - headerHeight - statsHeight - successHeight - padding;
            
            if (maxHeight > 400) {
                tableContainer.style.maxHeight = maxHeight + 'px';
            }
        }
    }

    // Ajuster la hauteur au chargement et au redimensionnement
    window.addEventListener('load', adjustTableHeight);
    window.addEventListener('resize', adjustTableHeight);

    // Animation au survol des lignes
    document.addEventListener('DOMContentLoaded', function() {
        const rows = document.querySelectorAll('tbody tr');
        
        rows.forEach(row => {
            row.addEventListener('mouseenter', function() {
                this.style.zIndex = '1';
            });
            
            row.addEventListener('mouseleave', function() {
                this.style.zIndex = '0';
            });
        });
    });
</script>

<!-- Optionnel: SweetAlert pour de belles alertes -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</body>
</html>