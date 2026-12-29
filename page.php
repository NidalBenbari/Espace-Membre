<?php
require_once 'pdo.php';
session_start();

if (isset($_POST['modify'])) {

    $id = $_SESSION['user_id'];
    $email = $_POST['email'];
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];

    $update = $pdo->prepare("UPDATE users SET email = ?, nom = ?, prenom = ? WHERE id = ?");

    $update->execute([$email, $nom, $prenom, $id]);
}
if (isset($_POST['delete'])) {

    $id = $_SESSION['user_id'];

    $delete = $pdo->prepare("DELETE FROM users WHERE id = ?");

    $delete->execute([$id]);

    session_destroy();

    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon espace membre</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 25px;
            color: white;
            background: #141414;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1440 900'%3E%3Crect width='1440' height='900' fill='%23757575'/%3E%3Cpath d='M0 340 L120 240 260 310 420 200 580 290 760 210 930 300 1100 220 1280 290 1440 210 V900 H0Z' fill='%23595959'/%3E%3Cpath d='M0 450 L180 350 360 420 540 330 720 410 910 320 1100 430 1440 350 V900 H0Z' fill='%23333333'/%3E%3Cpath d='M0 690 L220 610 440 670 660 590 880 660 1100 600 1440 530 V900 H0Z' fill='%23141414'/%3E%3C/svg%3E");
            background-size: cover;
            background-position: center;
        }

        .dashboard {
            width: 100%;
            max-width: 1000px;
            min-height: 570px;
            display: flex;
            overflow: hidden;
            border-radius: 16px;
            border: 1px solid #ffffff38;
            background: linear-gradient(
                105deg,
                #ffffff20,
                #050505ed 65%
            );
            backdrop-filter: blur(22px);
            box-shadow: 0 30px 60px #0008;
        }

        .sidebar {
            width: 240px;
            padding: 35px 25px;
            border-right: 1px solid #ffffff20;
            background: #ffffff08;
            display: flex;
            flex-direction: column;
        }

        .logo {
            font-size: 21px;
            font-weight: bold;
            margin-bottom: 45px;
        }

        .sidebar a {
            color: #ccc;
            text-decoration: none;
            padding: 14px;
            margin-bottom: 10px;
            border-radius: 12px;
            font-size: 14px;
        }

        .sidebar a:hover,
        .sidebar .active {
            background: #ffffff20;
            color: white;
        }

        .sidebar .logout {
            margin-top: auto;
            color: #fca5a5;
        }

        main {
            flex: 1;
            padding: 40px;
        }

        .header h1 {
            font-size: 28px;
            margin-bottom: 8px;
        }

        .header p {
            color: #aaa;
            font-size: 13px;
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 18px;
            margin: 30px 0;
        }

        .avatar {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            background: linear-gradient(135deg, #777, #222);
            border: 1px solid #ffffff40;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 25px;
            font-weight: bold;
        }

        .profile h2 {
            font-size: 20px;
            margin-bottom: 6px;
        }

        .profile p {
            color: #aaa;
            font-size: 13px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .input-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        label {
            font-size: 13px;
            color: #ddd;
        }

        input, select {
            width: 100%;
            padding: 14px 18px;
            border-radius: 999px;
            border: 1px solid #ffffff30;
            background: #ffffff15;
            color: white;
            outline: none;
            font-size: 13px;
        }

        input:focus, select:focus {
            border-color: #aaa;
            background: #ffffff20;
        }

        select option {
            background: #222;
            color: white;
        }

        .connection {
            margin-top: 25px;
            padding: 15px;
            border: 1px solid #ffffff15;
            border-radius: 12px;
            background: #ffffff08;
            color: #bbb;
            font-size: 12px;
        }

        .online {
            color: #86efac;
            margin-right: 8px;
        }

        .buttons {
            display: flex;
            gap: 15px;
            margin-top: 25px;
        }

        button {
            padding: 14px 22px;
            border-radius: 999px;
            cursor: pointer;
            font-weight: bold;
            font-size: 13px;
            transition: 0.2s;
        }

        .modify {
            background: #050505;
            color: white;
            border: 1px solid #ffffff30;
            flex: 1;
        }

        .modify:hover {
            background: #333;
        }

        .delete {
            background: #ef444415;
            color: #fca5a5;
            border: 1px solid #ef444450;
            flex: 1;
        }

        .delete:hover {
            background: #ef444435;
        }

        @media (max-width: 700px) {
            .dashboard {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                border-right: none;
                border-bottom: 1px solid #ffffff20;
                padding: 20px;
            }

            .logo {
                margin-bottom: 15px;
            }

            main {
                padding: 25px;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .buttons {
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

    <div class="dashboard">

        <aside class="sidebar">

            <div class="logo">Espace Membre.</div>

            <a href="#" class="active">Mon profil</a>
            <a href="#">Ma formation</a>
            <a href="#">Historique</a>
            <a href="#">Paramètres</a>

            <a href="logout.php" class="logout">
                Déconnexion
            </a>

        </aside>

        <main>

            <div class="header">
                <h1>Mon profil</h1>
                <p>Gérez vos informations personnelles.</p>
            </div>

            <div class="profile">
                <div class="avatar">PF</div>

                <div>
                 <?php
$id = $_SESSION['user_id'];

$stmt = $pdo->prepare("SELECT users.*, formation.nom AS nom_formation , connexion.date_creation AS ladate 
FROM users
INNER JOIN formation
ON users.id_formation = formation.id
INNER JOIN connexion
ON users.id = connexion.id_member
WHERE users.id = ?");


$stmt->execute([$id]);

$name = $stmt->fetch();

$nom = htmlspecialchars($name['nom']);
$pr = htmlspecialchars($name['prenom']);
$email = htmlspecialchars($name['email']);
$formation = htmlspecialchars($name['nom_formation']);
$date = htmlspecialchars($name['ladate']);
echo "<h2>$nom $pr</h2>";
echo "<p>$formation</p>";

echo "
<form method='POST'>
    <div class='form-grid'>

        <div class='input-group'>
            <label>Nom</label>
            <input type='text' name='nom' value='$nom'>
        </div>

        <div class='input-group'>
            <label>Prénom</label>
            <input type='text' name='prenom' value='$pr'>
        </div>

        <div class='input-group'>
            <label>Adresse e-mail</label>
            <input type='email' name='email' value='$email'>
        </div>
        <div>
        <select name='id_formation'>
                            <option value='1'>Développement web</option>
                            <option value='2'>Design graphique</option>
                            <option value='3'>Data</option>
                            <option value='4'>Cybersécurité</option>
                        </select>
                    </div>  
                    <div class='connection'>
                    <span class='online'>●</span>
                    connexion : $date
                </div>
";
?>

                </div>
                <div class="buttons">
                   <button name="modify" type="submit" class="modify">
                    Modifier mon profil
                    </button>
                   </from>
                   <from>
                    <button name="delete" type="submit" class="delete"
        onclick="return confirm('Voulez-vous supprimer votre compte ?')">
        Supprimer mon compte
    </button>       
                </div>

            </form>

        </main>

    </div>

</body>
</html>
