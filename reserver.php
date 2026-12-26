<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
require_once "connexion.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_vol    = (int)($_POST['id_vol'] ?? 0);
    $nom       = trim($_POST['nom'] ?? '');
    $prenom    = trim($_POST['prenom'] ?? '');
    $email     = trim($_POST['email'] ?? '');
    $telephone = trim($_POST['telephone'] ?? '');

    if ($id_vol <= 0 || $nom === '' || $prenom === '') {
        die("Veuillez remplir les champs obligatoires (vol, nom, prénom).");
    }

    // 1. Vérifier que le vol existe et qu'il reste des places
    $req_vol = mysqli_query($conn, "SELECT places_disponibles FROM vols WHERE id_vol = $id_vol");
    $vol = mysqli_fetch_assoc($req_vol);

    if (!$vol) {
        die("Vol introuvable.");
    }
    if ((int)$vol['places_disponibles'] <= 0) {
        die("Désolé, il n'y a plus de places disponibles sur ce vol.");
    }

    $nom_esc  = mysqli_real_escape_string($conn, $nom);
    $pren_esc = mysqli_real_escape_string($conn, $prenom);
    $mail_esc = mysqli_real_escape_string($conn, $email);
    $tel_esc  = mysqli_real_escape_string($conn, $telephone);

    // 2. Chercher le passager existant ou l'ajouter dans la table passagers
    $rech_passager = mysqli_query(
        $conn,
        "SELECT id_passager FROM passagers WHERE nom = '$nom_esc' AND prenom = '$pren_esc' LIMIT 1"
    );

    if ($rech_passager && mysqli_num_rows($rech_passager) > 0) {
        $p = mysqli_fetch_assoc($rech_passager);
        $id_passager = (int)$p['id_passager'];
    } else {
        $insert_passager = mysqli_query(
            $conn,
            "INSERT INTO passagers (nom, prenom, email, telephone)
             VALUES ('$nom_esc', '$pren_esc', '$mail_esc', '$tel_esc')"
        );
        if (!$insert_passager) {
            die("Erreur lors de l'ajout du passager : " . mysqli_error($conn));
        }
        $id_passager = (int)mysqli_insert_id($conn);
    }

    // 3. Insérer la réservation dans la table reservations
    $insert_resa = mysqli_query(
        $conn,
        "INSERT INTO reservations (id_vol, id_passager, date_reservation, statut)
         VALUES ($id_vol, $id_passager, NOW(), 'Confirmée')"
    );

    if (!$insert_resa) {
        die("Erreur lors de l'enregistrement de la réservation : " . mysqli_error($conn));
    }

    // 4. Diminuer le nombre de places disponibles de 1
    mysqli_query(
        $conn,
        "UPDATE vols SET places_disponibles = places_disponibles - 1 WHERE id_vol = $id_vol"
    );

    // Redirection vers l'onglet Mes Réservations avec confirmation
    header("Location: index.php?tab=reservations&resa=ok");
    exit;
}

header("Location: index.php");
exit;
?>