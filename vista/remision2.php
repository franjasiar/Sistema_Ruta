<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Formulario de Remisión</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f0f8ff;
      padding: 20px;
    }
    h2 {
      color: #003366;
      text-align: center;
    }
    form {
      background-color: #ffffff;
      border: 2px solid #007acc;
      border-radius: 8px;
      padding: 25px;
      max-width: 500px;
      margin: auto;
      box-shadow: 0 0 10px rgba(0, 102, 204, 0.2);
    }
    label {
      display: block;
      margin-top: 15px;
      color: #003366;
      font-weight: bold;
    }
    input[type="text"], input[type="date"], input[type="number"], input[type="file"], select, textarea {
      width: 100%;
      padding: 8px;
      margin-top: 5px;
      border: 1px solid #ccc;
      border-radius: 5px;
      box-sizing: border-box;
    }
    textarea { height: 80px; }
    input[type="submit"] {
      margin-top: 20px;
      background-color: #007acc;
      color: white;
      padding: 10px 20px;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      font-weight: bold;
    }
    input[type="submit"]:hover {
      background-color: #005fa3;
    }
  </style>
</head>
<body>
  <li class="nav-item">
                <a href="index.php" class="nav-link">
                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-house-check" viewBox="0 0 16 16">
                  <path d="M7.293 1.5a1 1 0 0 1 1.414 0L11 3.793V2.5a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v3.293l2.354 2.353a.5.5 0 0 1-.708.708L8 2.207l-5 5V13.5a.5.5 0 0 0 .5.5h4a.5.5 0 0 1 0 1h-4A1.5 1.5 0 0 1 2 13.5V8.207l-.646.647a.5.5 0 1 1-.708-.708z"/>
                  <path d="M12.5 16a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7m1.679-4.493-1.335 2.226a.75.75 0 0 1-1.174.144l-.774-.773a.5.5 0 0 1 .708-.707l.547.547 1.17-1.951a.5.5 0 1 1 .858.514"/>
                  </svg>
                  <p>Inicio</p>
                </a>
              </li>


  <h2>Formato de Remisión</h2>
  <form action="procesar_remision.php" method="POST" enctype="multipart/form-data">
    <label>Fecha:</label>
    <input type="date" name="fecha" required>

    <label>Nombre Completo:</label>
    <input type="text" name="nombre_completo" required>

    <label>Edad:</label>
    <input type="tex" name="edad" required>

    <label>Fecha de Nacimiento:</label>
    <input type="date" name="fecha_nacimiento" required>

    <label>Ocupación:</label>
    <input type="text" name="ocupacion" required>

    <label>Número Identificación:</label>
    <input type="tex" name="numero_identificacion" required>

    <label>Sexo:</label>
    <input type="text" name="sexo" required>

    <label>Dirección:</label>
    <input type="text" name="direccion" required>

    <label>Barrio:</label>
    <input type="text" name="barrio" required>

    <label>Comuna:</label>
    <input type="text" name="comuna" required>

    <label>Teléfono Contacto:</label>
    <input type="text" name="telefono_contacto" required>

    <label>Afiliación Salud:</label>
    <select name="afiliacion_salud" required>
      <option value="1">Sí</option>
      <option value="0">No</option>
    </select>

    <label>EPS:</label>
    <input type="text" name="eps" required>

    <label>IPS:</label>
    <input type="text" name="ips" required>

    <label>Entidad:</label>
    <input type="text" name="entidad" required>

    <label>Descripción:</label>
    <textarea name="descripcion" required></textarea>

    <label>Orientación Psicosocial:</label>
    <select name="orientacion_psicosocial" required>
      <option value="1">Sí</option>
      <option value="0">No</option>
    </select>

    <label>Compromiso:</label>
    <select name="compromiso" required>
      <option value="1">Sí</option>
      <option value="0">No</option>
    </select>
    
    <label>Firma Psicosocial (.jpg):</label>
    <input type="file" name="firma" accept=".jpg" required>


    <label>Nombre del Psicosocial:</label>
    <input type="text" name="nombre_psicosocial" required>

    <label>T.P.:</label>
    <input type="text" name="tp" required>

    
    <input type="submit" value="Enviar">
  </form>
</body>

<center>
                <li 
                class="nav-item">
                <a href="formulario_psicosocial.php" class="nav-link">
                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-reply" viewBox="0 0 16 16">
                  <path d="M6.598 5.013a.144.144 0 0 1 .202.134V6.3a.5.5 0 0 0 .5.5c.667 0 2.013.005 3.3.822.984.624 1.99 1.76 2.595 3.876-1.02-.983-2.185-1.516-3.205-1.799a8.7 8.7 0 0 0-1.921-.306 7 7 0 0 0-.798.008h-.013l-.005.001h-.001L7.3 9.9l-.05-.498a.5.5 0 0 0-.45.498v1.153c0 .108-.11.176-.202.134L2.614 8.254l-.042-.028a.147.147 0 0 1 0-.252l.042-.028zM7.8 10.386q.103 0 .223.006c.434.02 1.034.086 1.7.271 1.326.368 2.896 1.202 3.94 3.08a.5.5 0 0 0 .933-.305c-.464-3.71-1.886-5.662-3.46-6.66-1.245-.79-2.527-.942-3.336-.971v-.66a1.144 1.144 0 0 0-1.767-.96l-3.994 2.94a1.147 1.147 0 0 0 0 1.946l3.994 2.94a1.144 1.144 0 0 0 1.767-.96z"/>
                </svg>
                  </svg>
                  <p>Atras</p>
                </a>
              </li>
              </center>
</html>
