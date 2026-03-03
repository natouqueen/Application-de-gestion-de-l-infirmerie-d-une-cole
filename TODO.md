# Projet: Application de Gestion de l'Infirmerie Scolaire

## Structure MVC - Terminé

### 1. Configuration (config/) ✅
- [x] config/db.php - Connexion à la base de données

### 2. Modèles (models/) ✅
- [x] InfirmiereModel.php
- [x] EtudiantModel.php
- [x] ConsultationModel.php
- [x] MedicamentModel.php

### 3. Contrôleurs (controllers/) ✅
- [x] AuthController.php
- [x] DashboardController.php
- [x] EtudiantController.php
- [x] ConsultationController.php
- [x] MedicamentController.php
- [x] RapportController.php

### 4. Vues (views/) ✅
- [x] layout/header.php
- [x] layout/footer.php
- [x] auth/login.php (avec logo)
- [x] dashboard/index.php
- [x] etudiants/index.php, ajouter.php, modifier.php
- [x] consultations/index.php, ajouter.php, modifier.php, historique.php
- [x] medicaments/index.php, ajouter.php, modifier.php, reapprovisionner.php
- [x] rapports/index.php

### 5. Ressources (assets/) ✅
- [x] css/style.css
- [x] js/main.js

### 6. Fichier principal ✅
- [x] index.php

### Fonctionnalités implémentées ✅
- [x] Connexion avec logo école
- [x] Dashboard avec statistiques
- [x] Gestion étudiants (CRUD)
- [x] Consultations avec sélection médicaments (diminue le stock automatiquement)
- [x] Gestion médicaments avec dashboard stock
- [x] Rapports/Statistiques
- [x] Réapprovisionnement du stock

## Chemins corrigés
- [x] Logo: logo.jpeg (racine)
- [x] CSS: ../assets/css/style.css (depuis views/)
- [x] JS: ../assets/js/main.js (depuis views/)
- [x] Base de données: infirmerie_scolaire
