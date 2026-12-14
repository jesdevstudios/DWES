<?php
// Datos almacenados en el servidor (variables PHP)
$tituloPagina = “Ada Lovelace: Pionera de la Programación”;

$quienEra = “Augusta Ada King, condesa de Lovelace (1815–1852), fue una brillante matemática y escritora británica. Hija del poeta Lord Byron y de la matemática Anne Isabella Milbanke, recibió una formación científica rigurosa poco habitual para las mujeres de su época y es reconocida mundialmente como la primera programadora de la historia.”;
$imgAda = “img/ada.jpg”;

$conQuienTrabajaba = “Trabajó estrechamente con el matemático e ingeniero británico Charles Babbage, considerado el padre de los ordenadores. También mantuvo correspondencia científica con figuras destacadas como Mary Somerville (su tutora) y el ingeniero italiano Luigi Menabrea.”;

$enQueTrabajaban = “Colaboraron en el diseño y desarrollo conceptual de la Máquina Analítica, un ambicioso computador mecánico de propósito general que funcionaba con vapor y tarjetas perforadas, capaz de realizar cálculos complejos de forma automática.”;
$imgMaquina = “img/maquina.jpg”;

$queInvento = “En 1843, al traducir y ampliar un artículo sobre la Máquina Analítica, escribió sus famosas ‘Notas’. En la ‘Nota G’ diseñó el primer algoritmo destinado a ser procesado por una máquina (para calcular los números de Bernoulli). Su invento es fundamental porque comprendió antes que nadie que las máquinas no solo servían para calcular números, sino que podían manipular símbolos, crear música o gráficos mediante instrucciones programadas, sentando las bases del software moderno.”;
$imgAlgoritmo = “img/algoritmo.jpg”;
¿>
<!DOCTYPE html>
<html lang=”es”>
<head>
    <meta charset=”UTF-8”>
    <meta name=”viewport” content=”width=device-width, initial-scale=1.0”>
    <title><?php echo $tituloPagina; ¿></title>
    <style>
        Body {
            Font-family: Arial, sans-serif;
            Line-height: 1.6;
            Max-width: 850px;
            Margin: 30px auto;
            Padding: 0 20px;
            Background-color: #f4f6f9;
            Color: #333;
        }
        Header {
            Background-color: #2c3e50;
            Color: #fff;
            Padding: 20px;
            Border-radius: 8px;
            Text-align: center;
        }
        Section {
            Background: #fff;
            Margin-top: 20px;
            Padding: 20px;
            Border-radius: 8px;
            Box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        H2 {
            Color: #2c3e50;
            Border-bottom: 2px solid #3498db;
            Padding-bottom: 5px;
        }
        Img {
            Max-width: 320px;
            Height: auto;
            Display: block;
            Margin: 15px auto;
            Border-radius: 6px;
            Border: 1px solid #ddd;
        }
    </style>
</head>
<body>

    <header>
        <h1><?php echo $tituloPagina; ¿></h1>
    </header>

    <section>
        <h2>1. ¿Quién era?</h2>
        <p><?php echo $quienEra; ¿></p>
        <img src=”<?php echo $imgAda; ¿>” alt=”Retrato de Ada Lovelace”>
    </section>

    <section>
        <h2>2. ¿Con quién trabajaba?</h2>
        <p><?php echo $conQuienTrabajaba; ¿></p>
    </section>

    <section>
        <h2>3. ¿En qué trabajaban?</h2>
        <p><?php echo $enQueTrabajaban; ¿></p>
        <img src=”<?php echo $imgMaquina; ¿>” alt=”Máquina Analítica de Charles Babbage”>
    </section>

    <section>
        <h2>4. ¿Qué inventó y por qué es tan importante?</h2>
        <p><?php echo $queInvento; ¿></p>
        <img src=”<?php echo $imgAlgoritmo; ¿>” alt=”Diagrama del algoritmo de la Nota G”>
    </section>

</body>
</html>
