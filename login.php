<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> page de connection </title>
    <link rel="stylesheet" href="./css/stylelogin.css">
    <link rel="stylesheet" href="fontawesome-free-5.15.4-web/css/all.min.css">
</head>
<body>
    <form id="container" method="post">
        <i class="fa fa-key"> </i>
        <h1 id="titre">LOGIN</h1>
            <input type="text" id="nom" name="mail" placeholder="email" required>
            <input type="password" id="nom" name="pass" placeholder="password" required>
        <div id="remember">
            <div>
                <input type="checkbox" name="remember" id="remember" >
                <label for="remember"> Remember Me</label>

            </div>
            <a href=""> Forgot password? </a> 
        </div>
        <input type="submit" value="Log In" name="submite">

        <div>
             <p id="fin">Don't have an account? <a href="./registration.php">Register Here! </a></p>
            <?php
              if(isset($_POST['submite']))
              {
 
                 $mail=$_POST['mail'];
               
                 $pass=$_POST['pass'];
                 
                  try{
                      $bd= new PDO ('mysql:host=localhost;dbname=pak','root','');
                  }
                  catch(Exception $e)
                  {
                      die('Erreur: '.$e->getMessage());
                  }
                  // Look up the user by email, then check the password against its stored hash.
                  $reponse =$bd->prepare('SELECT ID, MOT_DE_PASSE FROM UTILISATEUR WHERE EMAIL=:a');
                  $reponse->execute(array('a'=>$mail));
                  $user=$reponse->fetch();
                  $ok=false;
                  if($user)
                  {
                      $stored=$user['MOT_DE_PASSE'];
                      if(password_verify($pass, $stored))
                      {
                          $ok=true;
                      }
                      elseif(hash_equals($stored, $pass))
                      {
                          // Older account saved before hashing: accept once, then store a hash instead.
                          $ok=true;
                          $maj=$bd->prepare('UPDATE UTILISATEUR SET MOT_DE_PASSE=:h WHERE ID=:id');
                          $maj->execute(array('h'=>password_hash($pass, PASSWORD_DEFAULT), 'id'=>$user['ID']));
                      }
                  }
                  if(!$ok)
                  {
                        echo "Vous n'etes pas authoris&eacute a vous connecter";
                  }
                  else
                  {
                        header('Location: http:index.html');
                  }
                         }
              
            ?>
                
                
             
             
        </div>
    </form>
</body>
</html>