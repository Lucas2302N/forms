<html>
    <body>
        
<?php
if ($_SERVER["REQUEST_METHOD"] == 'POST') {

    $nome = (string)$_POST["nome1"];
    $sen  = (string)$_POST["sen"];
    $conf = (string)$_POST["conf"];


    if (empty($sen)) {
        echo "<p style='color: red;'>A senha não pode ser vazia!</p>";

    } elseif ($sen !== $conf) {
        echo "<p style='color: red;'>As senhas são diferentes!</p>";

    } elseif ($sen == $conf){
       echo "<h2 style='color: green;'> Obrigado " .$nome. "! <br>Você foi muito gentil!</h2>";
    }

}
?>
<button onclick="history.back()">Voltar</button>

    </body>
</html>