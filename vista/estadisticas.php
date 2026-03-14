<?php
// ID de video de YouTube
$videoID = "lcfArA0vDc0"; 

// Permitir cambiar el ID desde la URL
if (isset($_GET['video'])) {
    $videoID = htmlspecialchars($_GET['video']);
}
?>


<!DOCTYPE html>
<html lang="es">

               
<head>
  
    <meta charset="UTF-8">
    <title>Estadisticas - Interactivo</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #ffffffff;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .ventana {
            background: #fff;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 0 25px rgba(0,0,0,0.3);
            text-align: center;
            width: 100%;
            max-width: 1600px;
        }
        h2 {
            margin-bottom: 20px;
            font-size: 38px;
        }
        iframe {
            width: 100%;
            height: 900px;
            border-radius: 10px;
        }
    </style>
</head>

<body>
    <div class="ventana">
      
        <iframe width="1000" height="750" src="https://lookerstudio.google.com/embed/reporting/05cf8e0f-f8af-4796-a92e-bba0201b542f/page/p_k59bzh9kxd" frameborder="0" style="border:0" allowfullscreen sandbox="allow-storage-access-by-user-activation allow-scripts allow-same-origin allow-popups allow-popups-to-escape-sandbox"></iframe>
        </div>

</body>
  <center>
    <li class="nav-item">
        <a href="index.php" class="nav-link">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-house-check" viewBox="0 0 16 16">
                <path d="M7.293 1.5a1 1 0 0 1 1.414 0L11 3.793V2.5a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v3.293l2.354 2.353a.5.5 0 0 1-.708.708L8 2.207l-5 5V13.5a.5.5 0 0 0 .5.5h4a.5.5 0 0 1 0 1h-4A1.5 1.5 0 0 1 2 13.5V8.207l-.646.647a.5.5 0 1 1-.708-.708z"/>
                <path d="M12.5 16a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7m1.679-4.493-1.335 2.226a.75.75 0 0 1-1.174.144l-.774-.773a.5.5 0 0 1 .708-.707l.547.547 1.17-1.951a.5.5 0 1 1 .858.514"/>
            </svg>
            <p>Inicio</p>
        </a>
    </li>
</center>

</html>

