<?php
function obtenerFormulario($pdo){
    $stmt = $pdo->query("SELECT comuna,genero,grupo_etnico,discapacidad,situacion_riesgo,presuntos_autores,victima,orientacion_psicosocial FROM formulario");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function tablaCruzada($data,$var1,$var2){
    $tabla=[];
    foreach($data as $row){
        $v1 = $row[$var1];
        $v2 = $row[$var2];
        $tabla[$v1][$v2] = isset($tabla[$v1][$v2]) ? $tabla[$v1][$v2]+1 : 1;
    }
    return $tabla;
}

function calcularPorcentajes($tabla){
    $total = 0;
    foreach($tabla as $fila){ $total += array_sum($fila); }
    $porcentajes=[];
    foreach($tabla as $v1=>$cols){
        foreach($cols as $v2=>$val){
            $porcentajes[$v1][$v2] = round(($val/$total)*100,2);
        }
    }
    return [$total,$porcentajes];
}

function generarTexto($tabla,$var1,$var2){
    list($total,$porc) = calcularPorcentajes($tabla);
    $texto = "Análisis de $var1 por $var2:\n\n";
    foreach($tabla as $v1=>$cols){
        $sumFila = array_sum($cols);
        $texto .= "- En $v1 hay $sumFila registros. ";
        foreach($cols as $v2=>$val){
            $p = $porc[$v1][$v2];
            $texto .= "$p% corresponde a $v2. ";
        }
        $texto .= "\n";
    }
    $texto .= "\nTendencia: Se observa la distribución de $var1 en relación con $var2, identificando patrones relevantes.";
    return $texto;
}

/* ✅ NUEVA FUNCIÓN: Resumen Ejecutivo Global */
function generarResumenEjecutivo($data){
    $total = count($data);
    $generos = [];
    $comunas = [];
    $discap = 0;

    foreach($data as $row){
        $generos[$row['genero']] = isset($generos[$row['genero']]) ? $generos[$row['genero']]+1 : 1;
        $comunas[$row['comuna']] = isset($comunas[$row['comuna']]) ? $comunas[$row['comuna']]+1 : 1;
        if(strtoupper($row['discapacidad'])=='SI'){ $discap++; }
    }

    arsort($generos);
    arsort($comunas);

    $gen_principal = key($generos);
    $porc_gen = round(($generos[$gen_principal]/$total)*100,2);

    $com_principal = key($comunas);
    $porc_com = round(($comunas[$com_principal]/$total)*100,2);

    $porc_disc = round(($discap/$total)*100,2);

    $texto = "Este informe presenta el análisis de $total registros de la base de datos de casos registrados y atendidos en la Ruta Distrital de Atencion de DDHH.\n\n";
    $texto .= "Se identifica que el género predominante es $gen_principal, representando el $porc_gen% de los casos registrados.\n";
    $texto .= "La comuna con mayor concentración de reportes es la $com_principal con el $porc_com% del total.\n";
    $texto .= "El $porc_disc% de los registros corresponden a personas con discapacidad, destacando la necesidad de enfoque diferencial.\n\n";
    $texto .= "Estos resultados permiten comprender tendencias poblacionales y territoriales para la formulación de políticas públicas efectivas.";

    return $texto;
}
?>
