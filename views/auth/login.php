<?php // Config déjà chargé dans index.php ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Infirmerie Scolaire</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Poppins', sans-serif;
        }
        .login-page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 50%, #90caf9 100%);
        }
        .login-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 12px 35px rgba(0,0,0,0.15);
            overflow: hidden;
            max-width: 400px;
            width: 95%;
        }
        .login-header {
            background: linear-gradient(135deg, #42a5f5 0%, #1e88e5 100%);
            padding: 22px 18px;
            text-align: center;
            color: white;
        }
        .login-logo {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid white;
            box-shadow: 0 2px 8px rgba(0,0,0,0.2);
            margin-bottom: 10px;
        }
        .login-body {
            padding: 25px 20px;
        }
        .form-control {
            border-radius: 7px;
            padding: 10px 12px 10px 40px;
            border: 2px solid #e0e0e0;
            transition: all 0.3s;
            height: 45px;
            font-size: 14px;
        }
        .form-control:focus {
            border-color: #1e88e5;
            box-shadow: 0 0 0 3px rgba(30, 136, 229, 0.1);
        }
        .input-icon {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #1e88e5;
            z-index: 10;
            font-size: 14px;
        }
        .form-group {
            position: relative;
            margin-bottom: 15px;
        }
        .btn-login {
            background: linear-gradient(135deg, #42a5f5 0%, #1e88e5 100%);
            border: none;
            border-radius: 7px;
            padding: 12px;
            font-weight: 600;
            color: white;
            transition: all 0.3s;
            width: 100%;
            font-size: 14px;
        }
        .btn-login:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(30, 136, 229, 0.4);
        }
        .login-header h3 {
            font-size: 18px;
            margin-bottom: 5px;
        }
        .login-header p {
            font-size: 12px;
            margin: 0;
        }
    </style>
</head>
<body class="login-page">
    <div class="login-card">
        <div class="login-header">
            <?php if (defined('LOGO_FULL_PATH') && file_exists(LOGO_FULL_PATH)): ?>
                <img src="<?php echo BASE_URL . LOGO_PATH; ?>" alt="Logo École" class="login-logo">
            <?php else: ?>
                <i class="fas fa-hospital-user" style="font-size: 45px; margin-bottom: 10px;"></i>
            <?php endif; ?>
            <h3 class="mb-1">Infirmerie Scolaire</h3>
            <p class="mb-0 opacity-75">Connectez-vous</p>
        </div>
        <div class="login-body">
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    <?php echo $error; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <i class="fas fa-user input-icon"></i>
                    <input type="text" class="form-control" name="nom" placeholder="Nom d'utilisateur" required>
                </div>
                <div class="form-group">
                    <i class="fas fa-lock input-icon"></i>
                    <input type="password" class="form-control" name="mot_de_passe" placeholder="Mot de passe" required>
                </div>
                <button type="submit" class="btn btn-login">
                    <i class="fas fa-sign-in-alt me-2"></i> Se connecter
                </button>
            </form>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
