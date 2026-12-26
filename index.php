<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
require_once "connexion.php";

$tables_autorisees = ['vols', 'clients', 'passagers', 'reservations', 'comptes'];
$onglet = isset($_GET['tab']) && in_array($_GET['tab'], $tables_autorisees) ? $_GET['tab'] : 'vols';

$depart  = trim($_GET['depart'] ?? '');
$arrivee = trim($_GET['arrivee'] ?? '');
$date    = trim($_GET['date'] ?? '');

if ($onglet === 'vols') {
    $conditions = [];
    if ($depart !== '') {
        $d = mysqli_real_escape_string($conn, $depart);
        $conditions[] = "ville_depart LIKE '%$d%'";
    }
    if ($arrivee !== '') {
        $a = mysqli_real_escape_string($conn, $arrivee);
        $conditions[] = "ville_arrivee LIKE '%$a%'";
    }
    if ($date !== '') {
        $dt = mysqli_real_escape_string($conn, $date);
        $conditions[] = "DATE(date_depart) = '$dt'";
    }
    $sql = "SELECT * FROM vols";
    if (!empty($conditions)) {
        $sql .= " WHERE " . implode(" AND ", $conditions);
    }
} else {
    $sql = "SELECT * FROM `$onglet`";
}
$resultat = mysqli_query($conn, $sql);
$vols_select = mysqli_query($conn, "SELECT * FROM vols");
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Air Algérie - Réservation de Vols</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #dbeafe 0%, #f1f5f9 100%);
            color: #1e293b;
            min-height: 100vh;
            padding: 28px 16px;
        }
        .container { max-width: 1180px; margin: 0 auto; }

        .hero {
            background: linear-gradient(135deg, #1d4ed8 0%, #0284c7 100%);
            color: #fff;
            padding: 28px 32px;
            border-radius: 16px 16px 0 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }
        .hero h1 { font-size: 1.7rem; font-weight: 700; }
        .hero p { font-size: 0.95rem; opacity: 0.9; margin-top: 4px; }
        .badge-bdd {
            background: rgba(255, 255, 255, 0.2);
            padding: 8px 16px;
            border-radius: 999px;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .nav-tabs {
            background: #ffffff;
            padding: 12px 24px;
            border-radius: 0 0 16px 16px;
            box-shadow: 0 8px 20px rgba(15, 23, 42, 0.06);
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 24px;
        }
        .nav-tabs a {
            text-decoration: none;
            color: #334155;
            font-weight: 600;
            font-size: 0.92rem;
            padding: 9px 16px;
            border-radius: 10px;
            transition: 0.2s;
        }
        .nav-tabs a:hover { background: #f1f5f9; }
        .nav-tabs a.active { background: #2563eb; color: #ffffff; }

        .alert-ok {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #86efac;
            padding: 14px 18px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-weight: 600;
        }

        .main-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 24px;
            align-items: start;
        }
        @media (max-width: 900px) { .main-grid { grid-template-columns: 1fr; } }

        .card {
            background: #ffffff;
            border-radius: 16px;
            padding: 22px 24px;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.06);
            margin-bottom: 22px;
        }
        .card h2 {
            font-size: 1.15rem;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 16px;
        }

        .filter-form {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr auto;
            gap: 10px;
        }
        @media (max-width: 700px) { .filter-form { grid-template-columns: 1fr; } }

        input, select {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            font-size: 0.92rem;
            color: #1e293b;
            background: #f8fafc;
        }
        input:focus, select:focus {
            outline: none;
            border-color: #2563eb;
            background: #ffffff;
        }

        .btn {
            background: #2563eb;
            color: #ffffff;
            border: none;
            padding: 10px 16px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 0.92rem;
            cursor: pointer;
            transition: 0.2s;
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }
        .btn:hover { background: #1d4ed8; }
        .btn-sm { padding: 6px 12px; font-size: 0.84rem; }
        .btn-full { width: 100%; padding: 12px; margin-top: 8px; font-size: 0.96rem; }

        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; text-align: left; }
        th {
            background: #f1f5f9;
            color: #475569;
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            padding: 12px;
            border-bottom: 2px solid #e2e8f0;
        }
        td {
            padding: 12px;
            border-bottom: 1px solid #f1f5f9;
            font-size: 0.9rem;
        }
        tr:hover td { background: #f8fafc; }

        .form-group { margin-bottom: 14px; }
        .form-group label {
            display: block;
            font-size: 0.86rem;
            font-weight: 600;
            color: #334155;
            margin-bottom: 6px;
        }
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="hero">
        <div>
            <h1>✈️ Air Algérie - Réservation de Vols</h1>
            <p>Système de Gestion des Réservations (localhost / MySQL)</p>
        </div>
        <div class="badge-bdd">BDD : reservation_avion</div>
    </div>

    <nav class="nav-tabs">
        <a href="?tab=vols" class="<?= $onglet === 'vols' ? 'active' : '' ?>">✈️ Vols Disponibles</a>
        <a href="?tab=clients" class="<?= $onglet === 'clients' ? 'active' : '' ?>">👥 Clients</a>
        <a href="?tab=passagers" class="<?= $onglet === 'passagers' ? 'active' : '' ?>">🧳 Passagers</a>
        <a href="?tab=reservations" class="<?= $onglet === 'reservations' ? 'active' : '' ?>">🎫 Mes Réservations</a>
        <a href="?tab=comptes" class="<?= $onglet === 'comptes' ? 'active' : '' ?>">🔐 Comptes</a>
    </nav>

    <?php if (isset($_GET['resa']) && $_GET['resa'] === 'ok') : ?>
        <div class="alert-ok">✅ Réservation confirmée avec succès ! Le passager et la réservation ont été ajoutés dans MySQL.</div>
    <?php endif; ?>

    <div class="main-grid">
        <div>
            <?php if ($onglet === 'vols') : ?>
            <div class="card">
                <h2>Recherche &amp; Filtres</h2>
                <form method="GET" class="filter-form">
                    <input type="hidden" name="tab" value="vols">
                    <input type="text" name="depart" placeholder="🛫 Départ (ex: Alger)" value="<?= htmlspecialchars($depart) ?>">
                    <input type="text" name="arrivee" placeholder="🛬 Arrivée (ex: Paris)" value="<?= htmlspecialchars($arrivee) ?>">
                    <input type="date" name="date" value="<?= htmlspecialchars($date) ?>">
                    <button type="submit" class="btn">🔍 Rechercher</button>
                </form>
            </div>
            <?php endif; ?>

            <div class="card">
                <h2>Table : <?= htmlspecialchars(ucfirst($onglet)) ?></h2>
                <div class="table-wrap">
                    <?php if ($resultat && mysqli_num_rows($resultat) > 0) : ?>
                        <?php $champs = mysqli_fetch_fields($resultat); ?>
                        <table>
                            <thead>
                                <tr>
                                    <?php foreach ($champs as $champ) : ?>
                                        <th><?= htmlspecialchars($champ->name) ?></th>
                                    <?php endforeach; ?>
                                    <?php if ($onglet === 'vols') : ?>
                                        <th>Action</th>
                                    <?php endif; ?>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($ligne = mysqli_fetch_assoc($resultat)) : ?>
                                    <tr>
                                        <?php foreach ($ligne as $valeur) : ?>
                                            <td><?= htmlspecialchars((string)$valeur) ?></td>
                                        <?php endforeach; ?>
                                        <?php if ($onglet === 'vols') : ?>
                                            <td>
                                                <a href="?tab=vols&vol_id=<?= urlencode($ligne['id_vol'] ?? '') ?>" class="btn btn-sm">Réserver</a>
                                            </td>
                                        <?php endif; ?>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    <?php else : ?>
                        <p style="color:#64748b; padding:12px 0;">Aucun enregistrement trouvé.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="card">
            <h2>📝 Nouvelle Réservation</h2>
            <form method="POST" action="reserver.php">
                <div class="form-group">
                    <label>Sélectionner un vol</label>
                    <select name="id_vol" required>
                        <?php if ($vols_select) : ?>
                            <?php while ($v = mysqli_fetch_assoc($vols_select)) : ?>
                                <?php $selected = (isset($_GET['vol_id']) && $_GET['vol_id'] == $v['id_vol']) ? 'selected' : ''; ?>
                                <option value="<?= htmlspecialchars($v['id_vol']) ?>" <?= $selected ?>>
                                    <?= htmlspecialchars($v['numero_vol'] . " - " . $v['ville_depart'] . " → " . $v['ville_arrivee']) ?>
                                </option>
                            <?php endwhile; ?>
                        <?php endif; ?>
                    </select>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Nom du passager</label>
                        <input type="text" name="nom" placeholder="Ex: Moussaoui" required>
                    </div>
                    <div class="form-group">
                        <label>Prénom</label>
                        <input type="text" name="prenom" placeholder="Ex: Kenza" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" placeholder="Ex: kenza@email.com">
                </div>

                <div class="form-group">
                    <label>Téléphone</label>
                    <input type="text" name="telephone" placeholder="Ex: 0550123456">
                </div>

                <button type="submit" class="btn btn-full">Confirmer la réservation ✨</button>
            </form>
        </div>
    </div>
</div>
</body>
</html>