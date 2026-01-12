<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body>
<?php
require_once 'connexion.php';
?>

<?php 
if($_SERVER["REQUEST_METHOD"] == "POST"){
    $email = $_POST['email'];
    $password = $_POST['password'];
    echo $email. ' - '.$password;
    if($email != "" && $password != ""){
        $req = $connexion->query("SELECT * FROM utilisateurs WHERE adresse_mail = '$email' AND mot_de_passe = '$password'");
        $rep = $req->fetch();
        if($rep){
            echo "Connexion réussi";
        }
    else{
        $error_msg = "Email ou mdp incorrect";
    }
    }
}
?>
    <form method="POST" action="">
        <label for="email">Email</label>
        <input type="email" placeholder="Entrez votre e-mail..." id="email" name="email" required/>
            <label for="password">Mot de passe</label>
        <input type="password" placeholder="Entrez votre mot de passe..." id="password" name="password" required/>
        <input type="submit" value="Se connecter" name="ok">
    </form>
</body>
</html>

