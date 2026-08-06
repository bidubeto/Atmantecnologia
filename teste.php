<?php
echo "<h1>Teste de Caminho</h1>";
if (file_exists("assets/atman-logo.png")) {
    echo "<p style='color:green'>A imagem existe na pasta assets!</p>";
    echo "<img src='assets/atman-logo.png'>";
} else {
    echo "<p style='color:red'>O servidor não encontrou a imagem em assets/atman-logo.png</p>";
    echo "Verifique se o nome é exatamente este (minúsculo) e se a extensão é png.";
}
?>