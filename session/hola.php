<?php
    session_start();
         if (!isset($_SESSION['usuario'])){
            header("Location: index.php");
            exit();
         }
        ?>

            <h1>Bienvenido, al area 51 <?php echo htmlspecialchars($_SESSION['usuario']); ?>
            <?php echo htmlspecialchars($_SESSION['logado']); ?> </h1>