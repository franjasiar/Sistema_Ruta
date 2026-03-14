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
    $texto .= "\nTendencia: Se observa la distribución de $var1 en relación con $var2, lo que permite identificar patrones relevantes para políticas públicas.";
    return $texto;
}
?>
